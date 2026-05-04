@extends('layouts.app')

@section('title', 'Reports')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Reports</h3>
            @if(in_array('admin', auth()->user()->roles ?? []) || in_array('staff', auth()->user()->roles ?? []))
                <a href="{{ route('reports.create') }}" class="btn btn-primary">Generate Report</a>
            @endif
        </div>

        @if ($reports->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">📊</div>
                <div class="empty-state-title">No reports yet</div>
                <div class="empty-state-description">When reports are generated, they will appear here for review and export.</div>
            </div>
        @else
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Rows</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reports as $report)
                        @php $rowCount = is_array($report->data) ? count($report->data) : count(json_decode($report->data ?? '[]', true)); @endphp
                            <tr>
                                <td>{{ $report->id }}</td>
                                <td>{{ $report->name }}</td>
                                <td><span class="badge badge-primary">{{ ucfirst($report->type) }}</span></td>
                                <td>{{ $rowCount }}</td>
                                <td>{{ \Illuminate\Support\Carbon::parse($report->created_at)->format('M d, Y H:i') }}</td>
                                <td>
                                    <div class="flex gap-2">
                                        <a href="{{ route('reports.show', $report->id) }}" class="btn btn-sm btn-secondary">View</a>
                                        <a href="{{ route('reports.export', $report->id) }}" class="btn btn-sm btn-success">Export CSV</a>
                                        <form method="POST" action="{{ route('reports.destroy', $report->id) }}" style="display:inline;"
                                              data-confirm="Delete '{{ addslashes($report->name) }}'? This cannot be undone.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:16px;flex-wrap:wrap;gap:12px;">
                @include('layouts.per-page', ['perPage' => $perPage])
                {{ $reports->links() }}
            </div>
        @endif
    </div>
@endsection
