@props(['name', 'label', 'value' => null, 'id' => null, 'rows' => 4, 'required' => false, 'wrapperClass' => ''])
@php
    $inputId = $id ?? str_replace(['[', ']'], ['-', ''], $name);
    $fieldKey = trim(str_replace(['[', ']'], ['.', ''], $name), '.');
@endphp
<div @class(['min-w-0 space-y-2', $wrapperClass])>
    <label for="{{ $inputId }}" class="block text-sm font-medium text-ink">{{ $label }}</label>
    <textarea id="{{ $inputId }}" name="{{ $name }}" rows="{{ $rows }}" @required($required)
        @error($fieldKey) aria-invalid="true" aria-describedby="{{ $inputId }}-error" @enderror
        {{ $attributes->class(['df-input w-full min-w-0 rounded-lg border border-hairline bg-surface px-3 py-2.5 text-base leading-6 text-ink shadow-xs outline-none focus:ring-3 focus:ring-[color-mix(in_srgb,var(--df-action)_12%,transparent)] sm:text-sm']) }}>{{ old($fieldKey, $value) }}</textarea>
    @error($fieldKey)<p id="{{ $inputId }}-error" role="alert" class="text-sm text-red-700 dark:text-danger">{{ $message }}</p>@enderror
</div>
