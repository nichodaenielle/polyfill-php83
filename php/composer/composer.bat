:: XAMPP-Lite https://xampplite.sf.net/

@echo off

if not defined XAMPP_LITE_ROOT ( 
    for %%I in ("%~dp0..\..\..") do set "XAMPP_LITE_ROOT=%%~fI"
)
where /q php.exe
if errorlevel 1 (
    if exist "%XAMPP_LITE_ROOT%\apps\php\php.exe" (
        set "PHP_EXE=%XAMPP_LITE_ROOT%\apps\php\php.exe"
    ) else (
        echo Unable to find php.exe
        exit /b
    )
) else (
    set "PHP_EXE=php.exe"
)

set "COMPOSER_HOME=%~dp0home"
set "COMPOSER_VENDOR_DIR=%XAMPP_LITE_ROOT%\tmp\composer\vendor"
set "COMPOSER_CACHE_DIR=%XAMPP_LITE_ROOT%\tmp\composer\cache"

"%PHP_EXE%" "%~dp0composer.phar" %*

