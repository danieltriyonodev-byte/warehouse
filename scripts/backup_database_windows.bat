@echo off
REM Sesuaikan path mysqldump, user, password, dan folder backup
set MYSQLDUMP="C:\xampp\mysql\bin\mysqldump.exe"
set DB_NAME=warehouse
set DB_USER=root
set DB_PASS=
set BACKUP_DIR=C:\warehouse_backups
if not exist %BACKUP_DIR% mkdir %BACKUP_DIR%
set FILE=%BACKUP_DIR%\warehouse_%date:~-4%%date:~3,2%%date:~0,2%_%time:~0,2%%time:~3,2%.sql
%MYSQLDUMP% -u%DB_USER% %DB_NAME% > "%FILE%"
echo Backup selesai: %FILE%
