@props([
    'name',
    'label',
    'type' => 'text',
    'placeholder' => '',
    'hint' => null,
    'autocomplete' => 'off',
    'inputmode' => null,
    'autofocus' => false,
    'invalid' => false,
    'showError' => true,
])
@php
    $isPassword = $type === 'password';
    $hasError   = $errors->has($name) || $invalid;
    $describedBy = trim(($hint ? $name.'-hint ' : '').($showError && $errors->has($name) ? $name.'-error' : ''));
@endphp

<div class="field">
    <label for="{{ $name }}" class="field__label">{{ $label }}</label>

    <div class="field__control">
        <input
            id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
            @unless($isPassword) value="{{ old($name) }}" @endunless
            placeholder="{{ $placeholder }}"
            autocomplete="{{ $autocomplete }}"
            @if($inputmode) inputmode="{{ $inputmode }}" @endif
            @if($autofocus) autofocus @endif
            @if($hasError) aria-invalid="true" @endif
            @if($describedBy) aria-describedby="{{ $describedBy }}" @endif
            class="field__input {{ $hasError ? 'is-invalid' : '' }} {{ $isPassword ? 'has-toggle' : '' }}"
            required>

        @if ($isPassword)
            <button type="button" class="field__toggle" data-toggle-password="{{ $name }}"
                    aria-label="Tampilkan kata sandi" aria-pressed="false">
                {{-- ikon mata dicoret (sandi tersembunyi) --}}
                <svg class="icon-hidden" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                    <path d="M1 1l22 22"/>
                </svg>
                {{-- ikon mata (sandi terlihat) --}}
                <svg class="icon-visible" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
            </button>
        @endif
    </div>

    @if ($hint)
        <p id="{{ $name }}-hint" class="field__hint">{{ $hint }}</p>
    @endif

    @if ($showError && $errors->has($name))
        <p id="{{ $name }}-error" class="field__error" role="alert">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/><path d="M12 8v5M12 16.5v.5"/>
            </svg>
            <span>{{ $errors->first($name) }}</span>
        </p>
    @endif
</div>