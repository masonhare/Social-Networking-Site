[CmdletBinding()]
param(
    [ValidateRange(1024, 65535)] [int] $WebPort = 8000,
    [ValidateRange(1024, 65535)] [int] $DatabasePort = 13306,
    [string] $ArchiveDirectory = (Join-Path $env:USERPROFILE 'Downloads'),
    [switch] $NoBrowser
)

$ErrorActionPreference = 'Stop'
if ($WebPort -eq $DatabasePort) { throw 'The website and database need different ports.' }

$sha = [Security.Cryptography.SHA256]::Create()
try {
    $pathBytes = [Text.Encoding]::UTF8.GetBytes($PSScriptRoot.ToLowerInvariant())
    $projectId = [BitConverter]::ToString($sha.ComputeHash($pathBytes)).Replace('-', '').Substring(0, 12)
} finally {
    $sha.Dispose()
}
$state = Join-Path ([IO.Path]::GetTempPath()) "social-networking-site-$projectId"
New-Item -ItemType Directory -Path $state -Force | Out-Null

function Get-Runtime($Name, $Url, $Executable, $Checksum) {
    $archiveName = ($Url -split '/')[-1]
    $runtimeDir = Join-Path $state ([IO.Path]::GetFileNameWithoutExtension($archiveName))
    $target = Join-Path $runtimeDir $Executable
    $installed = Join-Path $runtimeDir '.extracted'
    if ((Test-Path -LiteralPath $target) -and (Test-Path -LiteralPath $installed)) { return $target }

    $archive = Join-Path $ArchiveDirectory $archiveName
    if (!(Test-Path -LiteralPath $archive)) {
        $archive = Join-Path $state "download-$archiveName"
        Write-Host "Downloading $Name..."
        try {
            Invoke-WebRequest -Uri $Url -OutFile $archive -UseBasicParsing -TimeoutSec 240
        } catch {
            throw "Could not download $Name. Place $archiveName in '$ArchiveDirectory' and rerun. $($_.Exception.Message)"
        }
    }
    if ($Checksum -and (Get-FileHash -LiteralPath $archive -Algorithm MD5).Hash -ne $Checksum) {
        throw "$Name archive does not match the vendor checksum."
    }

    New-Item -ItemType Directory -Path $runtimeDir -Force | Out-Null
    & tar.exe -xf $archive -C $runtimeDir
    if ($LASTEXITCODE -ne 0 -or !(Test-Path -LiteralPath $target)) {
        throw "Could not extract $Name from '$archive'."
    }
    New-Item -ItemType File -Path $installed -Force | Out-Null
    return $target
}

function Resolve-LocalPort([int] $Port, [string] $Option, [bool] $Explicit) {
    $listener = [Net.Sockets.TcpListener]::new([Net.IPAddress]::Loopback, $Port)
    try {
        $listener.Start()
        return $Port
    } catch [Net.Sockets.SocketException] {
        if ($Explicit) { throw "Port $Port is unavailable. Choose another port with -$Option." }
    } finally {
        $listener.Stop()
    }

    $listener = [Net.Sockets.TcpListener]::new([Net.IPAddress]::Loopback, 0)
    try {
        $listener.Start()
        $availablePort = $listener.LocalEndpoint.Port
        Write-Host "Port $Port is busy. Using $availablePort for -$Option."
        return $availablePort
    } finally {
        $listener.Stop()
    }
}

$mutex = [Threading.Mutex]::new($false, "SocialNetworkingSite-$projectId")
$locked = $false
$mysqlProcess = $null
$phpProcess = $null
$originalConfig = @{}

try {
    try { $locked = $mutex.WaitOne(0) } catch [Threading.AbandonedMutexException] { $locked = $true }
    if (!$locked) { throw 'The site is already starting or running in another terminal.' }
    $WebPort = Resolve-LocalPort $WebPort 'WebPort' ($PSBoundParameters.ContainsKey('WebPort'))
    $DatabasePort = Resolve-LocalPort $DatabasePort 'DatabasePort' ($PSBoundParameters.ContainsKey('DatabasePort'))

    $php = Get-Runtime 'PHP' 'https://downloads.php.net/~windows/releases/archives/php-8.4.27-nts-Win32-vs17-x64.zip' 'php.exe'
    $mysqld = Get-Runtime 'MySQL' 'https://dev.mysql.com/get/Downloads/MySQL-8.4/mysql-8.4.13.1-winx64.zip' 'mysql-8.4.13.1-winx64\bin\mysqld.exe' 'd05e97a33b1bb0f49d88f09447bc3f9c'
    $mysqlBin = Split-Path $mysqld
    $mysql = Join-Path $mysqlBin 'mysql.exe'
    $mysqlAdmin = Join-Path $mysqlBin 'mysqladmin.exe'
    $baseDir = Split-Path $mysqlBin
    $dataDir = Join-Path $state 'mysql-data'
    $mysqlLog = Join-Path $state 'mysql.log'
    $phpLog = Join-Path $state 'php.log'
    $sessionDir = (New-Item -ItemType Directory -Path (Join-Path $state 'sessions') -Force).FullName
    $secretFile = Join-Path $state 'mysql-passwords.txt'
    if (!(Test-Path -LiteralPath $secretFile)) {
        @([guid]::NewGuid().ToString('N'), [guid]::NewGuid().ToString('N')) |
            Set-Content -LiteralPath $secretFile -Encoding Ascii
    }
    $rootPassword, $appPassword = Get-Content -LiteralPath $secretFile

    $phpIni = Join-Path $state 'php.ini'
    $extensionDir = (Join-Path (Split-Path $php) 'ext').Replace('\', '/')
    $phpSettings = @(
        ('extension_dir = "{0}"' -f $extensionDir)
        'extension = mysqli'
        'extension = mbstring'
        ('session.save_path = "{0}"' -f $sessionDir.Replace('\', '/'))
    )
    [IO.File]::WriteAllLines($phpIni, $phpSettings, [Text.UTF8Encoding]::new($false))
    $phpOptions = @('-c', $phpIni)
    & $php @phpOptions --ri mysqli | Out-Null
    if ($LASTEXITCODE -ne 0) { throw "PHP could not load mysqli using '$phpIni'." }
    & $php @phpOptions --ri mbstring | Out-Null
    if ($LASTEXITCODE -ne 0) { throw "PHP could not load mbstring using '$phpIni'." }

    $serverOptions = @('--no-defaults', "--basedir=$baseDir", "--datadir=$dataDir", "--log-error=$mysqlLog")
    if (!(Test-Path -LiteralPath (Join-Path $dataDir 'mysql.ibd'))) {
        Write-Host 'Initializing the local demo database...'
        & $mysqld @serverOptions --initialize-insecure
        if ($LASTEXITCODE -ne 0) { throw "MySQL initialization failed. See '$mysqlLog'." }
    }

    $initFile = Join-Path $state 'mysql-start.sql'
    @(
        "ALTER USER 'root'@'localhost' IDENTIFIED BY '$rootPassword';"
        "CREATE USER IF NOT EXISTS 'social_demo'@'127.0.0.1' IDENTIFIED BY '$appPassword';"
        "GRANT SELECT, INSERT, UPDATE, DELETE ON Comp440SocialNetworkWebsite.* TO 'social_demo'@'127.0.0.1';"
    ) | Set-Content -LiteralPath $initFile -Encoding Ascii

    $clientConfig = Join-Path $state 'mysql-client.cnf'
    @('[client]', 'host=127.0.0.1', "port=$DatabasePort", 'user=root', "password=$rootPassword") |
        Set-Content -LiteralPath $clientConfig -Encoding Ascii
    $clientOptions = @("--defaults-file=$clientConfig", '--connect-timeout=1')
    $serverOptions += @("--init-file=$initFile", '--bind-address=127.0.0.1', "--port=$DatabasePort", '--mysqlx=OFF')
    $mysqlProcess = Start-Process -FilePath $mysqld -ArgumentList ($serverOptions | ForEach-Object { '"' + $_ + '"' }) -WindowStyle Hidden -PassThru

    $ready = $false
    for ($attempt = 0; $attempt -lt 60 -and !$mysqlProcess.HasExited; $attempt++) {
        try {
            $result = & $mysql @clientOptions --silent --skip-column-names --execute='SELECT 1' 2>$null
            if ($LASTEXITCODE -eq 0 -and $result -eq '1') { $ready = $true; break }
        } catch { }
        Start-Sleep -Seconds 1
    }
    if (!$ready) { throw "MySQL could not start. See '$mysqlLog'." }

    $config = @{
        SOCIAL_DB_HOST = '127.0.0.1'
        SOCIAL_DB_PORT = "$DatabasePort"
        SOCIAL_DB_USER = 'social_demo'
        SOCIAL_DB_PASSWORD = $appPassword
        SOCIAL_DB_NAME = 'Comp440SocialNetworkWebsite'
    }
    foreach ($setting in $config.GetEnumerator()) {
        $originalConfig[$setting.Key] = [Environment]::GetEnvironmentVariable($setting.Key)
        [Environment]::SetEnvironmentVariable($setting.Key, $setting.Value)
    }

    Push-Location $PSScriptRoot
    try {
        & $mysql @clientOptions --execute='SOURCE schema.sql'
        if ($LASTEXITCODE -ne 0) { throw 'Could not import schema.sql.' }
        $seedReceipt = Join-Path $dataDir '.social-site-demo-sha256'
        $seedHash = (Get-FileHash -LiteralPath 'docs/demo-data.php' -Algorithm SHA256).Hash
        if (!(Test-Path -LiteralPath $seedReceipt) -or (Get-Content -LiteralPath $seedReceipt -Raw).Trim() -ne $seedHash) {
            & $php @phpOptions 'docs/demo-data.php' '--local-demo'
            if ($LASTEXITCODE -ne 0) { throw 'Could not load demo data.' }
            Set-Content -LiteralPath $seedReceipt -Value $seedHash -Encoding Ascii
        }
    } finally {
        Pop-Location
    }

    $webOptions = $phpOptions + @('-S', "127.0.0.1:$WebPort")
    $phpProcess = Start-Process -FilePath $php -ArgumentList ($webOptions | ForEach-Object { '"' + $_ + '"' }) -WorkingDirectory $PSScriptRoot -RedirectStandardError $phpLog -WindowStyle Hidden -PassThru
    $baseUrl = "http://127.0.0.1:$WebPort"
    $loginUrl = "$baseUrl/views/login.php"
    $ready = $false
    for ($attempt = 0; $attempt -lt 20 -and !$phpProcess.HasExited; $attempt++) {
        try {
            $health = Invoke-WebRequest -Uri "$baseUrl/server_test.php" -UseBasicParsing -TimeoutSec 2
            $login = Invoke-WebRequest -Uri $loginUrl -UseBasicParsing -TimeoutSec 2
            if ($health.Content -match 'Connection GOOD' -and $login.Content -match 'name="login_username"') {
                $ready = $true
                break
            }
        } catch { }
        Start-Sleep -Milliseconds 500
    }
    if (!$ready) { throw "The site failed its startup check. See '$phpLog'." }

    $loginForm = @{
        login = 'Login'
        login_username = 'demo_maya'
        login_password = 'SocialDemo2026!'
    }
    $feedResponse = Invoke-WebRequest -Uri "$baseUrl/controllers/auth.php" -UseBasicParsing -TimeoutSec 5 -Method Post -Body $loginForm -SessionVariable demoSession
    if ($feedResponse.Content -notmatch 'Welcome, demo_maya!') {
        throw "The demo account could not sign in. See '$phpLog'."
    }

    Write-Host "Social Networking Site is running at $loginUrl"
    Write-Host 'Demo login: demo_maya / SocialDemo2026!'
    Write-Host 'Press Ctrl+C to stop the local servers.'
    if (!$NoBrowser) {
        try {
            Start-Process -FilePath $loginUrl
        } catch {
            Write-Warning "Could not open the default browser. Open $loginUrl manually."
        }
    }
    while (!$phpProcess.HasExited -and !$mysqlProcess.HasExited) { Start-Sleep -Seconds 1 }
    throw "A local server stopped unexpectedly. See the logs in '$state'."
} finally {
    if ($phpProcess -and !$phpProcess.HasExited) { Stop-Process -Id $phpProcess.Id -ErrorAction SilentlyContinue }
    if ($mysqlProcess -and !$mysqlProcess.HasExited) {
        try { & $mysqlAdmin @clientOptions shutdown 2>$null } catch { }
        if (!$mysqlProcess.WaitForExit(5000)) { Stop-Process -Id $mysqlProcess.Id -ErrorAction SilentlyContinue }
    }
    foreach ($setting in $originalConfig.GetEnumerator()) {
        [Environment]::SetEnvironmentVariable($setting.Key, $setting.Value)
    }
    if ($locked) { $mutex.ReleaseMutex() }
    $mutex.Dispose()
}
