@extends(auth()->user()->is_superadmin ? 'layouts.superadmin' : 'layouts.app')
@section('title', 'My Profile')
@section('content')

<div style="max-width:560px;margin:0 auto;">

    {{-- Header --}}
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
        <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);">My Profile</h1>
        <div style="display:flex;gap:8px;">
            <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
            <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-sm">✎ Edit</a>
        </div>
    </div>

    {{-- Identity card --}}
    <div class="card" style="padding:20px;margin-bottom:12px;">

        {{-- Avatar + name row --}}
        <div style="display:flex;align-items:center;gap:16px;padding-bottom:16px;margin-bottom:16px;border-bottom:1px solid var(--border);">
            <x-avatar :user="$user" :size="56" />
            <div>
                <div style="font-size:1rem;font-weight:700;color:var(--text-primary);line-height:1.2;">{{ $user->name }}</div>
                <div style="font-size:0.78rem;color:var(--text-secondary);margin-top:3px;">{{ $user->email }}</div>
                <div style="display:flex;gap:5px;flex-wrap:wrap;margin-top:6px;">
                    @if($user->is_superadmin)
                        <span class="badge badge-danger">Superadmin</span>
                    @else
                        @foreach($user->roles ?? [] as $role)
                            <span class="badge badge-primary">{{ ucfirst($role) }}</span>
                        @endforeach
                    @endif
                    <span class="badge {{ $user->is_active ? 'badge-success' : 'badge-danger' }}">
                        {{ $user->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Details rows --}}
        @php
        $rows = [
            ['Member since', $user->created_at->format('M d, Y')],
        ];
        if(!$user->is_superadmin && $user->tenant) {
            $rows[] = ['Organization', $user->tenant->settings['org_name'] ?? $user->tenant->name];
            $rows[] = ['Org status', $user->tenant->is_active ? '✓ Active' : '✗ Suspended'];
        }
        @endphp
        <div style="display:flex;flex-direction:column;gap:0;">
            @foreach($rows as [$label, $value])
            <div style="display:flex;justify-content:space-between;align-items:center;padding:9px 0;{{ !$loop->last ? 'border-bottom:1px solid var(--border);' : '' }}">
                <span style="font-size:0.72rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);">{{ $label }}</span>
                <span style="font-size:0.82rem;font-weight:500;color:var(--text-primary);">{{ $value }}</span>
            </div>
            @endforeach
        </div>
    </div>


</div>
@endsection
