@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="grid stats-grid">
        <div class="card">
            <h3>Tenants</h3>
            <p class="value">{{ $counts['tenants'] }}</p>
            <p>Tenant organizations configured in the system.</p>
        </div>
        <div class="card">
            <h3>Users</h3>
            <p class="value">{{ $counts['users'] }}</p>
            <p>Registered users with access to the platform.</p>
        </div>
        <div class="card">
            <h3>Records</h3>
            <p class="value">{{ $counts['records'] }}</p>
            <p>Stored records for attendance and tracking.</p>
        </div>
        <div class="card">
            <h3>Events</h3>
            <p class="value">{{ $counts['events'] }}</p>
            <p>Scheduled events and sessions.</p>
        </div>
    </div>

    <div class="card" style="margin-top: 24px;">
        <h3>Quick actions</h3>
        <div class="grid cards-grid" style="margin-top: 18px;">
            <a class="card button-link" href="{{ route('records') }}">View records</a>
            <a class="card button-link" href="{{ route('events.index') }}">View events</a>
            <a class="card button-link" href="{{ route('attendance.index') }}">Attendance overview</a>
        </div>
    </div>

    <div class="footer-notice">
        Use the sidebar links to move between dashboard pages and explore system sections.
    </div>
@endsection
