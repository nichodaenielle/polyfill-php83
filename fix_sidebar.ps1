$f = 'c:\xampp\www\RECAP\resources\views\layouts\app.blade.php'
$c = [System.IO.File]::ReadAllText($f)

# Fix 5.1 - Admin attendance link: exclude attendance.create from wildcard
$c = $c.Replace(
    "route('attendance') }}` class=`"nav-link {{ request()->routeIs('attendance*') ? 'active' : '' }}`">`r`n                            <span class=`"nav-icon`">û</span>`r`n                            <span>Attendance</span>`r`n                        </a>`r`n                        <a href=`"{{ route('reports') }}",
    "route('attendance') }}` class=`"nav-link {{ request()->routeIs('attendance*') && !request()->routeIs('attendance.create') ? 'active' : '' }}`">`r`n                            <span class=`"nav-icon`">û</span>`r`n                            <span>Attendance</span>`r`n                        </a>`r`n                        <a href=`"{{ route('reports') }}"
)

[System.IO.File]::WriteAllText($f, $c)
Write-Output "Done"
