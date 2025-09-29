# Define firewall rule parameters
$ports = @(135, 137, 138, 139, 445)
$ruleName = "File and Printer Sharing (SMB)"
$protocol = "TCP"

# Check if running as Administrator
if (-not ([Security.Principal.WindowsPrincipal] [Security.Principal.WindowsIdentity]::GetCurrent()).IsInRole([Security.Principal.WindowsBuiltInRole] "Administrator")) {
    Write-Host "Please run this script as Administrator." -ForegroundColor Red
    exit 1
}

# Function to add firewall rules
function Add-FirewallRule {
    param (
        [string]$port,
        [string]$profile
    )
    
    $ruleExists = Get-NetFirewallRule -DisplayName "$ruleName - Port $port ($profile)" -ErrorAction SilentlyContinue

    if ($ruleExists) {
        Write-Host "Firewall rule for port $port ($profile) already exists. Skipping..." -ForegroundColor Yellow
    } else {
        New-NetFirewallRule -DisplayName "$ruleName - Port $port ($profile)" `
                            -Direction Inbound `
                            -Action Allow `
                            -Protocol $protocol `
                            -LocalPort $port `
                            -Profile $profile `
                            -Enabled True
        Write-Host "Firewall rule added: $ruleName - Port $port ($profile)" -ForegroundColor Green
    }
}

# Loop through ports and add rules for both Private and Public profiles
foreach ($port in $ports) {
    Add-FirewallRule -port $port -profile "Private"
    Add-FirewallRule -port $port -profile "Public"
}

Write-Host "All required firewall rules for folder sharing have been added." -ForegroundColor Cyan
