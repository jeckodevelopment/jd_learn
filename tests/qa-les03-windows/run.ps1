$ErrorActionPreference = 'Stop'
if ($env:RUNNER_OS -ne 'Windows' -or $env:GITHUB_REF -ne 'refs/heads/qa/les03-windows-20261221') {throw 'Expected isolated Windows QA branch.'}
function Check-Exit { if ($LASTEXITCODE -ne 0) { throw "External command failed: $LASTEXITCODE" } }
function Hash-MustMatch([string]$Path,[string]$Hash) { if ((Get-FileHash $Path -Algorithm SHA256).Hash -ne $Hash) { throw "Checksum mismatch for $(Split-Path $Path -Leaf)" } }
function Get-Package([string[]]$Urls,[string]$Path,[string]$Hash) {
  foreach ($Url in $Urls) {
    Write-Output "Fetching official dependency: $Url"
    curl.exe --fail --location --retry 2 --max-time 150 --silent --show-error --output $Path $Url
    if ($LASTEXITCODE -eq 0) { Hash-MustMatch $Path $Hash; return }
  }
  throw "No official URL served $(Split-Path $Path -Leaf)"
}
$repo = (Get-Location).Path
$work = Join-Path $env:RUNNER_TEMP ('jdles03-' + [guid]::NewGuid().ToString('N').Substring(0,8))
New-Item $work -ItemType Directory | Out-Null
$env:W = $work
$phpZip = Join-Path $work 'php.zip'
$phpDir = Join-Path $work 'php'
$site = Join-Path $work 'site'
$joomlaZip = Join-Path $work 'joomla.zip'
$wrapper = Join-Path $work 'candidate.zip'
Get-Package @('https://downloads.php.net/~windows/releases/php-8.4.29-Win32-vs17-x64.zip','https://downloads.php.net/~windows/releases/archives/php-8.4.29-Win32-vs17-x64.zip') $phpZip 'd330ec78316846eb34635bd4f84f0faac78245127e07fab78448478a7ee2b1d6'
Get-Package 'https://github.com/joomla/joomla-cms/releases/download/6.2.1/Joomla_6.2.1-Stable-Full_Package.zip' $joomlaZip '1587c4ec74131ac4cbcf44bce20af22f364486c4169d5c569fb53cf8029c169c'
$meta = gh api "repos/$env:GITHUB_REPOSITORY/actions/artifacts/17471682169" | ConvertFrom-Json
Check-Exit
if ($meta.expired -or $meta.workflow_run.id -ne 50877465503 -or $meta.workflow_run.head_sha -ne 'a87f1bb1e9bfa326dc04784b8669ecb55bd8ea31') { throw 'Incorrect candidate provenance.' }
gh api "repos/$env:GITHUB_REPOSITORY/actions/artifacts/17471682169/zip" > $wrapper
Check-Exit
Remove-Item Env:GH_TOKEN
Hash-MustMatch $wrapper '68d62846ac6128be58438507995aae1280aa5bbf5e2121443cfe675ca0bc604d'
Expand-Archive $wrapper (Join-Path $work 'candidate')
$package = (Get-ChildItem (Join-Path $work 'candidate') -Recurse -Filter 'pkg_jlms-0.74.79-dev.zip' | Select-Object -First 1).FullName
Hash-MustMatch $package '9c068f0ef32b2e92fd3140ca0897edc04c662e65185b337b30f7975f6879668e'
Expand-Archive $phpZip $phpDir
Expand-Archive $joomlaZip $site
$env:Path = "$phpDir;$env:Path"
$env:P = Join-Path $phpDir 'php.exe'
$env:FS = Join-Path $repo 'tests/materials-fixture.php'
$iniPath = Join-Path $phpDir 'php.ini'
$phpSlash = $phpDir.Replace('\','/')
$siteSlash = $site.Replace('\','/')
Set-Content -Encoding ascii $iniPath @"
extension_dir="$phpSlash/ext"
extension=curl
extension=fileinfo
extension=gd
extension=intl
extension=mbstring
extension=mysqli
extension=openssl
extension=pdo_mysql
extension=zip
display_errors=0
log_errors=1
date.timezone=UTC
upload_max_filesize=2M
post_max_size=4M
memory_limit=192M
"@
$mysqlCommand = Get-Command mysqld.exe -ErrorAction SilentlyContinue
if ($mysqlCommand) { $mysqld = $mysqlCommand.Source }
else {
  $search = @('C:\Program Files\MySQL','C:\tools\mysql','C:\ProgramData\chocolatey\lib\mysql') | Where-Object { Test-Path $_ }
  $mysqld = (Get-ChildItem $search -Filter mysqld.exe -File -Recurse -ErrorAction SilentlyContinue | Select-Object -First 1).FullName
}
if (-not $mysqld -or -not (Test-Path $mysqld)) { throw 'Native MySQL 8.4 server unavailable on the runner image.' }
$mysql = Join-Path (Split-Path $mysqld) 'mysql.exe'
$httpd = 'C:\tools\Apache24\bin\httpd.exe'
if (-not (Test-Path $httpd)) { throw 'Native Apache unavailable on the runner image.' }
$mysqlDir = Join-Path $work 'database'
$mysqlOut = Join-Path $work 'mysql.out'
$mysqlErr = Join-Path $work 'mysql.err'
$null = Start-Process $mysqld -ArgumentList @('--no-defaults','--initialize-insecure',"--datadir=`"$mysqlDir`"") -PassThru -Wait -NoNewWindow -RedirectStandardError $mysqlErr -RedirectStandardOutput $mysqlOut
if (-not (Test-Path (Join-Path $mysqlDir 'mysql'))) { throw 'MySQL isolated datadir did not initialize.' }
$mysqlp = Start-Process $mysqld -ArgumentList @('--no-defaults',"--datadir=`"$mysqlDir`"",'--port=18094','--bind-address=127.0.0.1','--mysqlx=OFF') -PassThru -NoNewWindow -RedirectStandardOutput (Join-Path $work 'db-host.out') -RedirectStandardError (Join-Path $work 'db-host.err')
try {
  $ready = $false
  for ($i=0; $i -lt 32; $i++) {
    if (Test-NetConnection 127.0.0.1 -Port 18094 -InformationLevel Quiet -WarningAction SilentlyContinue) { $ready=$true;break }
    Start-Sleep -Milliseconds 500
  }
  if (-not $ready) { throw 'MySQL loopback startup failed.' }
  & $mysql --no-defaults '--host=127.0.0.1' '--port=18094' '--user=root' '--protocol=TCP' -e "CREATE DATABASE jlms_test CHARACTER SET utf8mb4; CREATE USER 'qa_jlms'@'localhost' IDENTIFIED BY 'QaWindowsInternal2026Only!'; CREATE USER 'qa_jlms'@'127.0.0.1' IDENTIFIED BY 'QaWindowsInternal2026Only!'; GRANT ALL ON jlms_test.* TO 'qa_jlms'@'localhost'; GRANT ALL ON jlms_test.* TO 'qa_jlms'@'127.0.0.1';"
  Check-Exit
  $env:JLMS_TEST_DISPOSABLE='1'
  $env:JLMS_TEST_DSN='mysql:host=127.0.0.1;port=18094;dbname=jlms_test;charset=utf8mb4'
  $env:JLMS_TEST_USER='qa_jlms'
  $env:JLMS_TEST_PASSWORD='QaWindowsInternal2026Only!'
  & $env:P "$site/installation/joomla.php" install --site-name='Windows isolated QA' --admin-user='QA Operator' --admin-username=cioperator --admin-password='Ci-only-Long-Password-2026' --admin-email=ci@example.invalid --db-type=mysqli '--db-host=127.0.0.1:18094' --db-user=qa_jlms --db-pass='QaWindowsInternal2026Only!' --db-name=jlms_test --db-prefix=joomla_ --db-encryption=0 --public-folder="" --no-interaction
  Check-Exit
  $cfg = Join-Path $site 'configuration.php'
  $data = Get-Content $cfg -Raw
  $data = $data -replace '(\$mailonline\s*=\s*)(true|1);', '${1}false;'
  $data = $data -replace '(\$sef\s*=\s*)(true|1);', '${1}false;'
  Set-Content -Encoding utf8NoBOM $cfg $data
  & $env:P "$site/cli/joomla.php" extension:install "--path=$package" --no-interaction
  Check-Exit
  & $env:P "$repo/tests/qa-les03-windows/seed.php" $site
  Check-Exit
  $httpdConf = Join-Path $work 'httpd.conf'
  $ws = $work.Replace('\','/')
  Set-Content -Encoding ascii $httpdConf @"
ServerRoot "C:/tools/Apache24"
Listen 127.0.0.1:18092
ServerName 127.0.0.1:18092
LoadModule authz_core_module modules/mod_authz_core.so
LoadModule authz_host_module modules/mod_authz_host.so
LoadModule dir_module modules/mod_dir.so
LoadModule mime_module modules/mod_mime.so
LoadModule php_module "$phpSlash/php8apache2_4.dll"
PHPIniDir "$phpSlash"
DocumentRoot "$siteSlash"
DirectoryIndex index.php
ErrorLog "$ws/apache-errors.log"
PidFile "$ws/apache.pid"
<Directory "$siteSlash">
  AllowOverride None
  Require local
</Directory>
<FilesMatch "\.php$">
  SetHandler application/x-httpd-php
</FilesMatch>
"@
  & $httpd -f $httpdConf -t
  Check-Exit
  $hp = Start-Process $httpd -ArgumentList @('-f',"`"$httpdConf`"") -PassThru -NoNewWindow -RedirectStandardOutput (Join-Path $work 'apache.out') -RedirectStandardError (Join-Path $work 'apache.err')
  try {
    $ready = $false
    for ($i=0; $i -lt 20; $i++) {
      $reply = try {Invoke-WebRequest -UseBasicParsing -TimeoutSec 3 -Uri 'http://127.0.0.1:18092/administrator/'} catch {$null}
      if ($reply -and $reply.StatusCode -eq 200 -and $reply.Content -match 'form-login') { $ready=$true;break }
      Start-Sleep -Milliseconds 500
    }
    if (-not $ready) { throw 'Native Windows Apache Joomla readiness did not pass.' }
    & $httpd -v
    & $env:P -v
    & $mysql --no-defaults '--host=127.0.0.1' '--port=18094' '--user=root' '--protocol=TCP' -N -e 'SELECT VERSION();'
    Check-Exit
    Write-Output 'qa_product=0.74.79-dev qa_artifact=17471682169 qa_os=Windows qa_joomla=6.2.1 qa_http=Apache-mod_php'
    python "$repo/tests/qa-les03-windows/verify.py"
    Check-Exit
  } finally { if ($hp -and -not $hp.HasExited) { Stop-Process -Id $hp.Id -ErrorAction SilentlyContinue } }
} finally { if ($mysqlp -and -not $mysqlp.HasExited) { Stop-Process -Id $mysqlp.Id -ErrorAction SilentlyContinue } }
