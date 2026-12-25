# Hướng dẫn CI/CD & Triển khai (Render + TiDB Cloud)

## 1. Quy trình CI (`CI - Check Code & Tests`)

File cấu hình: `.github/workflows/ci.yml`

### Khi nào CI chạy?
- Tự động chạy khi **push lên nhánh `main`**.
- Tự động chạy khi tạo hoặc cập nhật **Pull Request vào `main`** *(đã bỏ `push` trên mọi nhánh để tránh chạy trùng 2 lần khi mở PR)*.
- Có thể chạy thủ công trong tab **Actions** trên GitHub (`workflow_dispatch`).

### Các bước kiểm tra trong CI
1. **`Code Quality & Pint`**:
   - Kiểm tra hợp lệ `composer.json` và `composer.lock` (`composer validate --no-check-publish`).
   - Kiểm tra lỗi cú pháp PHP (`php -l`) trên `app`, `bootstrap`, `config`, `database`, `routes`, `tests`.
   - Kiểm tra chuẩn format code Laravel (`./vendor/bin/pint --test`) theo `pint.json`.
   - Quét lỗ hổng bảo mật thư viện (`composer audit --locked --no-dev`, chế độ cảnh báo không chặn PR).
2. **`Vite & Tailwind Build`**:
   - Cài đặt thư viện Node (`npm ci`) và build frontend (`npm run build`).
   - Upload `public/build` làm artifact cho job test.
3. **`Migrations, Views & PHPUnit`**:
   - Khởi tạo `.env`, `APP_KEY` và SQLite database.
   - Kiểm tra migration 2 chiều: `migrate --force` → `migrate:rollback --force` → `migrate --force`.
   - Kiểm tra `route:list`, `config:cache`, `route:cache`, `view:cache` rồi `optimize:clear`.
   - Chạy toàn bộ test suite (`php artisan test --testdox`).
4. **`Docker Build Check`**:
   - Build thử `Dockerfile` (không push) khi merge/push vào `main` hoặc chạy thủ công, đảm bảo bản deploy lên Render không lỗi build.

---

## 2. Kiểm tra trên máy cá nhân trước khi `git push`

Chạy trong thư mục `DatVePhim`:

```bash
# Tự động sửa format code theo chuẩn Laravel Pint
composer lint:fix

# Kiểm tra format code (không sửa file)
composer lint

# Chạy unit & feature tests
composer test

# Kiểm tra build frontend
npm run build
```

---

## 3. Khuyến nghị bật Branch Protection cho `main`

Vào **Settings → Branches → Add branch protection rule** cho `main`:
- Bật **Require a pull request before merging**
- Bật **Require status checks to pass before merging** và chọn 3 check bắt buộc:
  - `Code Quality & Pint`
  - `Vite & Tailwind Build`
  - `Migrations, Views & PHPUnit`

---

## 4. Triển khai MIỄN PHÍ: Render (Docker) + TiDB Cloud (MySQL)

Dự án đã cấu hình sẵn:
- `Dockerfile` (multi-stage: PHP 8.4-FPM + Nginx + OPcache + Node 22 build Vite + `ca-certificates` cho TLS TiDB Cloud)
- `docker/` (`nginx.conf`, `php.ini`, `php-fpm.conf`, `entrypoint.sh` tự tối ưu cho RAM 512MB)
- `render.yaml` (Render Blueprint)
- Trust Proxy + Force HTTPS trong `bootstrap/app.php` và `app/Providers/AppServiceProvider.php`

### Bước 1: Tạo Database MySQL miễn phí trên TiDB Cloud
1. Đăng ký [TiDB Cloud](https://tidbcloud.com/) (không cần thẻ tín dụng).
2. Chọn **Create Cluster → Starter (Free)**, region **Singapore (`ap-southeast-1`)**.
3. Tạo database tên `datvephim` (hoặc dùng `test` mặc định).
4. Bấm **Connect** để lấy thông tin:
   - `DB_HOST` (vd: `gateway01.ap-southeast-1.prod.aws.tidbcloud.com`)
   - `DB_PORT` (`4000`)
   - `DB_USERNAME` (vd: `<cluster-id>.root`)
   - `DB_PASSWORD`

### Bước 2: Tạo `APP_KEY` mới cho Production
Chạy lệnh này trên máy bạn (KHÔNG commit key lên git):

```bash
php artisan key:generate --show
```

Copy toàn bộ chuỗi dạng `base64:...` để dán vào Render ở bước sau.

### Bước 3: Deploy lên Render
1. Đăng nhập [Render](https://render.com/) bằng GitHub.
2. Chọn **New + → Blueprint** (đọc tự động file `render.yaml`) **hoặc** **New + → Web Service**:
   - Repository: `hoangduy-25/DatVePhim`, branch: `main`
   - Runtime: **Docker**
   - Region: **Singapore**
   - Plan: **Free**
   - Health Check Path: `/up`
3. Điền các **Environment Variables** còn trống (`sync: false` trong `render.yaml`):

| Key | Giá trị |
|---|---|
| `APP_KEY` | Chuỗi `base64:...` vừa tạo ở Bước 2 |
| `APP_URL` | `https://<ten-service>.onrender.com` |
| `DB_HOST` | Host từ TiDB Cloud |
| `DB_DATABASE` | `datvephim` |
| `DB_USERNAME` | `<cluster-id>.root` |
| `DB_PASSWORD` | Mật khẩu TiDB Cloud |

Các biến còn lại (`DB_CONNECTION=mysql`, `DB_PORT=4000`, `MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt`, `LOG_CHANNEL=stderr`, `SESSION_DRIVER=database`, `CACHE_STORE=database`, `RUN_MIGRATIONS=true`) đã đặt sẵn trong `render.yaml`.

4. Khi container khởi động lần đầu, `docker/entrypoint.sh` sẽ tự:
   - Tạo symlink `public/storage`
   - Chạy `php artisan migrate --force` (có retry nếu DB chưa sẵn sàng)
   - Chạy `php artisan optimize`
   - Khởi chạy PHP-FPM + Nginx theo `$PORT` động của Render.

### Bước 4: Seed dữ liệu mẫu lần đầu
Vì gói Render Free không có Shell trực tiếp trong trình duyệt ở một số tài khoản, bạn có thể chạy seed ngay từ máy mình trỏ tạm tới TiDB Cloud (chỉ chạy 1 lần):

```bash
# Tải CA cert về máy hoặc dùng file CA của XAMPP (thường ở C:\xampp\apache\bin\curl-ca-bundle.crt)
# Tạo bản sao .env.tidb (không commit!) rồi chạy hoặc truyền biến môi trường:
php artisan db:seed --force
```

*(Hoặc nếu dùng Render có Shell thì mở Shell chạy `php artisan db:seed --force`.)*

### Bước 5: Kích hoạt tự động Deploy sau khi CI xanh
Có 2 cách (chọn 1):
- **Cách dễ nhất (Render native)**: Trên Render Service → **Settings → Build & Deploy → Auto-Deploy** → chọn **After CI checks pass**.
- **Cách qua GitHub Actions (`cd.yml`)**:
  1. Trên Render → **Settings → Deploy Hook** → copy URL.
  2. Trên GitHub → **Settings → Secrets and variables → Actions**:
     - **Secrets**: thêm `RENDER_DEPLOY_HOOK_URL`
     - **Variables**: thêm `DEPLOY_ENABLED = true` và `DEPLOY_TARGET = render`

### Lưu ý khi dùng Render Free
- **Sleep sau 15 phút**: Lần mở đầu tiên mất ~30–60s. Khi bảo vệ đồ án, mở sẵn web trước 1 phút (hoặc dùng `cron-job.org` / UptimeRobot ping `/up` mỗi 10–14 phút).
- **Ổ đĩa tạm (ephemeral)**: File upload trong `storage/app/public` sẽ bị xóa mỗi lần redeploy. Khi triển khai thật lâu dài cho yêu cầu Upload file, có thể chuyển `FILESYSTEM_DISK` sang **Cloudflare R2** hoặc **Cloudinary** (gói free).
- **Scheduler (`bookings:release-expired`)**: Gói free không có Cron Job riêng — có thể bổ sung endpoint bảo mật bằng token để `cron-job.org` gọi mỗi phút khi demo.

---

## 5. Phương án dự phòng: Deploy lên VPS qua SSH (`cd.yml`)

Nếu sau này nhóm có VPS Ubuntu:
1. Vào **Settings → Secrets and variables → Actions → Secrets**, thêm:
   - `SSH_HOST`, `SSH_USER`, `SSH_PRIVATE_KEY`, `DEPLOY_PATH`, và *(tùy chọn)* `SSH_PORT`
2. Vào tab **Variables**, thêm:
   - `DEPLOY_ENABLED = true`
   - `DEPLOY_TARGET = ssh-vps`
   - `APP_HEALTHCHECK_URL = https://<domain>/up` *(tùy chọn)*
3. `cd.yml` sẽ **build `public/build` trên GitHub runner** rồi upload qua SCP (tránh tràn RAM trên VPS nhỏ), kiểm tra `.env`, chạy `storage:link`, `migrate --force`, `optimize`, `queue:restart` và healthcheck.
