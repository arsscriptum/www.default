
[CmdletBinding(DefaultParameterSetName = 'Default')]
param()

# Run with 
# Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('http://10.0.0.111:81/RunInstaller.ps1'))
# ====================================================
# ====================================================
$Script:RegistryPath = "HKCU:\Software\_onlineinstall"
# As admin or run as normal user
#[bool]$Script:AsAdmin = $False  
[bool]$Script:AsAdmin = $True 
# can be a zip file with multiple ps1 or a simgle ps1
#$Script:VersionUrl = "https://raw.githubusercontent.com/arsscriptum/winclient-psprofile/refs/heads/master/version.nfo"
$Script:VersionUrl = "http://10.0.0.111:81/version.nfo"
#$Script:DownloadUrl = "http://10.0.0.111:81/run.zip"
$Script:DownloadUrl = "http://10.0.0.111:81/msg.ps1"
#$Script:DownloadUrl = "http://arsscriptum.github.io/files/run.zip"
$Script:EnableLog = $True
$Script:CheckVersion = $False
# ====================================================
# ====================================================


function Write-ScriptLog {
    param (
        [Parameter(Mandatory=$true, Position=0)]
        [Alias('m')]
        [string]$Message,
        [Alias('f')]
        [ConsoleColor]$ForegroundColor = "White",
        [Alias('b')]
        [ConsoleColor]$BackgroundColor = "Blue",
        [Alias('n')]
        [switch]$NoNewLine
    )

    if ($Script:EnableLog) {
        $params = @{ Object = $Message; ForegroundColor = $ForegroundColor; BackgroundColor = $BackgroundColor }
        if ($NoNewLine) { $params['NoNewline'] = $true }
        Write-Host @params
    }
}

function Get-Downloader {

    [CmdletBinding()]
    param(
        [Parameter(Mandatory = $false)]
        [string]
        $Url,

        [Parameter(Mandatory = $false)]
        [string]
        $ProxyUrl,

        [Parameter(Mandatory = $false)]
        [System.Management.Automation.PSCredential]
        $ProxyCredential
    )

    $downloader = New-Object System.Net.WebClient

    $defaultCreds = [System.Net.CredentialCache]::DefaultCredentials
    if ($defaultCreds) {
        $downloader.Credentials = $defaultCreds
    }

    if ($ProxyUrl) {
        # Use explicitly set proxy.
        Write-ScriptLog "Using explicit proxy server '$ProxyUrl'." -f Cyan
        $proxy = New-Object System.Net.WebProxy -ArgumentList $ProxyUrl, <# bypassOnLocal: #> $true

        $proxy.Credentials = if ($ProxyCredential) {
            $ProxyCredential.GetNetworkCredential()
        } elseif ($defaultCreds) {
            $defaultCreds
        } else {
            Write-Warning "Default credentials were null, and no explicitly set proxy credentials were found. Attempting backup method."
            (Get-Credential).GetNetworkCredential()
        }

        if (-not $proxy.IsBypassed($Url)) {
            $downloader.Proxy = $proxy
        }
    } else {
        Write-ScriptLog "Not using proxy." -f Cyan
    }

    $downloader
}

function Request-String {

    [CmdletBinding()]
    param(
        [Parameter(Mandatory = $true)]
        [string]
        $Url,

        [Parameter(Mandatory = $false)]
        [hashtable]
        $ProxyConfiguration
    )
    $pref = $ProgressPreference
    $ProgressPreference = 'SilentlyContinue'
    (Get-Downloader $url @ProxyConfiguration).DownloadString($url)
    $ProgressPreference = $pref
}

function Request-File {
    [CmdletBinding()]
    param(
        [Parameter(Mandatory = $false)]
        [string]
        $Url,

        [Parameter(Mandatory = $false)]
        [string]
        $File,

        [Parameter(Mandatory = $false)]
        [hashtable]
        $ProxyConfiguration
    )
     $pref = $ProgressPreference
    $ProgressPreference = 'SilentlyContinue'
    Write-ScriptLog "Downloading $url to $file" -f Cyan
    (Get-Downloader $url @ProxyConfiguration).DownloadFile($url, $file)
    $ProgressPreference = $pref
}


function Install-7zip {
    [CmdletBinding()]
    param(
        [Parameter(Mandatory = $true)]
        [string]
        $Path,

        [Parameter(Mandatory = $false)]
        [hashtable]
        $ProxyConfiguration
    )
    if (-not (Test-Path ($Path))) {
        Write-ScriptLog "Downloading 7-Zip commandline tool prior to extraction."
        Request-File -Url 'https://community.chocolatey.org/7za.exe' -File $Path -ProxyConfiguration $ProxyConfiguration
    }
    else {
        Write-ScriptLog "7zip already present, skipping installation."
    }
}


function Set-PSConsoleWriter {
    [CmdletBinding()]
    param()
    if ($PSVersionTable.PSVersion.Major -gt 3) {
        return
    }

    try {

        $bindingFlags = [Reflection.BindingFlags] "Instance,NonPublic,GetField"
        $objectRef = $host.GetType().GetField("externalHostRef", $bindingFlags).GetValue($host)

        $bindingFlags = [Reflection.BindingFlags] "Instance,NonPublic,GetProperty"
        $consoleHost = $objectRef.GetType().GetProperty("Value", $bindingFlags).GetValue($objectRef, @())
        [void] $consoleHost.GetType().GetProperty("IsStandardOutputRedirected", $bindingFlags).GetValue($consoleHost, @())

        $bindingFlags = [Reflection.BindingFlags] "Instance,NonPublic,GetField"
        $field = $consoleHost.GetType().GetField("standardOutputWriter", $bindingFlags)
        $field.SetValue($consoleHost, [Console]::Out)

        [void] $consoleHost.GetType().GetProperty("IsStandardErrorRedirected", $bindingFlags).GetValue($consoleHost, @())
        $field2 = $consoleHost.GetType().GetField("standardErrorWriter", $bindingFlags)
        $field2.SetValue($consoleHost, [Console]::Error)
    } catch {
        Write-Warning "Unable to apply redirection fix."
    }
}



function Test-LatestVersion {
    [CmdletBinding()]
    param(
        [Parameter(Mandatory = $true)]
        [string]$Url
    )

    process{
      try{
        $LatestVersionString = Invoke-RestMethod $Url
        $IsInvalid = [string]::IsNullOrEmpty($LatestVersionString)
        if($IsInvalid){
            throw "cant get online version from $Url"
        }
        [Version]$LatestVersion = $LatestVersionString
        Write-ScriptLog "RegistryPath $Script:RegistryPath LatestVersion $LatestVersionString"
        $CurrentVersionString =(Get-ItemProperty -Path $Script:RegistryPath -ea ignore | Select-Object -ExpandProperty 'CurrentVersion')
         Write-ScriptLog "CurrentVersionString $CurrentVersionString"
        $IsInvalid = [string]::IsNullOrEmpty($CurrentVersionString)
        if($IsInvalid){
            Write-ScriptLog "New-ItemProperty $LatestVersionString"
            New-Item -Path $Script:RegistryPath  -Force -EA ignore | Out-null
            New-ItemProperty -Path $Script:RegistryPath -Name 'CurrentVersion' -Value $LatestVersionString -PropertyType 'String' -Force  -ErrorAction Ignore | Out-null
            return $True
        }
        [Version]$CurrentVersion = $CurrentVersionString
            
        Write-ScriptLog "CurrentVersion $CurrentVersion"
        [bool]$IsNewVersionReady = ($LatestVersion -gt $CurrentVersionString)

        return $IsNewVersionReady

      }catch{
        Write-Error "$_"
      }
    }
}


function Invoke-NewRandomPs1Filename {

    [CmdletBinding()]
    param()

        $rndName = (New-Guid).Guid -as [string]
        $rndName1 = $rndName.SubString(0,8)
        $rndName2 = $rndName.SubString(9,9)
        $rndPath = Join-Path "$env:TEMP" -ChildPath "$rndName1"
        $scriptFile = Join-Path "$rndPath" -ChildPath "$($rndName2).ps1"
        New-Item -Path $scriptFile -ItemType File -Force -ErrorAction Ignore | Out-Null 
        return $scriptFile
}

function Invoke-ExpandPackageFile {

    [CmdletBinding()]
    param(
        [Parameter(Mandatory = $True, Position = 0 )]
        [ValidateScript({Test-PAth -Path "$_" -PathType Leaf})]
        [string]$Path,
        [Parameter(Mandatory = $True, Position = 1 )]
        [ValidateScript({Test-PAth -Path "$_" -PathType Container})]
        [string]$Where
    )


  Write-ScriptLog "Extracting $Path to $Where"
  if ($PSVersionTable.PSVersion.Major -lt 5) {
    # Determine unzipping method
    # 7zip is the most compatible pre-PSv5.1 so use it unless asked to use builtin
    if ($UseNativeUnzip) {
        Write-ScriptLog 'Using built-in compression to unzip'

        try {
            $shellApplication = New-Object -ComObject Shell.Application
            $zipPackage = $shellApplication.NameSpace($Path)
            $destinationFolder = $shellApplication.NameSpace($Where)
            $destinationFolder.CopyHere($zipPackage.Items(), 0x10)
        } catch {
            Write-Warning "Unable to unzip package using built-in compression. Set `$env:UseWindowsCompression = ''` or omit -UseNativeUnzip and retry to use 7zip to unzip."
            throw $_
        }
    } else {
        $7zaExe = Join-Path $Where -ChildPath '7za.exe'
        Install-7zip -Path $7zaExe -ProxyConfiguration $proxyConfig

        $params = 'x -o"{0}" -bd -y "{1}"' -f $Where, $Path

        # use more robust Process as compared to Start-Process -Wait (which doesn't
        # wait for the process to finish in PowerShell v3)
        $process = New-Object System.Diagnostics.Process

        try {
            $process.StartInfo = New-Object System.Diagnostics.ProcessStartInfo -ArgumentList $7zaExe, $params
            $process.StartInfo.RedirectStandardOutput = $true
            $process.StartInfo.UseShellExecute = $false
            $process.StartInfo.WindowStyle = [System.Diagnostics.ProcessWindowStyle]::Hidden

            $null = $process.Start()
            $process.BeginOutputReadLine()
            $process.WaitForExit()

            $exitCode = $process.ExitCode
        }
        finally {
            $process.Dispose()
        }

        $errorMessage = "Unable to unzip package using 7zip. Perhaps try setting `$env:UseWindowsCompression = 'true' and call install again. Error:"
        if ($exitCode -ne 0) {
            $errorDetails = switch ($exitCode) {
                1 { "Some files could not be extracted" }
                2 { "7-Zip encountered a fatal error while extracting the files" }
                7 { "7-Zip command line error" }
                8 { "7-Zip out of memory" }
                255 { "Extraction cancelled by the user" }
                default { "7-Zip signalled an unknown error (code $exitCode)" }
            }

            throw ($errorMessage, $errorDetails -join [Environment]::NewLine)
        }
    }
  } else {
    Microsoft.PowerShell.Archive\Expand-Archive -Path $Path -DestinationPath $Where -Force
  }
}


function Invoke-Preparefile {
    [CmdletBinding()]
    param(
        [Parameter(Mandatory = $True, Position = 0 )]
        [string]$Url
    )

    try {
        [uri]$u=$Script:DownloadUrl
        $name = ($u.Segments[$u.Segments.Count-1])
        Write-ScriptLog "Downloading file: $Url" -f Cyan
        $file = Join-Path "$env:TEMP" -ChildPath "$name"

        Request-File -Url $Url -File $file 
        return $file 

    } catch {
        Write-Warning "$_"
    }
}

if (-not $env:TEMP) {
   $env:TEMP = Join-Path $env:SystemDrive -ChildPath 'temp'
}
$Title = @"
===================================================
Windows Installer - Updating Windows Components...
===================================================
"@

Clear-Host
Write-ScriptLog "$Title" -f Cyan

if($Script:CheckVersion){
 $ShouldRunLatestVersion = Test-LatestVersion $Script:VersionUrl

 if(!$ShouldRunLatestVersion){
   Write-ScriptLog "Version is up to date. exiting..." -f Cyan
   Start-Sleep 1
   exit
 }
}

try {
    Write-ScriptLog "Forcing web requests to allow TLS v1.2" -f Cyan
    [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072
}
catch {

}


[uri]$u=$Script:DownloadUrl
$Ext = ($u.Segments[$u.Segments.Count-1]).Split('.')[1]
$IsPS1 = $Ext -eq 'ps1'
$IsZIP = $Ext -eq 'zip'
 

$downloadedFile = Invoke-Preparefile $Script:DownloadUrl

if($IsZIP){
    $rndName = (New-Guid).Guid -as [string]
    $rndName1 = $rndName.SubString(0,8)
    $tempDir = Join-Path "$env:TEMP" -ChildPath "$rndName1"
    New-Item -Path $tempDir -ItemType Directory -Force -ErrorAction Ignore | Out-Null     
    Invoke-ExpandPackageFile -Path $downloadedFile -Where $tempDir
    [string[]]$ScriptsToRun =  Get-ChildItem -Path "$tempDir" -File -Filter "*.ps1" | Select -ExpandProperty Fullname

}else{
   [string[]]$ScriptsToRun = $downloadedFile
}    

$Count = $ScriptsToRun.Count
Write-ScriptLog "$Count files to run..." -f Cyan

$scriptContent = @"
`$ScriptPaths = @(
$(($ScriptsToRun | ForEach-Object { "`"$_`"" }) -join ",`n")
)
foreach (`$script in `$ScriptPaths) {
    if (Test-Path `$script) {
      `$n=`$((gi `"`$script`").Name) ; `$s= [string]::new('=',70) ; `$v=(70/2)-`$n.Length ; `$sp= [string]::new(' ',`$v + (`$n.Length/2))
       Write-Host `"``n`$s`" -f DarkYellow ; Write-Host `"`$sp`$n`$sp`" -f DarkRed ; Write-Host `"`$s``n`" -f DarkYellow 
       & `$script
    } else {
      Write-Host "File not found: `$script" -ForegroundColor Red
    }
}
# DEBUG WAIT
# Write-ScriptLog 'exiting...' -f DarkYellow ; 5..1 | % { Write-ScriptLog '.' -NoNewLine -f DarkRed ; Start-Sleep 1 }
"@

$ScriptToRun = Invoke-NewRandomPs1Filename
$scriptContent | Set-Content -Path $ScriptToRun -Encoding UTF8

if($Script:AsAdmin){
   #This will self elevate the script so with a UAC prompt since this script needs to be run as an Administrator in order to function properly.
   If (!([Security.Principal.WindowsPrincipal][Security.Principal.WindowsIdentity]::GetCurrent()).IsInRole([Security.Principal.WindowsBuiltInRole]'Administrator')) {
    Start-Sleep 1
    Write-ScriptLog "Launching in Admin mode" -f Cyan
    Start-Process pwsh.exe -ArgumentList ("-NoProfile -ExecutionPolicy Bypass -File `"{0}`"" -f $ScriptToRun) -Verb RunAs
  }else{
    Start-Sleep 1
    Write-ScriptLog "Already Admin, running script..." -f Cyan
    . "$ScriptToRun"
  } 
}else{
    . "$ScriptToRun"
}

$LatestVersionString = Invoke-RestMethod $Script:VersionUrl

Set-ItemProperty -Path $Script:RegistryPath -Name 'CurrentVersion' -Value $LatestVersionString -Force -ErrorAction Ignore | Out-null


Start-Sleep 2
exit