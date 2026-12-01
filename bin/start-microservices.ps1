$ErrorActionPreference = 'Stop'
$ProgressPreference = 'SilentlyContinue'

$Root = Split-Path -Parent $PSScriptRoot
$StorageDir = Join-Path $Root 'storage'
if (-not (Test-Path $StorageDir)) {
    New-Item -ItemType Directory -Path $StorageDir -Force | Out-Null
}
$PidFile = Join-Path $StorageDir 'services.pids.json'

if (Test-Path $PidFile) {
    Write-Host "Stopping previously registered microservice processes..." -ForegroundColor Yellow
    & (Join-Path $PSScriptRoot 'stop-microservices.ps1')
}

$env:GM_SERVICE_TRANSPORT = 'http'
$env:CATALOG_SERVICE_URL = 'http://127.0.0.1:8001'
$env:DOCTOR_SERVICE_URL = 'http://127.0.0.1:8002'
$env:APPOINTMENT_SERVICE_URL = 'http://127.0.0.1:8003'
$env:DIAGNOSTICS_SERVICE_URL = 'http://127.0.0.1:8004'
$env:INQUIRY_SERVICE_URL = 'http://127.0.0.1:8005'

$services = @(
    @{ Name = 'catalog-service';     Port = 8001; Args = @('-S', '127.0.0.1:8001', (Join-Path $Root 'services\CatalogService\public\index.php')) },
    @{ Name = 'doctor-service';      Port = 8002; Args = @('-S', '127.0.0.1:8002', (Join-Path $Root 'services\DoctorService\public\index.php')) },
    @{ Name = 'appointment-service'; Port = 8003; Args = @('-S', '127.0.0.1:8003', (Join-Path $Root 'services\AppointmentService\public\index.php')) },
    @{ Name = 'diagnostics-service'; Port = 8004; Args = @('-S', '127.0.0.1:8004', (Join-Path $Root 'services\DiagnosticsService\public\index.php')) },
    @{ Name = 'inquiry-service';     Port = 8005; Args = @('-S', '127.0.0.1:8005', (Join-Path $Root 'services\InquiryService\public\index.php')) },
    @{ Name = 'api-gateway-web';     Port = 8000; Args = @('-S', '127.0.0.1:8000', '-t', $Root, (Join-Path $Root 'router.php')) }
)

$started = @()
foreach ($svc in $services) {
    $proc = Start-Process -FilePath 'php' -ArgumentList $svc.Args -WorkingDirectory $Root -WindowStyle Hidden -PassThru
    $started += @{
        name = $svc.Name
        port = $svc.Port
        pid  = $proc.Id
    }
    Write-Host ("Started {0,-22} on http://127.0.0.1:{1} (PID {2})" -f $svc.Name, $svc.Port, $proc.Id) -ForegroundColor Cyan
}

$started | ConvertTo-Json | Set-Content -Path $PidFile -Encoding UTF8

Start-Sleep -Milliseconds 700
try {
    $res = Invoke-RestMethod -Uri 'http://127.0.0.1:8000/api/microservices/status' -TimeoutSec 4
    Write-Host ""
    Write-Host "Gateway & All 5 Microservices Online! Transport: $($res.transport)" -ForegroundColor Green
    Write-Host "Open Web App: http://127.0.0.1:8000/" -ForegroundColor Green
    Write-Host "Stop Cluster: .\bin\stop-microservices.ps1" -ForegroundColor DarkGray
} catch {
    Write-Warning "Cluster started; health check returned: $($_.Exception.Message)"
}
