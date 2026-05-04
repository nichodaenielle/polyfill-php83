@extends('layouts.app')

@section('title', 'Reports')

@section('content')
    <div class="grid stats-grid">
        <div class="card">
            <h3>Report drafts</h3>
            <p class="value">{{ $reportCount }}</p>
            <p>Reports aggregate attendance, event activity, and audit history.</p>
        </div>
    </div>

    <div class="card" style="margin-top: 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3>Recent Reports</h3>
            <a href="{{ route('reports.create') }}" class="button-link">Generate Report</a>
        </div>
        
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="text-align: left; border-bottom: 2px solid #eee;">
                    <th style="padding: 12px;">Report Name</th>
                    <th style="padding: 12px;">Type</th>
                    <th style="padding: 12px;">Date Range</th>
                    <th style="padding: 12px;">Created</th>
                    <th style="padding: 12px; text-align: right;">Exports</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentReports ?? [] as $report)
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 12px;"><strong>{{ $report->name }}</strong></td>
                        <td style="padding: 12px;">{{ ucfirst($report->type) }}</td>
                        <td style="padding: 12px;">{{ $report->start_date }} - {{ $report->end_date }}</td>
                        <td style="padding: 12px;">{{ $report->created_at }}</td>
                        <td style="padding: 12px; text-align: right;">
                            <a href="{{ route('reports.export', [$report->id, 'format' => 'pdf']) }}" style="color: #d9534f; text-decoration: none; font-weight: bold; margin-right: 10px;">PDF</a>
                            <a href="{{ route('reports.export', [$report->id, 'format' => 'excel']) }}" style="color: #5cb85c; text-decoration: none; font-weight: bold;">Excel</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding: 20px; text-align: center; color: #888;">No reports have been generated yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
