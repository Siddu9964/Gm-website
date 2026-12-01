$ErrorActionPreference = 'SilentlyContinue'

$Root = Split-Path -Parent $PSScriptRoot
$PidFile = Join-Path $Root 'storage\services.pids.json'

if (-not (Test-Path $PidFile)) {
    Write-Host "No active services.pids.json found." -ForegroundColor Yellow
    exit 0
}

$entries = Get-Content -Path $PidFile -Raw | ConvertFrom-Json
foreach ($entry in $entries) {
    if ($entry.pid) {
        Stop-Process -Id $entry.pid -Force -ErrorAction SilentlyContinue
        Write-Host ("Stopped {0} (PID {1})" -f $entry.name, $entry.pid) -ForegroundColor Gray
    }
}

Remove-Item -Path $PidFile -Force -ErrorAction SilentlyContinue
Write-Host "All PHP microservices stopped." -ForegroundColor Green

