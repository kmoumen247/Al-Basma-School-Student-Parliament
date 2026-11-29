# Requires Windows Administrator privileges.
# Adds the local development hostname for the Student Parliament admin site.

$hostsPath = 'C:\Windows\System32\drivers\etc\hosts'
$hostname = 'al-basma-student-parliament.admin'
$entry = "127.0.0.1 $hostname"

$content = Get-Content -Path $hostsPath -Raw

if ($content -notmatch [regex]::Escape($entry)) {
    Add-Content -Path $hostsPath -Value "`r`n$entry"
}

Clear-DnsClientCache
Write-Host "تم ربط $hostname مع 127.0.0.1"
