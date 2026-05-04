@extends('layouts.app')

@section('title', 'Event Details')

@section('content')
<div style="max-width:700px;margin:0 auto;">
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="card-title">{{ $event->name }}</h3>
                <p class="card-subtitle">{{ ucfirst($event->type) }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('events.index') }}" class="btn btn-secondary">← Back</a>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px;">
            <div>
                <div style="font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:4px;">Status</div>
                <span class="badge {{ $event->status === 'active' ? 'badge-success' : ($event->status === 'upcoming' ? 'badge-primary' : 'badge-warning') }}">
                    {{ ucfirst($event->status) }}
                </span>
            </div>
            <div>
                <div style="font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:4px;">Type</div>
                <div style="font-size:1rem;font-weight:500;">{{ ucfirst($event->type) }}</div>
            </div>
            <div>
                <div style="font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:4px;">Start</div>
                <div style="font-size:1rem;font-weight:500;">{{ \Illuminate\Support\Carbon::parse($event->start_date)->format('M d, Y H:i') }}</div>
            </div>
            <div>
                <div style="font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:4px;">End</div>
                <div style="font-size:1rem;font-weight:500;">{{ \Illuminate\Support\Carbon::parse($event->end_date)->format('M d, Y H:i') }}</div>
            </div>
            @if($event->description)
            <div style="grid-column:span 2;">
                <div style="font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:4px;">Description</div>
                <div style="font-size:0.875rem;line-height:1.6;">{{ $event->description }}</div>
            </div>
            @endif
            <div>
                <div style="font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:4px;">Created</div>
                <div style="font-size:0.875rem;">{{ \Illuminate\Support\Carbon::parse($event->created_at)->format('M d, Y H:i') }}</div>
            </div>
        </div>

        @if(in_array('admin', auth()->user()->roles ?? []))
        <div style="display:flex;gap:12px;padding-top:20px;border-top:1px solid var(--border);">
            <a href="{{ route('events.edit', $event->id) }}" class="btn btn-warning">Edit Event</a>
            <form method="POST" action="{{ route('events.destroy', $event->id) }}" style="display:inline;"
                  data-confirm="Are you sure you want to delete this event?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection
