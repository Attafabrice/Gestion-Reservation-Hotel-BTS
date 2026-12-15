@php
    $liens = collect([
        ['url' => config('social.facebook'), 'icon' => 'bi-facebook', 'label' => 'Facebook', 'class' => 'fab-facebook'],
        ['url' => config('social.linkedin'), 'icon' => 'bi-linkedin', 'label' => 'LinkedIn', 'class' => 'fab-linkedin'],
    ])->filter(fn ($l) => filled($l['url']) && $l['url'] !== '#');
@endphp

<style>
    .floating-actions {
        position: fixed;
        right: 16px;
        bottom: calc(16px + env(safe-area-inset-bottom, 0px));
        z-index: 1030;
        display: flex;
        flex-direction: column;
        gap: 10px;
        align-items: center;
    }
    .floating-actions .fab {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 0;
        color: #fff;
        font-size: 1.2rem;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(0, 0, 0, .25);
        transition: transform .15s, background-color .2s;
        cursor: pointer;
    }
    .floating-actions .fab:hover,
    .floating-actions .fab:focus-visible { 
        transform: translateY(-2px); color: #fff; 
    }
    .fab-facebook {
         background: #1877f2; 
    }
    .fab-linkedin { 
        background: #0a66c2; 
    }
    .fab-top { 
        background: var(--header-bg, #436e62); display: none !important; 
    }
    .fab-top.visible { 
        display: flex !important; 
    }
    @media (prefers-reduced-motion: reduce) { 
        .floating-actions .fab { transition: none; } 
    }
    @media print { 
        .floating-actions { display: none; } 
    }
</style>

<div class="floating-actions">
    {{-- Remonter : en premier, le bloc est ancré en bas donc les réseaux ne bougent pas quand il apparaît --}}
    <button type="button" id="fab-top" class="fab fab-top" aria-label="Remonter en haut de la page" title="Remonter">
        <i class="bi bi-arrow-up"></i>
    </button>

    @foreach($liens as $l)
        <a href="{{ $l['url'] }}" class="fab {{ $l['class'] }}" target="_blank" rel="noopener noreferrer"
           aria-label="{{ $l['label'] }}" title="{{ $l['label'] }}">
            <i class="bi {{ $l['icon'] }}"></i>
        </a>
    @endforeach
</div>

<script>
    (function () {
        var btn = document.getElementById('fab-top');
        if (!btn) return;
        var maj = function () { btn.classList.toggle('visible', window.scrollY > 300); };
        window.addEventListener('scroll', maj, { passive: true });
        maj();
        btn.addEventListener('click', function () {
            var reduit = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            window.scrollTo({ top: 0, behavior: reduit ? 'auto' : 'smooth' });
        });
    })();
</script>
