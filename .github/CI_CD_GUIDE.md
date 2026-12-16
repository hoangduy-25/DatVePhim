# Hướng dẫn CI/CD cho dự án DatVePhim

## 1. Quy trình CI (`CI - Check Code & Tests`)

File cấu hình: `.github/workflows/ci.yml`

### Khi nào CI chạy?
- Tự động chạy khi **push code lên bất kỳ branch nào** trên GitHub.
- Tự động chạy khi tạo hoặc cập nhật **Pull Request vào `main`**.
- Có thể chạy thủ công trong tab **Actions** trên GitHub (`workflow_dispatch`).

### Các bước kiểm tra trong CI
1. **`Code Quality & Pint`**:
   - Kiểm tra hợp lệ `composer.json` và `composer.lock` (`composer validate --no-check-publish`).
   - Kiểm tra lỗi cú pháp PHP (`php -l`) trên toàn bộ thư mục `app`, `bootstrap`, `config`, `database`, `routes`, `tests`.
   - Kiểm tra chuẩn format code Laravel (`./vendor/bin/pint --test`) theo `pint.json`.
2. **`Vite & Tailwind Build`**:
   - Cài đặt thư viện Node (`npm ci` nếu có `package-lock.json`, ngược lại dùng `npm install`).
   - Build frontend (`npm run build`) để đảm bảo Tailwind CSS và Vite biên dịch không lỗi.
3. **`Migrations, Views & PHPUnit`**:
   - Khởi tạo `.env`, `APP_KEY` và SQLite database.
   - Chạy `php artisan migrate --force` để kiểm tra toàn bộ file migration.
   - Chạy `php artisan route:list` và `php artisan view:cache` để phát hiện lỗi route hoặc lỗi cú pháp Blade.
   - Chạy toàn bộ test suite (`php artisan test --testdox`).

---

## 2. Kiểm tra trên máy cá nhân trước khi `git push`

Chạy các lệnh sau trong thư mục `DatVePhim`:

```bash
# Tự động sửa format code theo chuẩn Laravel Pint
composer lint:fix

# Kiểm tra format code (không sửa file)
composer lint

# Chạy unit & feature tests
composer test

# Kiểm tra build frontend (nếu đã cài npm install)
npm run build
```

---

## 3. Khuyến nghị bật Branch Protection cho `main` trên GitHub

Để chặn merge code lỗi vào nhánh chính, vào **Settings → Branches → Add branch protection rule** cho `main`:
- Bật **Require a pull request before merging**
- Bật **Require status checks to pass before merging** và chọn 3 check bắt buộc:
  - `Code Quality & Pint`
  - `Vite & Tailwind Build`
  - `Migrations, Views & PHPUnit`

---

## 4. Quy trình CD (`CD - Deploy Laravel App`)

File cấu hình: `.github/workflows/cd.yml`

Workflow CD đã được cấu hình sẵn ở chế độ chờ (không gây lỗi đỏ khi chưa có server):
- **Khi chưa có server**: Push/merge vào `main` sẽ bỏ qua bước deploy.
- **Khi có VPS/Server muốn kích hoạt tự động deploy**:
  1. Vào **Settings → Secrets and variables → Actions → Secrets**, thêm:
     - `SSH_HOST`: IP hoặc domain của VPS
     - `SSH_USER`: Tên user SSH (ví dụ `ubuntu` hoặc `deploy`)
     - `SSH_PRIVATE_KEY`: Private SSH key để kết nối VPS
     - `DEPLOY_PATH`: Đường dẫn thư mục dự án trên VPS (ví dụ `/var/www/datvephim`)
     - `SSH_PORT`: *(Tuỳ chọn)* Cổng SSH nếu khác `22`
  2. Vào tab **Variables** cạnh **Secrets**, thêm biến:
     - `DEPLOY_ENABLED` = `true`
  3. Ngoài ra có thể deploy thủ công bất kỳ lúc nào tại **Actions → CD - Deploy Laravel App → Run workflow**.
