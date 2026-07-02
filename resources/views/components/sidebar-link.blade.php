@props(['href', 'icon', 'text', 'active' => false])
<a href="{{ $href }}" class="sidebar-link {{ $active ? 'active' : '' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}" />
    </svg>
    {{ $text }}
</a>