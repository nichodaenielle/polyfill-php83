@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="dashboard-header">
    <h1 class="page-title">Dashboard</h1>
    <p class="page-subtitle">Welcome to RECAP - Your attendance management system</p>
</div>

<!-- Quick Stats -->
<div class="stats-grid">
    <div class="card stat-card">
        <div class="stat-icon">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="3" width="18" height="18" rx="2"/>
                <path d="M3 9h18M9 21V9"/>
            </svg>
        </div>
        <div class="stat-content">
            <h3>Active Events</h3>
            <p class="value">{{ $basic_stats['events'] }}</p>
            <span class="stat-label">Currently scheduled</span>
        </div>
    </div>

    <div class="card stat-card">
        <div class="stat-icon">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M9 11l3 3L22 4"/>
                <path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/>
            </svg>
        </div>
        <div class="stat-content">
            <h3>Today's Activity</h3>
            <p class="value">{{ $basic_stats['attendance'] }}</p>
            <span class="stat-label">Attendance records</span>
        </div>
    </div>
</div>

<!-- Welcome Card -->
<div class="card welcome-card">
    <div class="welcome-content">
        <h3>Welcome to RECAP!</h3>
        <p>Your comprehensive attendance and record management system. Navigate using the sidebar to explore different features.</p>
    </div>
    <div class="welcome-actions">
        <a href="{{ route('events.index') }}" class="button-link">View Events</a>
        <a href="{{ route('attendance.index') }}" class="button-secondary">Attendance</a>
    </div>
</div>

<!-- Quick Links -->
<div class="card">
    <div class="card-header">
        <h3>Quick Links</h3>
    </div>
    <div class="quick-links">
        <a href="{{ route('events.index') }}" class="link-card">
            <div class="link-icon">📅</div>
            <div class="link-content">
                <h4>Events</h4>
                <p>View scheduled events and activities</p>
            </div>
        </a>
        <a href="{{ route('attendance.index') }}" class="link-card">
            <div class="link-icon">📊</div>
            <div class="link-content">
                <h4>Attendance</h4>
                <p>View attendance records and summaries</p>
            </div>
        </a>
        <a href="{{ route('records') }}" class="link-card">
            <div class="link-icon">👥</div>
            <div class="link-content">
                <h4>Records</h4>
                <p>Browse student and staff records</p>
            </div>
        </a>
        <a href="{{ route('reports.index') }}" class="link-card">
            <div class="link-icon">📄</div>
            <div class="link-content">
                <h4>Reports</h4>
                <p>Access generated reports</p>
            </div>
        </a>
    </div>
</div>

<style>
.dashboard-header {
    margin-bottom: 32px;
}

.stat-card {
    display: flex;
    align-items: center;
    gap: 16px;
}

.stat-icon {
    width: 48px;
    height: 48px;
    background: #f1f5f9;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #475569;
}

.stat-content h3 {
    margin: 0 0 4px;
    font-size: 0.875rem;
    color: #64748b;
}

.stat-content .value {
    margin: 0;
    font-size: 2rem;
    font-weight: 700;
    color: #0f172a;
}

.stat-content .stat-label {
    font-size: 0.875rem;
    color: #94a3b8;
}

.welcome-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    margin-bottom: 24px;
}

.welcome-content h3 {
    margin: 0 0 12px;
    font-size: 1.5rem;
    font-weight: 700;
}

.welcome-content p {
    margin: 0 0 20px;
    opacity: 0.9;
    line-height: 1.6;
}

.welcome-actions {
    display: flex;
    gap: 12px;
}

.welcome-actions .button-link {
    background: rgba(255, 255, 255, 0.2);
    border: 1px solid rgba(255, 255, 255, 0.3);
    color: white;
}

.welcome-actions .button-secondary {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: white;
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.card-header h3 {
    margin: 0;
    font-size: 1.125rem;
    font-weight: 600;
}

.quick-links {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 12px;
}

.link-card {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 16px;
    background: #f8fafc;
    border-radius: 12px;
    text-decoration: none;
    color: inherit;
    transition: all 0.2s ease;
}

.link-card:hover {
    background: #f1f5f9;
    transform: translateY(-1px);
}

.link-icon {
    width: 40px;
    height: 40px;
    background: #e2e8f0;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
}

.link-content h4 {
    margin: 0 0 4px;
    font-size: 0.875rem;
    font-weight: 600;
}

.link-content p {
    margin: 0;
    font-size: 0.75rem;
    color: #64748b;
}

@media (max-width: 768px) {
    .quick-links {
        grid-template-columns: 1fr;
    }
    
    .welcome-actions {
        flex-direction: column;
    }
}
</style>
@endsection
