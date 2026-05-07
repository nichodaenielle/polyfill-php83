@props(['icon' => 'ℹ️', 'dismissKey' => null])
@php $key = $dismissKey ? 'hint_dismissed_' . $dismissKey : null; @endphp
<div
    @if($key) data-hint-key="{{ $key }}" @endif
    style="display:flex;align-items:flex-start;gap:10px;background:rgba(59,130,246,0.06);border:1px solid rgba(59,130,246,0.18);border-radius:10px;padding:11px 14px;margin-bottom:18px;font-size:0.8rem;color:var(--text-secondary);line-height:1.5;"
    class="page-hint-bar">
    <span style="font-size:1rem;flex-shrink:0;margin-top:1px;">{{ $icon }}</span>
    <div style="flex:1;">{{ $slot }}</div>
    @if($key)
    <button onclick="dismissHint(this)" style="background:none;border:none;cursor:pointer;color:var(--text-muted);font-size:1rem;line-height:1;padding:0;flex-shrink:0;" title="Dismiss">×</button>
    @endif
</div>
@if($key)
<script>
(function(){
    var k = '{{ $key }}';
    if (localStorage.getItem(k)) {
        document.currentScript.previousElementSibling.style.display = 'none';
    }
})();
function dismissHint(btn) {
    var bar = btn.closest('.page-hint-bar');
    var k = bar.dataset.hintKey;
    if (k) localStorage.setItem(k, '1');
    bar.style.display = 'none';
}
</script>
@endif
