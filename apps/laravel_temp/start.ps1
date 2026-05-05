# AR Beni Culturali — Start dev server
# Run from: C:\...\detectImage\apps\laravel_temp
Write-Host "Avvio server su http://127.0.0.1:8000 ..." -ForegroundColor Cyan
Write-Host "API pubbliche:" -ForegroundColor White
Write-Host "  GET  http://127.0.0.1:8000/api/sites" -ForegroundColor Gray
Write-Host "  GET  http://127.0.0.1:8000/api/sites/1" -ForegroundColor Gray
Write-Host "  GET  http://127.0.0.1:8000/api/sites/1/ar-content" -ForegroundColor Gray
Write-Host "  GET  http://127.0.0.1:8000/api/sites/nearby?lat=40.7&lng=14.6&radius=5000" -ForegroundColor Gray
Write-Host "  GET  http://127.0.0.1:8000/api/ar/anchor-by-code/chiesa-sf-portale-001" -ForegroundColor Gray
Write-Host ""
Write-Host "Admin panel: http://127.0.0.1:8000/admin/sites  (login via /register prima)" -ForegroundColor Gray
Write-Host ""
Write-Host "Ctrl+C per fermare." -ForegroundColor Yellow
php artisan serve
