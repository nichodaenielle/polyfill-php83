@extends('layouts.app')
@section('title', 'Enrollments')
@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
    <div>
        <h1 style="font-size:1.75rem;font-weight:700;">Enrollments</h1>
        <p style="color:var(--text-secondary);margin-top:4px;">Student subject assignments</p>
    </div>
    @if(in_array('admin', auth()->user()->roles ?? []) || in_array('staff', auth()->user()->roles ?? []))
    <a href="{{ route('enrollments.create') }}" class="btn btn-primary">+ Enroll Student</a>
    @endif
</div>

<div class="card" style="margin-bottom:20px;">
    <form method="GET" action="{{ route('enrollments.index') }}" style="display:flex;gap:12px;flex-wrap:wrap;">
        <select name="subject_id" class="form-input" style="flex:1;min-width:200px;">
            <option value="">All Subjects</option>
            @foreach($subjects as $subject)
                <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>{{ $subject->code }} — {{ $subject->name }}</option>
            @endforeach
        </select>
        <select name="status" class="form-input" style="width:150px;">
            <option value="">All Statuses</option>
            <option value="enrolled"  {{ request('status') === 'enrolled'  ? 'selected' : '' }}>Enrolled</option>
            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
            <option value="dropped"   {{ request('status') === 'dropped'   ? 'selected' : '' }}>Dropped</option>
        </select>
        <button type="submit" class="btn btn-secondary">Filter</button>
        @if(request('subject_id') || request('status'))
            <a href="{{ route('enrollments.index') }}" class="btn btn-ghost">Clear</a>
        @endif
    </form>
</div>

<div class="card">
    @if($enrollments->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">🎓</div>
            <div class="empty-state-title">No enrollments yet</div>
            <div class="empty-state-description">Enroll students in subjects to track their attendance per class.</div>
        </div>
    @else
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Student</th><th>Subject</th><th>Department</th><th>Teacher</th><th>Status</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($enrollments as $enrollment)
                        <tr>
                            <td style="font-weight:500;">{{ $enrollment->studentRecord->name ?? '—' }}</td>
                            <td>
                                <span class="badge badge-primary">{{ $enrollment->subject->code ?? '' }}</span>
                                {{ $enrollment->subject->name ?? '—' }}
                            </td>
                            <td style="color:var(--text-secondary);">{{ $enrollment->subject->department->name ?? '—' }}</td>
                            <td>
                                @if($enrollment->teacher)
                                    <span style="font-size:0.875rem;">{{ $enrollment->teacher->name }}</span>
                                @elseif(in_array('admin', auth()->user()->roles ?? []))
                                    @php $subjectTeachers = $enrollment->subject->teachers ?? collect(); @endphp
                                    @if($subjectTeachers->isNotEmpty())
                                    <form method="POST" action="{{ route('enrollments.update', $enrollment) }}" style="display:flex;gap:6px;align-items:center;">
                                        @csrf @method('PUT')
                                        <select name="teacher_id" class="form-input" style="padding:5px 8px;font-size:0.8rem;width:140px;">
                                            <option value="">Unassigned</option>
                                            @foreach($subjectTeachers as $t)
                                                <option value="{{ $t->id }}">{{ $t->name }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-secondary">Set</button>
                                    </form>
                                    @else
                                        <span style="color:var(--text-muted);font-size:0.8rem;">—</span>
                                    @endif
                                @else
                                    <span style="color:var(--text-muted);font-size:0.8rem;">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $enrollment->status === 'enrolled' ? 'badge-success' : ($enrollment->status === 'completed' ? 'badge-primary' : 'badge-danger') }}">
                                    {{ ucfirst($enrollment->status) }}
                                </span>
                            </td>
                            <td>
                                <div style="display:flex;gap:8px;">
                                    @if(in_array('admin', auth()->user()->roles ?? []))
                                    <form method="POST" action="{{ route('enrollments.update', $enrollment) }}" style="display:flex;gap:6px;align-items:center;">
                                        @csrf @method('PUT')
                                        <select name="status" class="form-input" style="padding:6px 10px;font-size:0.8rem;width:120px;">
                                            <option value="enrolled"  {{ $enrollment->status === 'enrolled'  ? 'selected' : '' }}>Enrolled</option>
                                            <option value="completed" {{ $enrollment->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                            <option value="dropped"   {{ $enrollment->status === 'dropped'   ? 'selected' : '' }}>Dropped</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-secondary">Save</button>
                                    </form>
                                    <form method="POST" action="{{ route('enrollments.destroy', $enrollment) }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            data-delete="Remove this enrollment?">Remove</button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:16px;flex-wrap:wrap;gap:12px;">
            @include('layouts.per-page', ['perPage' => $perPage])
            {{ $enrollments->withQueryString()->links() }}
        </div>
    @endif
</div>
<style>
.form-input { padding:10px 14px; border:1px solid var(--border); border-radius:8px; font-size:0.875rem; font-family:inherit; background:var(--surface); }
.form-input:focus { outline:none; border-color:var(--accent); box-shadow:0 0 0 3px rgba(59,130,246,0.1); }
</style>
@endsection
