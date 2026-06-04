@props(['title', 'subtitle' => null, 'align' => 'start'])

<div class="mb-4 text-{{ $align }}">
    @if ($subtitle)
        <div class="eyebrow mb-3">{{ $subtitle }}</div>
    @endif
    <h2 class="section-title display-6 mb-0">{{ $title }}</h2>
</div>
