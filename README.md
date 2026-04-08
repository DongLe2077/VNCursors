# CoolCursors (Laravel)

Dự án này là một bản clone đơn giản của trang web tải "cursor" (như coolstyles.org) được xây dựng bằng Laravel 12 và SQLite. Giao diện được thiết kế với TailwindCSS theo phong cách tối ấn tượng (Dark Glassmorphism).

## 🚀 Hướng Dẫn Chạy Local (Môi trường phát triển)

### Yêu cầu:
- PHP >= 8.2
- Composer

### Các bước cài đặt:
1. Clone dự án về máy:
   ```bash
   git clone <url-repo-cua-ban>
   cd lavarel_render
   ```
2. Cài đặt các thư viện (phụ thuộc) của Laravel qua Composer:
   ```bash
   composer install
   ```
3. Tạo file cấu hình môi trường gốc:
   ```bash
   copy .env.example .env
   ```
4. Đảm bảo cấu hình `.env` cho phép chạy SQLite:
   ```env
   DB_CONNECTION=sqlite
   ```
5. Chạy Migration và Seed dữ liệu ban đầu (Tài khoản Admin và Các Danh Mục):
   ```bash
   php artisan migrate:fresh --seed
   ```
   *(Lệnh này tự động tạo file `database/database.sqlite` nếu chưa có).*
6. Tạo symlink cho thư mục chứa ảnh và con trỏ (Storage Link):
   ```bash
   php artisan storage:link
   ```
7. Chạy dự án:
   ```bash
   php artisan serve
   ```
   Truy cập `http://localhost:8000`. 
   
   **Thông tin tài khoản Admin mặc định:**
   - Email: `admin@admin.com`
   - Password: `password`
   - Link đăng nhập: `http://localhost:8000/login`

---

## 🌐 Hướng Dẫn Cấu Hình Bắt Buộc Khi Đưa Lên Render

Khi tạo 1 **Web Service** trên [Render.com](https://render.com), bạn hãy nhập chính xác các thông tin sau:

1. **Build Command**:
   ```bash
   composer install && php artisan migrate --force
   ```
   *(Lệnh này sẽ tự động tải các gói phụ thuộc và tạo Database SQLite. Tuy nhiên bạn lưu ý, bộ nhớ của app free trên Render sẽ tự reset khi server "sleep", dẫn đến việc DB tự xóa. Bạn cần chạy lại Seed khi nó khởi động, hoặc có thể thêm `--seed` vào sau).*

2. **Start Command**:
   ```bash
   php artisan serve --host 0.0.0.0 --port 10000
   ```
   *(Render bắt buộc port của Start command phải khớp với biến môi trường Port của họ).*

3. **Environment Variables**:
   Chuyển thông tin từ file `.env` của bạn lên Render (thêm vào phần Environment):
   ```env
   APP_NAME=Laravel
   APP_ENV=production
   APP_KEY=base64:xxxDienKeyVaoDayxxx= (Copy dòng APP_KEY từ máy local)
   APP_DEBUG=false
   APP_URL=https://<ten-app-render>.onrender.com
   DB_CONNECTION=sqlite
   ```
   *Lưu ý:* bắt buộc phải có `APP_KEY` thì app mới chạy được!

---

🎉 Chúc bạn thực hành thành công!
