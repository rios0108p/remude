# script to setup LAN access for the XAMPP project

$projectName = "Sistema_de_registro_de_ entrenadores_municipal"
$port = 80

# 1. Getting the local IP address
$localIP = (Get-NetIPAddress -AddressFamily IPv4 | Where-Object { $_.InterfaceAlias -notmatch 'Loopback|VirtualBox|VMware' -and $_.IPAddress -notlike '169.254.*' } | Select-Object -First 1).IPAddress

if (-not $localIP) {
    Write-Host "Error: No se pudo determinar la dirección IP local." -ForegroundColor Red
    exit
}

Write-Host "--- Configuración de Acceso LAN ---" -ForegroundColor Cyan
Write-Host "Tu dirección IP local es: $localIP" -ForegroundColor Green

# 2. Check and add firewall rule (requires admin privileges, but we can try or at least inform)
$ruleName = "XAMPP_HTTP_Access"

try {
    $existingRule = Get-NetFirewallRule -DisplayName $ruleName -ErrorAction SilentlyContinue
    if ($null -eq $existingRule) {
        Write-Host "Creando regla en el Firewall para el puerto $port..." -ForegroundColor Yellow
        New-NetFirewallRule -DisplayName $ruleName -Direction Inbound -LocalPort $port -Protocol TCP -Action Allow -ErrorAction Stop
        Write-Host "Regla creada con éxito." -ForegroundColor Green
    } else {
        Write-Host "La regla del Firewall '$ruleName' ya existe." -ForegroundColor Cyan
    }
} catch {
    Write-Host "Aviso: No se pudo configurar el Firewall automáticamente (posible falta de permisos)." -ForegroundColor Yellow
    Write-Host "Asegúrate de que el puerto $port esté abierto manualmente en el Firewall de Windows." -ForegroundColor Gray
}

# 3. Final instructions
$url = "http://$localIP/$projectName/"
Write-Host "`n--- LISTO ---" -ForegroundColor Cyan
Write-Host "Otros dispositivos en tu red pueden conectarse usando esta URL:" -ForegroundColor Yellow
Write-Host $url -ForegroundColor Green
Write-Host "`nNota: Ambos dispositivos deben estar en la misma red Wi-Fi o red local." -ForegroundColor Gray
