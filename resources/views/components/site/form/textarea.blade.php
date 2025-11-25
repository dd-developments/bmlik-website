@props([
    'label' => null,
    'name',
    'rows' => 4,
])

<div class="space-y-1">
    @if($label)
        <label for="{{ $name }}" class="text-sm font-medium text-neutral-800">
            {{ $label }}
        </label>
    @endif

    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        {{ $attributes->merge([
            'class' =>
                'w-full rounded-xl border-neutral-200 focus:border-brand-500 focus:ring-brand-500 ' .
                'shadow-sm px-3 py-2 text-sm text-neutral-900'
        ]) }}
    >{{ old($name) }}</textarea>

    @error($name)
    <p class="text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
