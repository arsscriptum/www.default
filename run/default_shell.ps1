$pwshPath = "C:\Programs\PowerShell\7\pwsh.exe"
$regPath = "HKLM:\SOFTWARE\OpenSSH"
$regName = "DefaultShell"

# Check if OpenSSH is installed
if (!(Test-Path $regPath)) {
    Write-Host "OpenSSH Server is not installed. Please install it first." -ForegroundColor Red
    exit 1
}

# Set PowerShell 7 as the default shell for SSH
try {
    Set-ItemProperty -Path $regPath -Name $regName -Value $pwshPath -Force
    Write-Host "Default SSH shell set to PowerShell 7 ($pwshPath)" -ForegroundColor Green

    # Restart SSH service to apply changes
    Restart-Service sshd -Force
    Write-Host "SSH service restarted successfully." -ForegroundColor Green
} catch {
    Write-Host "Failed to set default shell: $_" -ForegroundColor Red
}
