{{-- Usage: @include('layouts.per-page', ['perPage' => $perPage]) --}}
<form method="GET" style="display:inline-flex;align-items:center;gap:8px;font-size:0.875rem;">
    @foreach(request()->except('per_page', 'page') as $key => $val)
        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
    @endforeach
    <label style="color:var(--text-secondary);white-space:nowrap;">Rows per page</label>
    <select name="per_page" onchange="this.form.submit()"
            style="padding:6px 10px;border:1px solid var(--border);border-radius:6px;font-size:0.875rem;background:var(--surface);">
        @foreach([10, 20, 50, 100] as $n)
            <option value="{{ $n }}" {{ $perPage == $n ? 'selected' : '' }}>{{ $n }}</option>
        @endforeach
    </select>
</form>
