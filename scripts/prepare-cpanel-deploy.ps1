param(
    [string]$ProjectRoot = (Resolve-Path (Join-Path $PSScriptRoot "..")).Path,
    [string]$OutputRoot = ""
)

$ErrorActionPreference = "Stop"

if ([string]::IsNullOrWhiteSpace($OutputRoot)) {
    $OutputRoot = Join-Path $ProjectRoot "deploy-build\cpanel"
}

$AppOut = Join-Path $OutputRoot "app"
$PublicOut = Join-Path $OutputRoot "public_html"

function Invoke-RoboCopy {
    param(
        [string]$Source,
        [string]$Destination,
        [string[]]$ExcludeDirs = @(),
        [string[]]$ExcludeFiles = @()
    )

    New-Item -ItemType Directory -Path $Destination -Force | Out-Null

    $roboArgs = @($Source, $Destination, "/E", "/R:1", "/W:1", "/NFL", "/NDL", "/NP")
    if ($ExcludeDirs.Count -gt 0) {
        $roboArgs += "/XD"
        $roboArgs += $ExcludeDirs
    }
    if ($ExcludeFiles.Count -gt 0) {
        $roboArgs += "/XF"
        $roboArgs += $ExcludeFiles
    }

    & robocopy @roboArgs | Out-Null
    $code = $LASTEXITCODE
    if ($code -gt 7) {
        throw "robocopy failed with code $code"
    }
}

Write-Host "Preparing cPanel deploy package..." -ForegroundColor Cyan
Write-Host "Project root: $ProjectRoot"
Write-Host "Output root : $OutputRoot"

if (Test-Path $OutputRoot) {
    Remove-Item -Recurse -Force $OutputRoot
}
New-Item -ItemType Directory -Path $OutputRoot -Force | Out-Null

# 1) Copy app root (without public and local-only folders).
Invoke-RoboCopy `
    -Source $ProjectRoot `
    -Destination $AppOut `
    -ExcludeDirs @(
        ".git",
        ".github",
        ".vscode",
        "node_modules",
        "deploy-build",
        "public"
    ) `
    -ExcludeFiles @(
        ".env",
        "*.log"
    )

# 2) Copy only public contents into deploy/public_html.
$PublicSource = Join-Path $ProjectRoot "public"
Invoke-RoboCopy `
    -Source $PublicSource `
    -Destination $PublicOut `
    -ExcludeDirs @("storage") `
    -ExcludeFiles @("hot")

# 3) Rewire public index.php for sibling app folder.
$indexPath = Join-Path $PublicOut "index.php"
if (!(Test-Path $indexPath)) {
    throw "index.php not found in $PublicOut"
}

$indexContent = Get-Content -Path $indexPath -Raw
$indexContent = $indexContent.Replace("__DIR__.'/../storage/framework/maintenance.php'", "__DIR__.'/../app/storage/framework/maintenance.php'")
$indexContent = $indexContent.Replace("__DIR__.'/../vendor/autoload.php'", "__DIR__.'/../app/vendor/autoload.php'")
$indexContent = $indexContent.Replace("__DIR__.'/../bootstrap/app.php'", "__DIR__.'/../app/bootstrap/app.php'")
Set-Content -Path $indexPath -Value $indexContent -NoNewline

Write-Host ""
Write-Host "Done." -ForegroundColor Green
Write-Host "Upload to cPanel:"
Write-Host " - $AppOut        -> ~/app"
Write-Host " - $PublicOut     -> ~/public_html"
Write-Host ""
Write-Host "Then on server run:"
Write-Host "cd ~/app"
Write-Host "php artisan optimize:clear"
Write-Host "php artisan migrate --force"
Write-Host "php artisan config:cache"
Write-Host "php artisan event:cache"
Write-Host "php artisan view:cache"
Write-Host ""
Write-Host "IMPORTANT (split layout): link storage for the WEB root:"
Write-Host "  cd ~/public_html && rm -rf storage && ln -s ../app/storage/app/public storage"
Write-Host "(php artisan storage:link targets ~/app/public, which is NOT used when docroot is public_html.)"

