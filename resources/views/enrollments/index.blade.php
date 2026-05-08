@extends('layouts.app')
@section('title', 'Enrollments')
@push('page-hint')
<x-page-hint icon="🎓" dismiss-key="enrollments-index">
    Enrollments link student records to subjects. When creating an event, you can load enrolled students as expected attendees.
    Filter by subject or status to find specific enrollments.
    @if(in_array('admin', auth()->user()->roles ?? []) || in_array('staff', auth()->user()->roles ?? []))
        Use <strong>+ Enroll Student</strong> to assign a student to a subject.
    @endif
</x-page-hint>
@endpush
@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
    <div>
        <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">Enrollments</h1>
        <p style="font-size:0.8rem;color:var(--text-secondary);margin-top:2px;">Student subject assignments</p>
    </div>
    @if(in_array('admin', auth()->user()->roles ?? []) || in_array('staff', auth()->user()->roles ?? []))
    <a href="{{ route('enrollments.create') }}" class="btn btn-primary btn-sm">+ Enroll Student</a>
    @endif
</div>

<div class="card" style="padding:0;overflow:hidden;">
    <div style="display:flex;align-items:center;gap:10px;padding:14px 16px;border-bottom:1px solid var(--border);flex-wrap:wrap;">
        <form method="GET" action="{{ route('enrollments.index') }}" style="display:flex;gap:8px;flex:1;min-width:200px;flex-wrap:wrap;">
            <select name="subject_id" style="padding:7px 12px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;flex:1;min-width:160px;">
                <option value="">All Subjects</option>
                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>{{ $subject->code }} — {{ $subject->name }}</option>
                @endforeach
            </select>
            <select name="status" style="padding:7px 12px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;">
                <option value="">All Statuses</option>
                <option value="enrolled"  {{ request('status') === 'enrolled'  ? 'selected' : '' }}>Enrolled</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="dropped"   {{ request('status') === 'dropped'   ? 'selected' : '' }}>Dropped</option>
            </select>
            <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
            @if(request('subject_id') || request('status'))
                <a href="{{ route('enrollments.index') }}" class="btn btn-ghost btn-sm">✕ Clear</a>
            @endif
        </form>
        <div style="margin-left:auto;">
            @include('layouts.per-page', ['perPage' => $perPage])
        </div>
    </div>

    @if($enrollments->isEmpty())
        <div class="empty-state" style="padding:48px 24px;">
            <div class="empty-state-icon">🎓</div>
            <div class="empty-state-title">No enrollments yet</div>
            <div class="empty-state-description">Enroll students in subjects to track their attendance per class.</div>
        </div>
    @else
        <div style="overflow-x:auto;">
            <table class="table" style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr><th>Student</th><th>Subject</th><th>Department</th><th>Instructor</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach($enrollments as $enrollment)
                    <tr>
                        <td style="font-weight:600;font-size:0.82rem;">{{ $enrollment->studentRecord->name ?? '—' }}</td>
                        <td style="font-size:0.8rem;">
                            <span class="badge badge-primary" style="font-size:0.65rem;">{{ $enrollment->subject->code ?? '' }}</span>
                            {{ $enrollment->subject->name ?? '—' }}
                        </td>
                        <td style="font-size:0.78rem;color:var(--text-secondary);">{{ $enrollment->subject->department->name ?? '—' }}</td>
                        <td style="font-size:0.8rem;">
                            @if($enrollment->teacher)
                                {{ $enrollment->teacher->name }}
                            @elseif(in_array('admin', auth()->user()->roles ?? []))
                                @php $subjectTeachers = $enrollment->subject->instructors ?? collect(); @endphp
                                @if($subjectTeachers->isNotEmpty())
                                <form method="POST" action="{{ route('enrollments.update', $enrollment) }}" style="display:flex;gap:6px;align-items:center;">
                                    @csrf @method('PUT')
                                    <select name="teacher_id" style="padding:4px 8px;border:1px solid var(--border);border-radius:6px;font-size:0.75rem;background:var(--surface);width:130px;">
                                        <option value="">Unassigned</option>
                                        @foreach($subjectTeachers as $t)
                                            <option value="{{ $t->id }}">{{ $t->name }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-secondary" style="padding:4px 8px;font-size:0.72rem;">Set</button>
                                </form>
                                @else
                                    <span style="color:var(--text-muted);font-size:0.78rem;">—</span>
                                @endif
                            @else
                                <span style="color:var(--text-muted);font-size:0.78rem;">—</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $enrollment->status === 'enrolled' ? 'badge-success' : ($enrollment->status === 'completed' ? 'badge-primary' : 'badge-danger') }}" style="font-size:0.65rem;">
                                {{ ucfirst($enrollment->status) }}
                            </span>
                        </td>
                        <td style="white-space:nowrap;">
                            @if(in_array('admin', auth()->user()->roles ?? []))
                            <div style="display:flex;gap:6px;justify-content:flex-end;align-items:center;">
                                <form method="POST" action="{{ route('enrollments.update', $enrollment) }}" style="display:flex;gap:4px;align-items:center;">
                                    @csrf @method('PUT')
                                    <select name="status" style="padding:4px 8px;border:1px solid var(--border);border-radius:6px;font-size:0.72rem;background:var(--surface);width:100px;">
                                        <option value="enrolled"  {{ $enrollment->status === 'enrolled'  ? 'selected' : '' }}>Enrolled</option>
                                        <option value="completed" {{ $enrollment->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="dropped"   {{ $enrollment->status === 'dropped'   ? 'selected' : '' }}>Dropped</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-secondary" style="padding:4px 8px;font-size:0.72rem;">Save</button>
                                </form>
                                <form method="POST" action="{{ route('enrollments.destroy', $enrollment) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" style="padding:4px 8px;font-size:0.72rem;"
                                        data-delete="Remove this enrollment?">Remove</button>
                                </form>
                            </div>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="display:flex;justify-content:flex-end;padding:12px 16px;border-top:1px solid var(--border);">
            {{ $enrollments->withQueryString()->links() }}
        </div>
    @endif
</div>

<style>
.table th { padding:9px 12px;font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-secondary);background:var(--background);border-bottom:1px solid var(--border); }
.table td { padding:9px 12px;border-bottom:1px solid var(--border);vertical-align:middle; }
.table tr:last-child td { border-bottom:none; }
.table tr:hover td { background:var(--background); }
</style>
@endsection
