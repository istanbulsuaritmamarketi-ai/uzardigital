# Yigit Core Kokpit - Akilli ve Bagimsiz Baslatici
# Laragon ve Apache bagimsiz, izole 8989 portu uzerinden calisir.

$ErrorActionPreference = "SilentlyContinue"
$projectRoot = "C:\yigit-core"
Set-Location $projectRoot

$port = 8989
$targetUrl = "http://127.0.0.1:$port/dashboard"

# 1. PHP Binary Tespiti
$phpBin = "C:\Users\yigit\.config\herd-lite\bin\php.exe"
if (-not (Test-Path $phpBin)) {
    $found = (Get-Command php.exe -ErrorAction SilentlyContinue).Source
    if ($found) {
        $phpBin = $found
    } else {
        $laragonPhp = Get-ChildItem "C:\laragon\bin\php" -Filter "php.exe" -Recurse -ErrorAction SilentlyContinue | Select-Object -First 1 -ExpandProperty FullName
        if ($laragonPhp) {
            $phpBin = $laragonPhp
        }
    }
}

# 2. Port 8989 Gercekten Dinleniyor mu (State = Listen) Kontrolu
$isListening = (Get-NetTCPConnection -LocalPort $port -State Listen -ErrorAction SilentlyContinue) -ne $null

if (-not $isListening) {
    # PHP Server'i Windows Win32_Process ile Tamamen Bagimsiz Arka Planda Baslat
    $cmd = "`"$phpBin`" -S 127.0.0.1:$port -t `"$projectRoot\public`" `"$projectRoot\server.php`""
    Invoke-CimMethod -ClassName Win32_Process -MethodName Create -Arguments @{ CommandLine = $cmd; CurrentDirectory = $projectRoot } | Out-Null

    # Port Hazir Olana Kadar Bekle (Maksimum 5 Saniye)
    $sw = [System.Diagnostics.Stopwatch]::StartNew()
    while ($sw.ElapsedMilliseconds -lt 5000) {
        Start-Sleep -Milliseconds 200
        $isListening = (Get-NetTCPConnection -LocalPort $port -State Listen -ErrorAction SilentlyContinue) -ne $null
        if ($isListening) {
            break
        }
    }
}

# 3. Tarayiciyi Bagimsiz Masaustu Penceresi Olarak Ac
$browsers = @(
    "C:\Program Files\Google\Chrome\Application\chrome.exe",
    "C:\Program Files (x86)\Google\Chrome\Application\chrome.exe",
    "$env:LOCALAPPDATA\Google\Chrome\Application\chrome.exe",
    "C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe",
    "C:\Program Files\Microsoft\Edge\Application\msedge.exe"
)

$targetBrowser = $null
foreach ($b in $browsers) {
    if (Test-Path $b) {
        $targetBrowser = $b
        break
    }
}

if ($targetBrowser) {
    Start-Process -FilePath $targetBrowser -ArgumentList @("--app=$targetUrl", "--window-size=1440,900")
} else {
    Start-Process $targetUrl
}
