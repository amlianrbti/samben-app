@props(['label'])

<button type="submit" class="btn btn--primary">
    <span class="btn__spinner" aria-hidden="true"></span>
    <span class="btn__text" data-label="{{ $label }}">{{ $label }}</span>
</button>