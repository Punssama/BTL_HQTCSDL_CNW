@echo off
chcp 65001 >nul
setlocal
title Mini Ecommerce - BTL HQTCSDL (Laravel + SQL Server)

pushd "%~dp0"

echo ============================================================
echo   MINI ECOMMERCE - HE THONG QUAN LY BAN HANG TRUC TUYEN
echo ============================================================
echo.

REM 1. Kiem tra chinh xac cong 127.0.0.1:8000 co dang lang nghe khong (TCP check)
powershell -NoProfile -Command "try { $c = New-Object Net.Sockets.TcpClient('127.0.0.1', 8000); $c.Close(); exit 0 } catch { exit 1 }" >nul 2>&1
if not errorlevel 1 (
    echo [OK] Server da chay san tai http://127.0.0.1:8000
    echo [OK] Dang mo trinh duyet...
    start "" "http://127.0.0.1:8000/login"
    timeout /t 2 >nul
    popd
    exit /b 0
)

REM 2. Tim PHP
set "PHP_BIN=php"
where php >nul 2>&1
if errorlevel 1 (
    if exist "D:\laragon\bin\php\php-8.3.36-Win32-vs16-x64\php.exe" (
        set "PHP_BIN=D:\laragon\bin\php\php-8.3.36-Win32-vs16-x64\php.exe"
    ) else (
        echo [LOI] Khong tim thay PHP. Hay kiem tra lai Laragon hoac bien moi truong PATH.
        pause
        popd
        exit /b 1
    )
)

REM 3. Kiem tra SQL Server service
sc query "MSSQL$SQLEXPRESS" | findstr /i "RUNNING" >nul 2>&1
if errorlevel 1 (
    echo [CANH BAO] Dich vu SQL Server ^(MSSQL$SQLEXPRESS^) chua chay.
    echo            Hay mo Services / SQL Server Configuration Manager de Start.
    echo.
) else (
    echo [OK] SQL Server ^(SQLEXPRESS^) dang hoat dong.
)

REM 4. Kiem tra thu vien & giao dien build
if not exist "vendor\autoload.php" (
    echo [LOI] Chua cai thu vien PHP. Hay chay: composer install
    pause
    popd
    exit /b 1
)

if not exist "public\build\manifest.json" (
    echo [THONG BAO] Chua co giao dien build, dang chay npm run build...
    call npm run build
)

echo [OK] Dang khoi dong server tai: http://127.0.0.1:8000
echo [OK] Trinh duyet se tu dong mo NGAY KHI server san sang...
echo.
echo   - Trang dang nhap           : http://127.0.0.1:8000/login
echo   - Trang dang ky tai khoan   : http://127.0.0.1:8000/register
echo   - Cua hang (Khach mua)      : http://127.0.0.1:8000/shop
echo   - Quay ban hang (Nhan vien) : http://127.0.0.1:8000/orders/pos
echo   - Phan quyen ung dung       : http://127.0.0.1:8000/rbac
echo.
echo Nhan Ctrl + C hoac dong cua so nay de tat server.
echo ============================================================
echo.

REM 5. Cho server lang nghe that su roi moi mo trinh duyet
start "" /b powershell -NoProfile -WindowStyle Hidden -Command "for($i=0;$i -lt 60;$i++){try{$c=New-Object Net.Sockets.TcpClient('127.0.0.1',8000);$c.Close();Start-Process 'http://127.0.0.1:8000/login';break}catch{Start-Sleep -Milliseconds 300}}"

"%PHP_BIN%" artisan serve --host=127.0.0.1 --port=8000

if errorlevel 1 (
    echo.
    echo [LOI] Server dung dot ngot. Kiem tra thong bao loi o tren.
    pause
)

popd
endlocal
