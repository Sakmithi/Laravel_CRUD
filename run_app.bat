@echo off
echo Installing Laravel Framework...
if not exist vendor (
    move routes\web.php routes\web.php.bak
    composer create-project laravel/laravel temp_dir
    xcopy /E /Y temp_dir\* .
    rd /S /Q temp_dir
    move /Y routes\web.php.bak routes\web.php
)

echo Creating database...
type nul > database\database.sqlite
php artisan migrate --force

echo Linking storage...
php artisan storage:link

echo Starting Server...
php artisan serve
