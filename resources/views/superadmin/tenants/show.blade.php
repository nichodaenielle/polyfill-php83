@extends('layouts.superadmin')

@section('title', $tenant->settings['org_name'] ?? $tenant->name)

@section('content')
@php
    $s   = $tenant->status ?? ($tenant->is_active ? 'active' : 'suspended');
    $cls = $s === 'active' ? 'badge-success' : ($s === 'pending_approval' ? 'badge-warning' : ($s === 'pending_verification' ? 'badge-primary' : 'badge-danger'));
@endphp

{{-- Page header --}}
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;flex-wrap:wrap;gap:10px;">
    <div style="display:flex;align-items:center;gap:12px;">
        <div style="width:38px;height:38px;border-radius:10px;background:linear-gradient(135deg,#7c3aed,#a78bfa);display:flex;align-items:center;justify-content:center;font-weight:700;color:white;font-size:1rem;flex-shrink:0;">
            {{ strtoupper(substr($tenant->settings['org_name'] ?? $tenant->name, 0, 1)) }}
        </div>
        <div>
            <div style="font-size:1.25rem;font-weight:700;line-height:1.2;">{{ $tenant->settings['org_name'] ?? $tenant->name }}</div>
            <div style="display:flex;align-items:center;gap:6px;margin-top:3px;">
                <span class="badge {{ $cls }}">{{ ucfirst(str_replace('_',' ',$s)) }}</span>
                <span style="font-size:0.75rem;color:var(--text-muted);font-family:monospace;">{{ $tenant->domain }}</span>
            </div>
        </div>
    </div>
    <div style="display:flex;gap:6px;">
        <a href="{{ route('superadmin.tenants.edit', $tenant) }}" class="btn btn-sm btn-secondary">✏ Edit</a>
        <a href="{{ route('superadmin.tenants.index') }}" class="btn btn-sm btn-ghost">← Back</a>
    </div>
</div>

{{-- Compact stats row --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:16px;">
    @foreach([['primary','👥',$stats['users'],'Users'],['success','🗂',$stats['records'],'Records'],['warning','📅',$stats['events'],'Events'],['success','✓',$stats['attendance'],'Attendance']] as [$color,$icon,$val,$label])
    <div style="background:var(--surface);border:1px solid var(--border);border-radius:12px;padding:14px 16px;display:flex;align-items:center;gap:12px;transition:var(--transition);">
        <div class="stat-icon {{ $color }}" style="width:36px;height:36px;font-size:1rem;flex-shrink:0;">{{ $icon }}</div>
        <div>
            <div style="font-size:1.5rem;font-weight:700;line-height:1;">{{ $val }}</div>
            <div style="font-size:0.75rem;color:var(--text-secondary);margin-top:2px;">{{ $label }}</div>
        </div>
    </div>
    @endforeach
</div>

<div style="display:grid;grid-template-columns:300px 1fr;gap:16px;align-items:start;">

    {{-- Left column --}}
    <div style="display:flex;flex-direction:column;gap:12px;">

        {{-- Tenant Info --}}
        <div class="card" style="padding:16px;margin-bottom:0;">
            <div style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);margin-bottom:10px;">Tenant Info</div>
            <div style="display:flex;flex-direction:column;gap:7px;font-size:0.8rem;">
                @if(!empty($tenant->settings['org_tagline']))
                <div style="display:flex;justify-content:space-between;gap:8px;">
                    <span style="color:var(--text-secondary);flex-shrink:0;">Tagline</span>
                    <span style="text-align:right;">{{ $tenant->settings['org_tagline'] }}</span>
                </div>
                @endif
                <div style="display:flex;justify-content:space-between;gap:8px;">
                    <span style="color:var(--text-secondary);flex-shrink:0;">Domain</span>
                    <code style="font-size:0.75rem;">{{ $tenant->domain }}</code>
                </div>
                <div style="display:flex;justify-content:space-between;gap:8px;">
                    <span style="color:var(--text-secondary);flex-shrink:0;">Active</span>
                    <span>{{ $tenant->is_active ? '✅ Yes' : '❌ No' }}</span>
                </div>
                <div style="height:1px;background:var(--border);margin:2px 0;"></div>
                <div style="display:flex;justify-content:space-between;gap:8px;">
                    <span style="color:var(--text-secondary);flex-shrink:0;">Registered</span>
                    <span style="text-align:right;">{{ $tenant->created_at->format('M d, Y') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;gap:8px;">
                    <span style="color:var(--text-secondary);flex-shrink:0;">Verified</span>
                    <span style="text-align:right;">{{ $tenant->email_verified_at?->format('M d, Y') ?? '—' }}</span>
                </div>
                @if($tenant->approved_at)
                <div style="display:flex;justify-content:space-between;gap:8px;">
                    <span style="color:var(--text-secondary);flex-shrink:0;">Approved</span>
                    <span style="text-align:right;">{{ $tenant->approved_at->format('M d, Y') }}</span>
                </div>
                @endif
                @if($tenant->registration_notes)
                <div style="background:#fef9c3;border:1px solid #fde68a;border-radius:6px;padding:8px 10px;color:#92400e;font-size:0.75rem;line-height:1.5;margin-top:2px;">
                    <strong>Note:</strong> {{ $tenant->registration_notes }}
                </div>
                @endif
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="card" style="padding:16px;margin-bottom:0;">
            <div style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);margin-bottom:10px;">Quick Actions</div>
            <div style="display:flex;flex-direction:column;gap:6px;">
                <a href="{{ route('superadmin.tenants.edit', $tenant) }}" class="btn btn-sm btn-secondary" style="justify-content:flex-start;">✏ Edit Organization</a>

                <form method="POST" action="{{ route('superadmin.tenants.toggle', $tenant) }}"
                      data-confirm="{{ $tenant->is_active ? 'Suspend tenant '.$tenant->name.'?' : 'Activate tenant '.$tenant->name.'?' }}">
                    @csrf
                    <button type="submit" class="btn btn-sm {{ $tenant->is_active ? 'btn-warning' : 'btn-success' }}" style="width:100%;justify-content:flex-start;">
                        {{ $tenant->is_active ? '⏸ Suspend' : '▶ Activate' }}
                    </button>
                </form>

                @if($stats['users'] > 0)
                <form method="POST" action="{{ route('superadmin.impersonate', $tenant) }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-secondary" style="width:100%;justify-content:flex-start;">👤 Impersonate Admin</button>
                </form>
                @endif

                @if($tenant->status === 'pending_approval')
                <div style="height:1px;background:var(--border);margin:2px 0;"></div>
                <form method="POST" action="{{ route('superadmin.tenants.approve', $tenant) }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-success" style="width:100%;justify-content:flex-start;">✓ Approve & Activate</button>
                </form>
                <form method="POST" action="{{ route('superadmin.tenants.reject', $tenant) }}" id="show-reject-form">
                    @csrf
                    <input type="hidden" name="reason">
                    <button type="button" class="btn btn-sm btn-danger" style="width:100%;justify-content:flex-start;" onclick="openRejectModal('show-reject-form')">✕ Reject</button>
                </form>
                @elseif($tenant->status === 'rejected')
                <div style="height:1px;background:var(--border);margin:2px 0;"></div>
                <form method="POST" action="{{ route('superadmin.tenants.approve', $tenant) }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-success" style="width:100%;justify-content:flex-start;">↩ Reconsider & Approve</button>
                </form>
                @endif

                @if($stats['users'] === 0)
                <div style="height:1px;background:var(--border);margin:2px 0;"></div>
                <form method="POST" action="{{ route('superadmin.tenants.destroy', $tenant) }}">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" style="width:100%;justify-content:flex-start;"
                        data-delete="Permanently delete tenant {{ $tenant->name }}? This cannot be undone.">
                        🗑 Delete Tenant
                    </button>
                </form>
                @endif
            </div>
        </div>

    </div>

    {{-- Right column --}}
    <div style="display:flex;flex-direction:column;gap:12px;">

        {{-- Users --}}
        <div class="card" style="padding:16px;margin-bottom:0;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
                <div style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);">Users</div>
                <span style="font-size:0.75rem;color:var(--text-muted);">{{ $stats['users'] }} total</span>
            </div>
            @if($users->isEmpty())
                <div style="text-align:center;padding:16px;color:var(--text-muted);font-size:0.8rem;">No users yet.</div>
            @else
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Roles</th>
                                <th style="text-align:center;">Active</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr>
                                <td style="padding:10px 16px;">
                                    <div style="display:flex;align-items:center;gap:7px;">
                                        <x-avatar :user="$user" :size="24" />
                                        <span style="font-weight:500;font-size:0.8rem;">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td style="font-size:0.75rem;color:var(--text-secondary);padding:10px 16px;">{{ $user->email }}</td>
                                <td style="padding:10px 16px;">
                                    @foreach($user->roles ?? [] as $role)
                                        <span class="badge badge-primary" style="margin-right:2px;font-size:0.65rem;">{{ $role }}</span>
                                    @endforeach
                                </td>
                                <td style="text-align:center;padding:10px 16px;">
                                    <span style="font-size:0.8rem;{{ $user->is_active ? 'color:var(--success)' : 'color:var(--danger)' }}">
                                        {{ $user->is_active ? '✓' : '✕' }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Recent Activity --}}
        <div class="card" style="padding:12px 14px;margin-bottom:0;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
                <div style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);">Recent Activity</div>
                <div style="display:flex;align-items:center;gap:4px;">
                    <label style="font-size:0.7rem;color:var(--text-muted);">Show</label>
                    <select id="activityPageLen" style="padding:1px 5px;border:1px solid var(--border);border-radius:4px;font-size:0.7rem;background:var(--surface);color:var(--text-primary);cursor:pointer;">
                        <option value="5" selected>5</option>
                        <option value="10">10</option>
                        <option value="25">25</option>
                    </select>
                </div>
            </div>
            @if($recentAuditLogs->isEmpty())
                <div style="text-align:center;padding:10px;color:var(--text-muted);font-size:0.75rem;">No activity yet.</div>
            @else
                <div id="activityList" style="font-size:0.75rem;">
                    @foreach($recentAuditLogs as $log)
                    @php
                        $dot  = $log->action === 'create' ? '#10b981' : ($log->action === 'delete' ? '#ef4444' : '#f59e0b');
                        $vals = $log->new_values ?? $log->old_values ?? [];
                        $recordLabel = $vals['name'] ?? $vals['title'] ?? $vals['event_name'] ?? null;
                        $recordLabel = $recordLabel ? '"'.$recordLabel.'"' : ('#'.$log->record_id);
                        $recordType  = isset($vals['type']) ? ' ('.$vals['type'].')' : '';
                    @endphp
                    <div class="activity-row" style="display:flex;align-items:baseline;gap:6px;padding:4px 0;border-bottom:1px solid var(--border);line-height:1.4;">
                        <span style="width:6px;height:6px;border-radius:50%;background:{{ $dot }};flex-shrink:0;margin-top:5px;"></span>
                        <div style="flex:1;min-width:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                            <strong style="color:var(--text-primary);">{{ $log->user?->name ?? 'System' }}</strong>
                            <span style="color:var(--text-secondary);"> {{ $log->action }}d </span>
                            <span style="color:var(--text-muted);">{{ str_replace('_',' ',$log->table_name) }} {{ $recordLabel }}{{ $recordType }}</span>
                        </div>
                        <span style="font-size:0.68rem;color:var(--text-muted);flex-shrink:0;">{{ $log->created_at->diffForHumans(null, true, true) }}</span>
                    </div>
                    @endforeach
                </div>
                <div id="activityMore" style="display:none;padding-top:6px;font-size:0.7rem;color:var(--text-muted);text-align:center;"></div>
            @endif
        </div>

    </div>
</div>

@push('scripts')
<script>
(function () {
    const sel  = document.getElementById('activityPageLen');
    const list = document.getElementById('activityList');
    const more = document.getElementById('activityMore');
    if (!sel || !list) return;

    function applyLimit() {
        const limit = parseInt(sel.value, 10);
        const rows  = list.querySelectorAll('.activity-row');
        let hidden  = 0;
        rows.forEach((row, i) => {
            const show = i < limit;
            row.style.display     = show ? '' : 'none';
            row.style.borderBottom = (show && i < limit - 1) ? '1px solid var(--border)' : 'none';
            if (!show) hidden++;
        });
        more.style.display = hidden > 0 ? '' : 'none';
        more.textContent   = hidden > 0 ? `${hidden} more row${hidden > 1 ? 's' : ''} not shown` : '';
    }

    sel.addEventListener('change', applyLimit);
    applyLimit();
})();
</script>
@endpush

@endsection
