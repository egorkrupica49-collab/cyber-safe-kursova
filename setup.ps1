$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot

if (-not (Test-Path '.env')) {
    Copy-Item '.env.example' '.env'
    Write-Host 'Створено файл .env' -ForegroundColor Green
}

composer install
php artisan key:generate
php artisan migrate:fresh --seed --force
php artisan storage:link
npm install
npm run build

Write-Host ''
Write-Host 'Готово. Запустіть сервер командою:  php artisan serve' -ForegroundColor Green
Write-Host 'Адміністратор: admin@cyber.test / password'
Write-Host 'Користувач:    olena@cyber.test / password'
