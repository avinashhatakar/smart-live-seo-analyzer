@echo off
if not exist C:\xampp\php\php.exe (echo Install XAMPP first & exit /b 1)
C:\xampp\php\php.exe -m
echo Generate a signing secret locally and keep it private:
C:\xampp\php\php.exe -r "echo bin2hex(random_bytes(32)), PHP_EOL;"
echo See DEPLOYMENT.md for configuration and database setup.
pause
