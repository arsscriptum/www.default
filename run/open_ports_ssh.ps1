# Ensure the script runs as administrator
if (-not ([Security.Principal.WindowsPrincipal] [Security.Principal.WindowsIdentity]::GetCurrent()).IsInRole([Security.Principal.WindowsBuiltInRole] "Administrator")) {
    Write-Host "Please run this script as Administrator." -ForegroundColor Red
    exit
}

# Open SSH port (22) for both Private and Public
Write-Host "Opening port 22 (SSH) on Private and Public..." -ForegroundColor Cyan
New-NetFirewallRule -DisplayName "Allow SSH (Port 22)" -Direction Inbound -Action Allow -Protocol TCP -LocalPort 22 -Profile Private,Public -ErrorAction SilentlyContinue

# Open Remote Desktop port (3389) for both Private and Public
Write-Host "Opening Remote Desktop (Port 3389) on Private and Public..." -ForegroundColor Cyan
New-NetFirewallRule -DisplayName "Allow RDP (Port 3389)" -Direction Inbound -Action Allow -Protocol TCP -LocalPort 3389 -Profile Private,Public -ErrorAction SilentlyContinue

# Enable Windows Defender Firewall for both profiles
Write-Host "Reactivating Windows Defender Firewall (Private and Public Profiles)..." -ForegroundColor Yellow
Set-NetFirewallProfile -Profile Private,Public -Enabled True

Write-Host "Firewall rules applied, Private & Public firewall enabled." -ForegroundColor Green
