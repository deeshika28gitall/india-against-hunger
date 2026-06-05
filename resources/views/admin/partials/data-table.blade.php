@php
    use Illuminate\Support\Carbon;
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    $columns = $columns ?? [];
    $showActions = $showActions ?? true;
    $routePrefix = $routePrefix ?? null;
    $emptyMessage = $emptyMessage ?? 'No records found.';
@endphp

<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr>
                @foreach ($columns as $column)
                    <th class="{{ $column['header_class'] ?? '' }}">{{ $column['label'] }}</th>
                @endforeach
                @if ($showActions && $routePrefix)
                    <th class="text-end">Actions</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse ($records as $record)
                <tr>
                    @foreach ($columns as $column)
                        @php
                            $type = $column['type'] ?? 'text';
                            $path = $column['path'] ?? null;
                            $value = $path ? data_get($record, $path) : null;
                            $limit = $column['limit'] ?? 64;
                            $resolveMediaUrl = function (?string $path) use ($record): ?string {
                                if (! $path) {
                                    return null;
                                }

                                $storedPath = ltrim($path, '/');

                                if ($record && is_callable([$record::class, 'resolveMediaUrl'])) {
                                    return $record::resolveMediaUrl($storedPath);
                                }

                                if ($record instanceof \App\Models\Gallery) {
                                    return \App\Models\Gallery::resolveMediaUrl($storedPath);
                                }

                                if (Storage::disk('public')->exists($storedPath)) {
                                    return Storage::disk('public')->url($storedPath);
                                }

                                if (Str::startsWith($storedPath, 'images/')) {
                                    return asset($storedPath);
                                }

                                return null;
                            };
                        @endphp

                        <td class="{{ $column['class'] ?? '' }}">
                            @if ($type === 'image')
                                @php
                                    $src = $resolveMediaUrl(filled($value) ? (string) $value : null);
                                    $alt = $column['alt'] ?? ($record->name ?? $record->full_name ?? $record->title ?? 'Image');
                                @endphp

                                @if ($src)
                                    <img
                                        src="{{ $src }}"
                                        alt="{{ $alt }}"
                                        class="rounded-3 border"
                                        style="width: 44px; height: 44px; object-fit: cover;"
                                    >
                                @elseif (filled($value))
                                    <div class="d-inline-flex flex-column align-items-start gap-1">
                                        <div class="rounded-3 border bg-light d-inline-flex align-items-center justify-content-center text-muted" style="width: 44px; height: 44px;">
                                            <span style="font-size: 0.6rem; line-height: 1;">No image</span>
                                        </div>
                                        <span class="badge bg-warning text-dark">File missing</span>
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            @elseif ($type === 'badge')
                                @php
                                    $map = $column['map'] ?? [];
                                    $item = $map[(string) $value] ?? ['class' => 'bg-secondary', 'label' => $value ?: '—'];
                                @endphp
                                <span class="badge rounded-pill {{ $item['class'] }}">{{ $item['label'] }}</span>
                            @elseif ($type === 'boolean')
                                <span class="badge rounded-pill {{ $value ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $value ? 'Yes' : 'No' }}
                                </span>
                            @elseif ($type === 'datetime')
                                {{ filled($value) ? Carbon::parse($value)->format($column['format'] ?? 'M d, Y h:i A') : '—' }}
                            @elseif ($type === 'date')
                                {{ filled($value) ? Carbon::parse($value)->format($column['format'] ?? 'M d, Y') : '—' }}
                            @elseif ($type === 'money')
                                {{ filled($value) ? number_format((float) $value, 2) : '—' }}
                            @elseif ($type === 'number')
                                {{ filled($value) ? $value : '—' }}
                            @elseif ($type === 'count')
                                {{ filled($value) ? (int) $value : 0 }}
                            @elseif ($type === 'array')
                                @php
                                    $items = is_array($value) ? $value : (is_string($value) ? (json_decode($value, true) ?: []) : []);
                                @endphp
                                {{ filled($items) ? Str::limit(implode(', ', $items), $limit) : '—' }}
                            @else
                                {{ filled($value) ? Str::limit((string) $value, $limit) : '—' }}
                            @endif
                        </td>
                    @endforeach

                    @if ($showActions && $routePrefix)
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                @if (\Illuminate\Support\Facades\Route::has($routePrefix.'.edit'))
                                    <a href="{{ route($routePrefix.'.edit', $record) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                @endif
                                @if (\Illuminate\Support\Facades\Route::has($routePrefix.'.destroy'))
                                    @php
                                        $deleteFormId = 'delete-form-'.\Illuminate\Support\Str::slug($routePrefix.'-'.$record->getKey());
                                    @endphp
                                    <form id="{{ $deleteFormId }}" action="{{ route($routePrefix.'.destroy', $record) }}" method="post" class="d-inline">
                                        @csrf
                                        @method('delete')
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-danger"
                                            data-delete-trigger
                                            data-delete-form-id="{{ $deleteFormId }}"
                                        >
                                            Delete
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($columns) + (($showActions && $routePrefix) ? 1 : 0) }}" class="text-center text-muted py-4">
                        {{ $emptyMessage }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
