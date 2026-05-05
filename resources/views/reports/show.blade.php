@extends('layouts.app')

@section('title', 'Report Details')

@section('content')
<div style="max-width:1000px;margin:0 auto;">

    <div class="card" style="margin-bottom:24px;">
        <div class="card-header">
            <div>
                <h3 class="card-title">{{ $report->name }}</h3>
                <p class="card-subtitle">Generated {{ \Carbon\Carbon::parse($report->created_at)->format('M d, Y \a\t h:i A') }}</p>
            </div>
            <a href="{{ route('reports.index') }}" class="btn btn-secondary">← Back</a>
        </div>

        {{-- Meta --}}
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:16px;margin-bottom:24px;">
            <div>
                <div style="font-size:0.7rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:4px;">Type</div>
                <span class="badge badge-primary">{{ ucfirst($report->type) }}</span>
            </div>
            @php $data = is_array($report->data) ? $report->data : (json_decode($report->data, true) ?? []); @endphp
            <div>
                <div style="font-size:0.7rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:4px;">Total Rows</div>
                <div style="font-size:1rem;font-weight:600;">{{ count($data) }}</div>
            </div>
            @if($report->filters)
            @php $filters = is_array($report->filters) ? $report->filters : (json_decode($report->filters, true) ?? []); @endphp
            <div style="grid-column:1/-1;">
                <div style="font-size:0.7rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:8px;">Filters Applied</div>
                <div style="display:flex;flex-wrap:wrap;gap:8px;">
                    @foreach($filters as $key => $value)
                        @if($value)
                        <span style="background:var(--background);border:1px solid var(--border);border-radius:6px;padding:4px 10px;font-size:0.8rem;">
                            <strong>{{ str_replace('_', ' ', $key) }}:</strong> {{ $value }}
                        </span>
                        @endif
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <div style="display:flex;gap:12px;padding-top:20px;border-top:1px solid var(--border);">
            <a href="{{ route('reports.export', $report->id) }}" class="btn btn-success">⬇ Export CSV</a>
            @if(in_array('admin', auth()->user()->roles ?? []) || in_array('staff', auth()->user()->roles ?? []))
            <form method="POST" action="{{ route('reports.destroy', $report->id) }}" style="display:inline;"
                  data-confirm="Are you sure you want to delete this report?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
            @endif
        </div>
    </div>

    {{-- Data table --}}
    @if(!empty($data))
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Data Preview</h3>
            <span class="badge badge-primary">
                {{ count($data) > 10 ? 'First 10 of ' . count($data) . ' rows' : count($data) . ' rows' }}
            </span>
        </div>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        @foreach(array_keys((array)$data[0]) as $col)
                            <th>{{ ucfirst(str_replace('_', ' ', $col)) }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach(array_slice($data, 0, 10) as $row)
                    <tr>
                        @foreach((array)$row as $col => $value)
                        <td>
                            @if($col === 'status')
                                @php $colors = ['present'=>'badge-success','late'=>'badge-warning','absent'=>'badge-danger']; @endphp
                                <span class="badge {{ $colors[$value] ?? 'badge-primary' }}">{{ $value }}</span>
                            @elseif($col === 'attendance_mode')
                                {{ $value === 'time_in_out' ? 'Time In/Out' : 'Single' }}
                            @elseif(in_array($col, ['time_in','time_out','created_at','start_date','end_date']) && $value)
                                {{ \Carbon\Carbon::parse($value)->format('M d, Y h:i A') }}
                            @elseif($col === 'time_out' && !$value)
                                <span style="color:var(--text-muted);">—</span>
                            @else
                                {{ is_array($value) ? json_encode($value) : ($value ?? '—') }}
                            @endif
                        </td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if(count($data) > 10)
            <p style="margin-top:12px;font-size:0.875rem;color:var(--text-secondary);">
                Showing first 10 of {{ count($data) }} rows. Export CSV for full data.
            </p>
        @endif
    </div>
    @else
    <div class="card">
        <div class="empty-state">
            <div class="empty-state-icon">📊</div>
            <div class="empty-state-title">No data matched the selected filters.</div>
        </div>
    </div>
    @endif

</div>
@endsection
