    - Tạo database mới trên phpmyadmin : tozu utf8_unicode_ci
    - Bật cmd clone project về máy: git clone https://github.com/nguyenxuanmin/tozu.git
    - Chạy lệnh: cd tozu
    - Chạy lệnh: composer install
    - Chạy lệnh: cp .env.example .env
    - Chỉnh sửa file .env:
        DB_DATABASE = tozu
        DB_USERNAME = root
        DB_PASSWORD =
    - Chạy lệnh: php artisan key:generate
    - Chạy lệnh: php artisan migrate
    - Chạy lệnh: php artisan serve
