@extends('layouts.app')

@section('title', 'Events')

@section('content')
    <div class="grid stats-grid">
        <div class="card">
            <h3>Recorded events</h3>
            <p class="value">{{ $events->count() }}</p>
            <p>Events help you track calendar activity and attendance targets.</p>
        </div>
    </div>

    @if ($events->isEmpty())
        <div class="empty-state">
            <h2>No events created yet</h2>
            <p>Create events via the API or seed them in the system to begin tracking attendance.</p>
        </div>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Start</th>
                    <th>End</th>
                        <th class="dynamic-toggle-col"></th>
                </tr>
            </thead>

            <tbody>
                @foreach ($events as $event)
                    <tr>
                        <td>{{ $event->id }}</td>
                        <td>{{ $event->name }}</td>
                        <td>{{ $event->type }}</td>
                        <td>{{ \Illuminate\Support\Carbon::parse($event->start_date)->format('Y-m-d H:i') }}</td>
                        <td>{{ \Illuminate\Support\Carbon::parse($event->end_date)->format('Y-m-d H:i') }}</td>
                            {{-- Dynamic Fields --}}
                            @foreach($event->dynamicValues->where('dynamicField.active', true) as $dv)
                                <td class="dynamic-field dynamic-field-{{ $dv->dynamicField->name }}" data-field="{{ $dv->dynamicField->name }}">
                                    {{ $dv->value }}
                                </td>
                            @endforeach
                            <td></td> {{-- Spacer for toggle column --}}
                    </tr>
                @endforeach
            </tbody>

        </table>
    @endif
<script>
@if(isset($tableSlug) && isset($categories))
    document.addEventListener('DOMContentLoaded', function() {
        initDynamicColumns('{{ $tableSlug }}', {{ json_encode($categories) }});
    });
@endif
</script>
@endsection

