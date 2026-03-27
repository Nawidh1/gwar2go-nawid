param(
  [string]$HostAddress = "127.0.0.1",
  [int]$Port = 8000
)

$ErrorActionPreference = "Stop"

$projectRoot = Split-Path -Parent $MyInvocation.MyCommand.Path
$publicDir = Join-Path $projectRoot "public"

if (-not (Test-Path $publicDir)) {
  throw "Expected 'public' directory at: $publicDir"
}

Write-Host ""
Write-Host "Starting Gear2Go (no XAMPP/Apache)..." -ForegroundColor Cyan
Write-Host "URL: http://$HostAddress`:$Port" -ForegroundColor Green
Write-Host "Docroot: $publicDir"
Write-Host ""
Write-Host "Press Ctrl+C to stop."
Write-Host ""

php -S "$HostAddress`:$Port" -t "$publicDir"
