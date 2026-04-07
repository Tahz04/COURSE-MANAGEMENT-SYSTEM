# Course Management System

## Yêu cầu

* PHP >= 8.1
* Composer
* MySQL 
* XAMPP 

## Cài đặt và chạy project

### 1. Clone project

```bash
git clone https://github.com/Tahz04/COURSE-MANAGEMENT-SYSTEM.git
cd COURSE-MANAGEMENT-SYSTEM
```

### 2. Cài đặt thư viện

```bash
composer install
```

### 3. Tạo file môi trường

```bash
copy .env.example .env
```

### 4. Cấu hình database trong `.env`

```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=course_management
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Tạo key cho project

```bash
php artisan key:generate
```

### 6. Chạy migration và seed dữ liệu

```bash
php artisan migrate:fresh --seed
```

### 7. Chạy server

```bash
php artisan serve
```

Truy cập trình duyệt:

```bash
http://127.0.0.1:8000
```
