@extends('layouts.app')
@section('title', 'Audit Logs')
@push('page-hint')
<x-page-hint icon="🔍" dismiss-key="audit-logs">
    Audit logs record every create, update, and delete action in the system — who did it, when, and what changed.
    Click any row to expand the before/after field values. Use the filters to narrow by user, action type, table, or date range.
</x-page-hint>
@endpush
@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
    <div>
        <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">Audit Logs</h1>
        <p style="font-size:0.8rem;color:var(--text-secondary);margin-top:2px;">{{ $auditLogs->total() }} {{ $auditLogs->total() === 1 ? 'entry' : 'entries' }}</p>
    </div>
</div>

<div class="card" style="padding:0;overflow:hidden;">
    {{-- Toolbar --}}
    <div style="padding:14px 16px;border-bottom:1px solid var(--border);">
        <form method="GET" action="{{ route('audit-logs') }}" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
            @foreach(request()->except(['search','action','table_name','date_from','date_to','page']) as $k => $v)
                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
            @endforeach

            {{-- Search --}}
            <div style="position:relative;flex:1;min-width:160px;">
                <span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:0.85rem;pointer-events:none;">🔍</span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="User name, email or IP…"
                       style="width:100%;padding:7px 12px 7px 30px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;"
                       onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='var(--border)'">
            </div>

            {{-- Action filter --}}
            <select name="action" style="padding:7px 12px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;">
                <option value="">All actions</option>
                <option value="create" {{ request('action')==='create' ? 'selected' : '' }}>Create</option>
                <option value="update" {{ request('action')==='update' ? 'selected' : '' }}>Update</option>
                <option value="delete" {{ request('action')==='delete' ? 'selected' : '' }}>Delete</option>
            </select>

            {{-- Table filter --}}
            <select name="table_name" style="padding:7px 12px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;">
                <option value="">All tables</option>
                @foreach($tables as $t)
                    <option value="{{ $t }}" {{ request('table_name')===$t ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$t)) }}</option>
                @endforeach
            </select>

            {{-- Date range --}}
            <input type="date" name="date_from" value="{{ request('date_from') }}"
                   style="padding:7px 10px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;"
                   title="From date">
            <input type="date" name="date_to" value="{{ request('date_to') }}"
                   style="padding:7px 10px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;"
                   title="To date">

            <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
            @if(request('search') || request('action') || request('table_name') || request('date_from') || request('date_to'))
                <a href="{{ route('audit-logs') }}" class="btn btn-ghost btn-sm">✕ Clear</a>
            @endif

            <div style="margin-left:auto;">
                @include('layouts.per-page', ['perPage' => $perPage])
            </div>
        </form>
    </div>

    @if($auditLogs->isEmpty())
        <div class="empty-state" style="padding:48px 24px;">
            <div class="empty-state-icon">🔍</div>
            <div class="empty-state-title">No audit logs found</div>
            <div class="empty-state-description">Actions will appear here as users create, update, or delete records.</div>
        </div>
    @else
        <div style="overflow-x:auto;">
            <table class="table" style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr>
                        <th style="width:32px;"></th>
                        <th>When <span style="font-weight:400;text-transform:none;letter-spacing:0;color:var(--text-muted);">({{ $timezone ?? 'UTC' }})</span></th>
                        <th>Who</th>
                        <th>Action</th>
                        <th>Table</th>
                        <th>Subject</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($auditLogs as $log)
                    @php
                        $ac = ['create'=>'badge-success','update'=>'badge-warning','delete'=>'badge-danger'];
                        $rowId = 'al-'.$log->id;
                        $hasChanges = $log->old_values || $log->new_values;
                        $vals = $log->new_values ?? $log->old_values ?? [];
                        $skipFields = ['tenant_id','updated_at','created_at','created_by','id','data','filters',
                                       'record_id','event_id','marked_by','department_id','record_name','event_name','marked_by_name','created_by_name','instructor_name','subject_id',
                                       'instructor_id','student_record_id','expected_attendees','qr_code','barcode'];
                        switch ($log->table_name) {
                            case 'attendance':
                                $recName = $vals['record_name'] ?? (isset($vals['record_id']) ? optional(App\Models\Record::find($vals['record_id']))->name : null);
                                $evName  = $vals['event_name']  ?? (isset($vals['event_id'])  ? optional(App\Models\Event::find($vals['event_id']))->name   : null);
                                $subjectName = implode(' @ ', array_filter([$recName, $evName])) ?: null;
                                $subjectType = $vals['status'] ?? null;
                                break;
                            case 'student_subject_assignments':
                                $subjectName = $vals['subject']['name'] ?? null;
                                $subjectType = $vals['status'] ?? null;
                                break;
                            case 'events':
                                $subjectName = $vals['name'] ?? null;
                                $subjectType = $vals['attendance_mode'] ?? null;
                                break;
                            default:
                                $subjectName = $vals['name'] ?? $vals['title'] ?? null;
                                $subjectType = $vals['type'] ?? null;
                        }
                    @endphp
                    <tr class="al-row" style="cursor:{{ $hasChanges ? 'pointer' : 'default' }};"
                        @if($hasChanges) onclick="toggleDetail('{{ $rowId }}')" @endif>
                        <td style="text-align:center;color:var(--text-muted);font-size:0.75rem;">
                            @if($hasChanges)
                                <span id="{{ $rowId }}-icon" style="display:inline-block;transition:transform .2s;">▶</span>
                            @endif
                        </td>
                        <td style="font-size:0.78rem;white-space:nowrap;">
                            <span style="font-weight:600;color:var(--text-primary);">{{ \Carbon\Carbon::parse($log->created_at)->format('M d, Y') }}</span>
                            <span style="color:var(--text-muted);margin-left:4px;">{{ \Carbon\Carbon::parse($log->created_at)->format('H:i:s') }}</span>
                        </td>
                        <td style="font-size:0.82rem;">
                            <div style="font-weight:600;color:var(--text-primary);">{{ $log->user->name ?? '<deleted user>' }}</div>
                            <div style="font-size:0.72rem;color:var(--text-muted);">{{ $log->user->email ?? '—' }}</div>
                            @foreach($log->user->roles ?? [] as $role)
                                <span class="badge badge-primary" style="font-size:0.6rem;padding:1px 5px;">{{ $role }}</span>
                            @endforeach
                        </td>
                        <td><span class="badge {{ $ac[$log->action] ?? 'badge-primary' }}" style="font-size:0.65rem;">{{ ucfirst($log->action) }}</span></td>
                        <td style="font-size:0.8rem;font-weight:500;">{{ ucfirst(str_replace('_',' ',$log->table_name)) }}</td>
                        <td style="font-size:0.78rem;">
                            @if($subjectName)
                                <span style="font-weight:500;color:var(--text-primary);">{{ $subjectName }}</span>
                                @if($subjectType)
                                    <span style="color:var(--text-muted);font-size:0.7rem;"> ({{ $subjectType }})</span>
                                @endif
                                <div style="font-size:0.7rem;color:var(--text-muted);">#{{ $log->record_id }}</div>
                            @else
                                <span style="color:var(--text-muted);">#{{ $log->record_id }}</span>
                            @endif
                            @php
                                $skipFields = ['tenant_id','updated_at','created_at','created_by','id','data','filters'];
                                if ($log->action === 'update') {
                                    $str2 = fn($v) => is_array($v)||is_object($v) ? json_encode($v) : (string)($v ?? '');
                                    $old2 = $log->old_values ?? [];
                                    $new2 = $log->new_values ?? [];
                                    $affectedFields = array_values(array_filter(
                                        array_unique(array_merge(array_keys($old2), array_keys($new2))),
                                        fn($k) => !in_array($k, $skipFields) && $str2($old2[$k] ?? null) !== $str2($new2[$k] ?? null)
                                    ));
                                } elseif ($log->action === 'create') {
                                    $affectedFields = array_values(array_filter(
                                        array_keys($log->new_values ?? []),
                                        fn($k) => !in_array($k, $skipFields) && ($log->new_values[$k] ?? null) !== null && ($log->new_values[$k] ?? '') !== ''
                                    ));
                                } else {
                                    $affectedFields = array_values(array_filter(
                                        array_keys($log->old_values ?? []),
                                        fn($k) => !in_array($k, $skipFields)
                                    ));
                                }
                            @endphp
                            @if(count($affectedFields))
                                <div style="margin-top:4px;display:flex;flex-wrap:wrap;gap:3px;">
                                    @foreach(array_slice($affectedFields, 0, 5) as $f)
                                        <span style="font-size:0.65rem;background:var(--background);border:1px solid var(--border);border-radius:4px;padding:1px 5px;color:var(--text-secondary);">{{ str_replace('_',' ',$f) }}</span>
                                    @endforeach
                                    @if(count($affectedFields) > 5)
                                        <span style="font-size:0.65rem;color:var(--text-muted);">+{{ count($affectedFields)-5 }} more</span>
                                    @endif
                                </div>
                            @endif
                        </td>
                        <td style="font-size:0.75rem;color:var(--text-muted);font-family:monospace;">{{ $log->ip_address ?? '—' }}</td>
                    </tr>

                    @if($hasChanges)
                    <tr id="{{ $rowId }}" style="display:none;">
                        <td colspan="7" style="padding:0;background:var(--background);">
                            <div style="padding:16px 20px;border-top:1px solid var(--border);">

                                {{-- Meta row: user agent + timestamp --}}
                                <div style="display:flex;gap:24px;flex-wrap:wrap;margin-bottom:14px;font-size:0.75rem;color:var(--text-muted);">
                                    <span><strong>Log ID:</strong> #{{ $log->id }}</span>
                                    <span><strong>Timestamp:</strong> {{ \Carbon\Carbon::parse($log->created_at)->format('Y-m-d H:i:s') }} {{ $timezone ?? 'UTC' }}</span>
                                    <span><strong>IP:</strong> {{ $log->ip_address ?? '—' }}</span>
                                    @if($log->user_agent)
                                        <span style="flex:1;min-width:200px;"><strong>User Agent:</strong> {{ $log->user_agent }}</span>
                                    @endif
                                </div>

                                @php
                                    $old = $log->old_values ?? [];
                                    $new = $log->new_values ?? [];
                                    $allKeys = array_unique(array_merge(array_keys($old), array_keys($new)));
                                    $skip = ['tenant_id','updated_at','created_at','created_by','id','data','filters',
                                               'record_id','event_id','marked_by','department_id','record_name','event_name','marked_by_name','created_by_name','instructor_name',
                                               'subject_id','instructor_id','student_record_id',
                                               'expected_attendees','qr_code','barcode'];
                                    $allKeys = array_filter($allKeys, fn($k) => !in_array($k, $skip));
                                    // Safe stringify: handles nested arrays/objects
                                    $str = fn($v) => is_array($v) || is_object($v) ? json_encode($v, JSON_UNESCAPED_UNICODE) : (string)($v ?? '');
                                    $idResolved = array_filter([
                                        'Record'     => $new['record_name']    ?? $old['record_name']    ?? (($rid  = $new['record_id']  ?? $old['record_id']  ?? null) ? (optional(App\Models\Record::find($rid))->name  ?? '#'.$rid)  : null),
                                        'Event'      => $new['event_name']     ?? $old['event_name']     ?? (($eid  = $new['event_id']   ?? $old['event_id']   ?? null) ? (optional(App\Models\Event::find($eid))->name   ?? '#'.$eid)  : null),
                                        'Marked By'  => $new['marked_by_name'] ?? $old['marked_by_name'] ?? (($mid  = $new['marked_by']  ?? $old['marked_by']  ?? null) ? (optional(App\Models\User::find($mid))->name   ?? '#'.$mid)  : null),
                                        'Created By' => $new['created_by_name'] ?? $old['created_by_name'] ?? (($cbid = $new['created_by'] ?? $old['created_by'] ?? null) ? (optional(App\Models\User::find($cbid))->name  ?? '#'.$cbid) : null),
                                        'Instructor'    => $new['instructor_name']   ?? $old['instructor_name']   ?? (($iid  = $new['instructor_id'] ?? $old['instructor_id'] ?? null) ? (optional(App\Models\User::find($iid))->name   ?? '#'.$iid)  : null),
                                    ]);
                                @endphp

                                @if(count($idResolved))
                                    <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:12px;">
                                        @foreach($idResolved as $lbl => $nm)
                                        <div style="background:var(--surface);border:1px solid var(--border);border-radius:6px;padding:5px 10px;font-size:0.78rem;">
                                            <span style="font-size:0.65rem;font-weight:700;text-transform:uppercase;color:var(--text-muted);margin-right:4px;">{{$lbl}}</span>
                                            <span style="color:var(--text-primary);font-weight:500;">{{$nm}}</span>
                                        </div>
                                        @endforeach
                                    </div>
                                    @endif
                                @if($log->action === 'create')
                                    <div style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--text-secondary);margin-bottom:8px;">Created Values</div>
                                    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:6px;">
                                        @foreach($allKeys as $key)
                                            @php $val = $new[$key] ?? null; @endphp
                                            @if($val !== null && $val !== '')
                                            <div style="background:var(--surface);border:1px solid var(--border);border-radius:6px;padding:7px 10px;">
                                                <div style="font-size:0.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--text-muted);margin-bottom:2px;">{{ str_replace('_',' ',$key) }}</div>
                                                <div style="font-size:0.8rem;color:var(--text-primary);word-break:break-all;">{{ $str($val) }}</div>
                                            </div>
                                            @endif
                                        @endforeach
                                    </div>

                                @elseif($log->action === 'delete')
                                    <div style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--text-secondary);margin-bottom:8px;">Deleted Values</div>
                                    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:6px;">
                                        @foreach($allKeys as $key)
                                            @php $val = $old[$key] ?? null; @endphp
                                            @if($val !== null && $val !== '')
                                            <div style="background:var(--surface);border:1px solid var(--border);border-left:3px solid #ef4444;border-radius:6px;padding:7px 10px;">
                                                <div style="font-size:0.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--text-muted);margin-bottom:2px;">{{ str_replace('_',' ',$key) }}</div>
                                                <div style="font-size:0.8rem;color:#ef4444;word-break:break-all;">{{ $str($val) }}</div>
                                            </div>
                                            @endif
                                        @endforeach
                                    </div>

                                @else
                                    {{-- Update: show only changed fields as before/after --}}
                                    @php
                                        $changed = array_filter($allKeys, function($k) use ($old, $new, $str) {
                                            return $str($old[$k] ?? null) !== $str($new[$k] ?? null);
                                        });
                                        $changedKeys = array_values($changed);
                                        $unchanged = array_filter($allKeys, fn($k) => !in_array($k, $changedKeys));
                                    @endphp

                                    @if(count($changed))
                                        <div style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--text-secondary);margin-bottom:8px;">
                                            Changed Fields ({{ count($changed) }})
                                        </div>
                                        <div style="display:flex;flex-direction:column;gap:6px;margin-bottom:14px;">
                                            @foreach($changed as $key)
                                            @php
                                                $ov = $old[$key] ?? null;
                                                $nv = $new[$key] ?? null;
                                                $ovStr = $str($ov);
                                                $nvStr = $str($nv);
                                            @endphp
                                            <div style="background:var(--surface);border:1px solid var(--border);border-radius:6px;padding:8px 12px;">
                                                <div style="font-size:0.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--text-muted);margin-bottom:6px;">{{ str_replace('_',' ',$key) }}</div>
                                                <div style="display:flex;gap:8px;align-items:flex-start;flex-wrap:wrap;">
                                                    <div style="flex:1;min-width:120px;background:#fef2f2;border:1px solid #fecaca;border-radius:4px;padding:5px 8px;">
                                                        <div style="font-size:0.65rem;color:#ef4444;font-weight:700;margin-bottom:2px;">BEFORE</div>
                                                        <div style="font-size:0.8rem;color:#b91c1c;word-break:break-all;">{{ $ovStr !== '' && $ovStr !== null ? $ovStr : '(empty)' }}</div>
                                                    </div>
                                                    <div style="padding-top:14px;color:var(--text-muted);font-size:0.8rem;">→</div>
                                                    <div style="flex:1;min-width:120px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:4px;padding:5px 8px;">
                                                        <div style="font-size:0.65rem;color:#16a34a;font-weight:700;margin-bottom:2px;">AFTER</div>
                                                        <div style="font-size:0.8rem;color:#15803d;word-break:break-all;">{{ $nvStr !== '' && $nvStr !== null ? $nvStr : '(empty)' }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p style="font-size:0.8rem;color:var(--text-muted);">No field changes detected.</p>
                                    @endif

                                    @if(count($unchanged))
                                        <details style="margin-top:4px;">
                                            <summary style="font-size:0.72rem;color:var(--text-muted);cursor:pointer;user-select:none;">
                                                Show {{ count($unchanged) }} unchanged field(s)
                                            </summary>
                                            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:5px;margin-top:8px;">
                                                @foreach($unchanged as $key)
                                                @php $val = $new[$key] ?? $old[$key] ?? null; @endphp
                                                @if($val !== null && $val !== '')
                                                <div style="background:var(--surface);border:1px solid var(--border);border-radius:5px;padding:6px 9px;">
                                                    <div style="font-size:0.65rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--text-muted);margin-bottom:1px;">{{ str_replace('_',' ',$key) }}</div>
                                                    <div style="font-size:0.78rem;color:var(--text-secondary);word-break:break-all;">{{ $str($val) }}</div>
                                                </div>
                                                @endif
                                                @endforeach
                                            </div>
                                        </details>
                                    @endif
                                @endif

                            </div>
                        </td>
                    </tr>
                    @endif
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="display:flex;justify-content:flex-end;padding:12px 16px;border-top:1px solid var(--border);">
            {{ $auditLogs->links() }}
        </div>
    @endif
</div>

<style>
.table th { padding:9px 12px;font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-secondary);background:var(--background);border-bottom:1px solid var(--border); }
.table td { padding:9px 12px;border-bottom:1px solid var(--border);vertical-align:middle; }
.table tr:last-child td { border-bottom:none; }
.al-row:hover td { background:var(--background); }
</style>

@push('scripts')
<script>
function toggleDetail(id) {
    var row = document.getElementById(id);
    var icon = document.getElementById(id + '-icon');
    if (!row) return;
    var open = row.style.display !== 'none';
    row.style.display = open ? 'none' : 'table-row';
    if (icon) icon.style.transform = open ? '' : 'rotate(90deg)';
}
</script>
@endpush
@endsection
