@echo off
if not exist C:\xampp\php\php.exe (echo Install XAMPP first & exit /b 1)
C:\xampp\php\php.exe -m
 echo Check curl, dom, pdo_mysql above. Start Apache and MySQL, import schema.sql, configure config.php and copy folder into htdocs. No public access key required.
pause
 echo Optional SVG: install Python, Cairo runtime, then python -m pip install cairosvg defusedxml pillow
 echo Set SMARTSEO_SVG_PYTHON in Apache environment to absolute python.exe path and restart Apache.
 echo Browser worker is administrator CLI only. See README for isolation requirements.

 echo V3.4 local mode: see MIGRATION.txt. Keep public mode disabled for local exemption on public hosting.
