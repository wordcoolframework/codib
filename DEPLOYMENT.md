# راهنمای اجرا در سرور (Production)

## ۱. آماده‌سازی فایل‌ها
- محتویات پروژه را روی سرور کپی کنید (پوشه `vendor` را هم آپلود کنید یا روی سرور `composer install --no-dev --optimize-autoloader` را اجرا کنید).
- فایل `.env.production.example` را به `.env` کپی کنید و مقادیر آن را تنظیم کنید:
  - `APP_URL` را به دامنه واقعی (مثلاً `https://codib.ir`) تغییر دهید.
  - `APP_ENV=production` و `APP_DEBUG=false` باشد.
  - اطلاعات دیتابیس MySQL (`DB_DATABASE`، `DB_USERNAME`، `DB_PASSWORD`، `DB_HOST`) را وارد کنید. دیتابیس را با `utf8mb4_unicode_ci` بسازید.

## ۲. دستورات روی سرور
پیش‌نیاز: اکستنشن `pdo_mysql` در PHP فعال باشد.
```bash
php artisan key:generate --force
php artisan migrate --force
php artisan db:seed --force        # فقط بار اول برای داده‌های اولیه
php artisan storage:link
php artisan optimize               # کش کردن config، route و view
```

## ۳. دسترسی‌ها
- پوشه‌های `storage` و `bootstrap/cache` باید قابل نوشتن باشند.
- کاربر MySQL باید دسترسی کامل به دیتابیس `codib` داشته باشد.
- در صورت انتقال داده‌های قبلی از SQLite، فایل `database/database.sqlite` را روی سرور کپی کنید و داده‌ها را به MySQL منتقل کنید.

## ۴. وب‌سرور
- ریشه سایت (Document Root) باید پوشه `public` باشد.
- نمونه تنظیم Nginx:

```nginx
server {
    listen 443 ssl;
    server_name codib.ir;
    root /var/www/codib/public;

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

## ۵. سئو
- بعد از بالا آمدن سایت، آدرس‌های زیر را بررسی کنید:
  - `https://codib.ir/robots.txt`
  - `https://codib.ir/sitemap.xml`
- نقشه سایت را در Google Search Console ثبت کنید.
- عنوان و توضیح متا هر صفحه از پنل ادمین و بخش «تنظیمات و متن‌های سایت» قابل تغییر است (کلیدهایی مثل `seo.home.title` و `seo.home.description`).
- اگر ایمیل سازمانی متفاوتی دارید، مقدار `email` را در `config/seo.php` تغییر دهید.

## ۶. HTTPS
- در حالت `APP_ENV=production` همه لینک‌های تولیدشده (canonical، og:url، sitemap) به‌صورت خودکار `https` می‌شوند.
