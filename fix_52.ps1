$f = 'c:\xampp\www\RECAP\resources\views\layouts\app.blade.php'
$c = [System.IO.File]::ReadAllText($f)

$old = "<div class=`"nav-title`">Tools</div>`n                        <a href=`"{{ route('scanner') }}`" class=`"nav-link {{ request()->routeIs('scanner*') ? 'active' : '' }}`">`n                            <span class=`"nav-icon`">??</span>`n                            <span>Scanner</span>`n                            <span class=`"nav-badge`">Quick</span>`n                        </a>`n                    </div>`n                @endif`n`n                {{-- Staff Navigation"

$new = "<div class=`"nav-title`">Tools</div>`n                        <a href=`"{{ route('attendance.create') }}`" class=`"nav-link {{ request()->routeIs('attendance.create') ? 'active' : '' }}`">`n                            <span class=`"nav-icon`">&#x2713;</span>`n                            <span>Mark Attendance</span>`n                        </a>`n                        <a href=`"{{ route('scanner') }}`" class=`"nav-link {{ request()->routeIs('scanner*') ? 'active' : '' }}`">`n                            <span class=`"nav-icon`">??</span>`n                            <span>Scanner</span>`n                            <span class=`"nav-badge`">Quick</span>`n                        </a>`n                    </div>`n                @endif`n`n                {{-- Staff Navigation"

if ($c.Contains($old)) {
    $c = $c.Replace($old, $new)
    [System.IO.File]::WriteAllText($f, $c)
    Write-Output "Fix 5.2 applied successfully"
} else {
    Write-Output "Pattern not found"
    # Debug: show what's around Tools
    $idx = $c.IndexOf("nav-title`">Tools")
    Write-Output ("Tools found at: " + $idx)
    $bytes = [System.Text.Encoding]::UTF8.GetBytes($c.Substring($idx, 50))
    Write-Output ($bytes -join ",")
}
