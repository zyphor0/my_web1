# استخدم صورة PHP مع Apache
FROM php:8.2-apache

# نسخ ملفات المشروع إلى مجلد السيرفر داخل الحاوية
COPY . /var/www/html/

# فتح المنفذ 80
EXPOSE 80
