@php
    $siteKey = config('services.recaptcha.site_key');
    $actif = config('services.recaptcha.enabled') && $siteKey;
@endphp

@if($actif)
    <div class="mb-3">
        <div class="g-recaptcha" data-sitekey="{{ $siteKey }}"></div>
        @error('g-recaptcha-response')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    @once
        @push('scripts')
            <script src="https://www.google.com/recaptcha/api.js?hl=fr" async defer></script>
        @endpush
    @endonce
@endif
