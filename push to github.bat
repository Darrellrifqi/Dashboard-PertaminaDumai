@echo off
setlocal enabledelayedexpansion
cd /d "%~dp0"

set "REPO_URL=https://github.com/Darrellrifqi/Dashboard-PertaminaDumai.git"
set "BRANCH=main"

echo ==================================================
echo   Push to GitHub - Dashboard Pertamina Dumai
echo ==================================================
echo.

where git >nul 2>nul
if errorlevel 1 (
    echo [ERROR] Git tidak ditemukan. Silakan install Git terlebih dahulu.
    pause
    exit /b 1
)

if not exist ".git" (
    echo [1/4] Inisialisasi repository Git...
    git init
) else (
    echo [1/4] Repository Git sudah ada.
)

git branch -M %BRANCH%

git remote get-url origin >nul 2>nul
if errorlevel 1 (
    echo [2/4] Menambahkan remote origin...
    git remote add origin %REPO_URL%
) else (
    echo [2/4] Memperbarui remote origin...
    git remote set-url origin %REPO_URL%
)

echo [3/4] Menyiapkan perubahan file...
git add -A
git diff --cached --quiet
if %errorlevel%==0 (
    echo Tidak ada perubahan baru untuk di-commit.
) else (
    for /f "tokens=1-3 delims=/ " %%a in ("%date%") do set "D=%%c-%%a-%%b"
    git commit -m "Update Dashboard Pertamina Dumai (%date% %time%)"
    if errorlevel 1 (
        echo [ERROR] Gagal melakukan commit. Pastikan git user.name dan user.email sudah diset.
        pause
        exit /b 1
    )
)

echo [4/4] Mengupload ke GitHub (%BRANCH%)...
git push -u origin %BRANCH%
if errorlevel 1 (
    echo.
    echo [PERHATIAN] Push gagal.
    echo Jika repo GitHub sudah berisi file awal ^(README/LICENSE^), jalankan:
    echo   git pull --rebase origin %BRANCH%
    echo lalu klik ulang file bat ini.
    pause
    exit /b 1
)

echo.
echo [SUKSES] Proyek berhasil di-push ke:
echo %REPO_URL%
echo.
pause
