## Mô tả thay đổi
<!-- Tóm tắt ngắn gọn chức năng hoặc lỗi đã xử lý -->

## Use Case liên quan (nếu có)
<!-- Ví dụ: UC-04 Xem danh sách phim, UC-28 Thêm phim mới -->
- Mã UC:

## Loại thay đổi
- [ ] Tính năng mới (`feat`)
- [ ] Sửa lỗi (`fix`)
- [ ] Giao diện (`ui` / Blade / Tailwind)
- [ ] Database / Migration / Seeder
- [ ] Cấu hình / CI-CD / Tài liệu

## Checklist trước khi merge vào `main`
- [ ] Đặt tên Controller, Model, Request, View, bảng CSDL đúng quy chuẩn (`bang_quy_uoc_dat_ten_laravel.md`)
- [ ] Đã chạy `composer lint` (hoặc `./vendor/bin/pint --test`) không lỗi format
- [ ] Đã chạy `composer test` (hoặc `php artisan test`) pass toàn bộ test
- [ ] Đã kiểm tra `npm run build` (nếu có thay đổi CSS/JS/Blade)
- [ ] Không commit file nhạy cảm (`.env`, key, dữ liệu thật)
