@foreach($form->fields ?? [] as $field)
    @if(empty($field['name'])) @continue @endif
    @php
        $name = $field['name'];
        $val = $data[$name] ?? null;
        $showIf = $field['show_if'] ?? null;
        if ($showIf) {
            $parentVal = $data[$showIf['field']] ?? null;
            if ($parentVal != ($showIf['value'] ?? null)) {
                continue;
            }
        }
    @endphp
    <div class="mb-3">
        <div class="text-muted small">{{ $field['label'] ?? $name }}</div>
        <div>
            @if(($field['type'] ?? '') === 'checkbox')
                {{ $val ? __('Yes') : __('No') }}
            @else
                {{ is_scalar($val) || $val === null ? ($val ?? '—') : json_encode($val) }}
            @endif
        </div>
    </div>
@endforeach
