# Hướng dẫn Setup Laravel với Docker

## Yêu cầu
- Docker Desktop đã được cài đặt và đang chạy
- Git (tùy chọn)

## Các bước setup

### 1. Kiểm tra Docker
Đảm bảo Docker đang chạy:
```bash
docker --version
docker-compose --version
```

### 2. Tạo file .env
Tạo file `.env` từ template (nếu chưa có):
```bash
copy .env.example .env
```

Hoặc chạy script tự động:
```bash
setup-docker.bat
```

Cấu hình database trong file `.env`:
```
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=student_management
DB_USERNAME=laravel
DB_PASSWORD=root
```

**Lưu ý:** 
- `DB_HOST=mysql` (tên service trong docker-compose.yml)
- Không dùng `127.0.0.1` vì đây là container name

### 3. Build và khởi động containers
```bash
docker-compose up -d --build
```

Lệnh này sẽ:
- Build PHP image với các extensions cần thiết
- Tạo MySQL container với database `student_management`
- Tạo Nginx container
- Tạo network để các container giao tiếp với nhau

### 4. Cài đặt dependencies
```bash
docker-compose exec php composer install
```

### 5. Generate Application Key
```bash
docker-compose exec php php artisan key:generate
```

### 6. Chạy Migrations
```bash
docker-compose exec php php artisan migrate
```

### 7. Set permissions (nếu cần)
```bash
docker-compose exec php chmod -R 775 storage bootstrap/cache
```

## Truy cập ứng dụng

- **Web:** http://localhost:8080
- **Students:** http://localhost:8080/students
- **MySQL:** localhost:3306
  - Username: `laravel`
  - Password: `root`
  - Database: `student_management`

## Các lệnh Docker hữu ích

### Xem logs
```bash
docker-compose logs -f
```

### Xem logs của service cụ thể
```bash
docker-compose logs -f php
docker-compose logs -f nginx
docker-compose logs -f mysql
```

### Chạy Artisan commands
```bash
docker-compose exec php php artisan [command]
```

Ví dụ:
```bash
docker-compose exec php php artisan migrate
docker-compose exec php php artisan migrate:refresh
docker-compose exec php php artisan tinker
```

### Truy cập vào container
```bash
docker-compose exec php bash
docker-compose exec mysql bash
```

### Dừng containers
```bash
docker-compose stop
```

### Dừng và xóa containers
```bash
docker-compose down
```

### Dừng và xóa containers + volumes (xóa database)
```bash
docker-compose down -v
```

### Rebuild containers
```bash
docker-compose up -d --build
```

## Troubleshooting

### Lỗi: "Connection refused" khi kết nối database
- Kiểm tra `DB_HOST=mysql` trong file `.env` (không dùng `127.0.0.1`)
- Đảm bảo MySQL container đã khởi động: `docker-compose ps`

### Lỗi: "Permission denied" khi write vào storage
```bash
docker-compose exec php chmod -R 775 storage bootstrap/cache
docker-compose exec php chown -R www-data:www-data storage bootstrap/cache
```

### Lỗi: "Class 'PDO' not found"
- Rebuild container: `docker-compose up -d --build`

### Lỗi: Port 8080 đã được sử dụng
- Sửa port trong `docker-compose.yml`:
  ```yaml
  ports:
    - "8081:80"  # Thay 8080 thành 8081
  ```

### Lỗi: Port 3306 đã được sử dụng
- Sửa port trong `docker-compose.yml`:
  ```yaml
  ports:
    - "3307:3306"  # Thay 3306 thành 3307
  ```
- Cập nhật `DB_PORT=3307` trong `.env`

### Xem logs để debug
```bash
docker-compose logs php
docker-compose logs nginx
docker-compose logs mysql
```

### Reset hoàn toàn
```bash
docker-compose down -v
docker-compose up -d --build
docker-compose exec php composer install
docker-compose exec php php artisan key:generate
docker-compose exec php php artisan migrate
```

## Cấu trúc Docker

```
.
├── docker/
│   ├── nginx/
│   │   └── default.conf    # Nginx configuration
│   └── php/
│       └── local.ini       # PHP configuration
├── docker-compose.yml      # Docker services definition
├── Dockerfile              # PHP-FPM image definition
└── .dockerignore           # Files to ignore when building
```

## Services

- **nginx:** Web server (port 8080)
- **php:** PHP-FPM service với Laravel
- **mysql:** MySQL database (port 3306)

