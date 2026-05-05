@php
    $colors = ['#3b82f6','#10b981','#f59e0b','#ef4444','#8b5cf6','#06b6d4','#ec4899','#14b8a6'];
    $bg = $colors[$user->id % count($colors)];
@endphp
@if($user->avatar_path)
    <img src="{{ asset($user->avatar_path) }}"
         alt="{{ $user->name }}"
         style="width:{{ $size }}px;height:{{ $size }}px;border-radius:50%;object-fit:cover;flex-shrink:0;">
@else
    <div style="width:{{ $size }}px;height:{{ $size }}px;border-radius:50%;background:{{ $bg }};color:#fff;display:flex;align-items:center;justify-content:center;font-weight:600;font-size:{{ round($size * 0.38) }}px;flex-shrink:0;user-select:none;">
        {{ $user->initials }}
    </div>
@endif
