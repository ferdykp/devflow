@props(['name', 'label', 'type' => 'text', 'value' => null, 'placeholder' => '', 'required' => false, 'id' => null, 'wrapperClass' => ''])
@php
    $inputId = $id ?? str_replace(['[', ']'], ['-', ''], $name);
    $fieldKey = trim(str_replace(['[', ']'], ['.', ''], $name), '.');
@endphp
<div @class(['space-y-2', $wrapperClass])>
    <label for="{{ $inputId }}" class="block text-sm font-medium text-ink">
        {{ $label }} @unless($required)<span class="font-normal text-subtle">(opsional)</span>@endunless
    </label>
    <input id="{{ $inputId }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($fieldKey, $value) }}"
        placeholder="{{ $placeholder }}" @required($required)
        @error($fieldKey) aria-invalid="true" aria-describedby="{{ $inputId }}-error" @enderror
        {{ $attributes->class(['df-input w-full min-w-0 rounded-lg border border-hairline bg-surface px-3 py-2.5 text-base leading-6 text-ink shadow-xs outline-none transition-[border-color,box-shadow] duration-150 placeholder:text-zinc-400 focus:ring-3 focus:ring-[color-mix(in_srgb,var(--df-action)_12%,transparent)] disabled:cursor-not-allowed aria-invalid:focus:ring-red-500/10 sm:text-sm motion-reduce:transition-none']) }}>
    @error($fieldKey)<p id="{{ $inputId }}-error" role="alert" class="text-sm text-red-700 dark:text-danger">{{ $message }}</p>@enderror
</div>
