{{-- Saludo de fiestas en la cabecera (15 dic - 6 ene), para todos los usuarios.
     Portado de ComandaPro (commit 6dbb441, layouts/body/promo_carta_qr.blade.php): trineo con renos,
     nieve y mensajes rotativos de Navidad y Año Nuevo. Fuera de esas fechas no pinta nada. --}}
@php
    $sfMd = now()->format('md');
    $sfFestivo = $sfMd >= '1215' || $sfMd <= '0106';
    $sfNewYear = now()->month === 12 ? now()->year + 1 : now()->year;
@endphp
@if ($sfFestivo)
<style>
    /* flex-basis 0: ocupa solo el hueco libre y encoge; así la cabecera (flex-wrap) no se parte en dos líneas */
    .sf-wrap { flex:1 1 0; display:flex; align-items:center; min-width:0; max-width:560px; height:40px; margin:0 1rem; align-self:center; }
    .sf-banner { position:relative; flex:1 1 auto; min-width:0; height:40px; border-radius:999px; overflow:hidden;
        display:flex; align-items:center; gap:.6rem; padding:0 .9rem 0 .35rem; color:#fff; user-select:none;
        background:linear-gradient(100deg,#7f1d1d 0%,#b91c1c 40%,#15803d 100%); background-size:200% 100%;
        animation:sfBg 9s ease-in-out infinite alternate; box-shadow:0 4px 14px rgba(185,28,28,.30); }
    .sf-icon { position:relative; z-index:2; flex:0 0 auto; width:32px; height:32px; border-radius:50%; background:#fff; display:flex; align-items:center; justify-content:center;
        font-size:20px; line-height:1; box-shadow:0 0 0 3px rgba(255,255,255,.18); animation:sfPulse 2.2s ease-in-out infinite; }
    .sf-tag { position:relative; z-index:2; flex:0 0 auto; font-size:.62rem; font-weight:800; letter-spacing:.06em; background:#fbbf24; color:#7f1d1d;
        padding:.15rem .45rem; border-radius:999px; line-height:1.4; }
    .sf-msgs { position:relative; z-index:2; flex:1 1 auto; min-width:0; height:100%; }
    .sf-msg { position:absolute; top:0; right:0; bottom:0; left:0; display:flex; align-items:center; font-size:.86rem; font-weight:700; white-space:nowrap;
        overflow:hidden; text-overflow:ellipsis; opacity:0; transform:translateY(100%); transition:opacity .5s ease, transform .5s ease; }
    .sf-msg.is-active { opacity:1; transform:translateY(0); }
    .sf-msg.is-leaving { opacity:0; transform:translateY(-100%); }
    .sf-msg .sf-hl { color:#fde68a; margin-left:.25rem; }
    .sf-short { display:none; }
    /* El JS elige según el espacio real: largo → corto → corto con letra menor */
    .sf-banner.sf-compact .sf-long { display:none; }
    .sf-banner.sf-compact .sf-short { display:inline; }
    .sf-banner.sf-tiny .sf-msg { font-size:.74rem; }
    .sf-banner.sf-tiny .sf-tag { display:none; }
    /* Sin sitio para texto legible: queda solo la burbuja con Papá Noel y la nieve */
    .sf-wrap.sf-mini { flex:0 0 auto; width:auto; }
    .sf-wrap.sf-mini .sf-banner { flex:0 0 auto; width:64px; padding:0 .35rem; }
    .sf-wrap.sf-mini .sf-msgs, .sf-wrap.sf-mini .sf-tag, .sf-wrap.sf-mini .sf-sleigh { display:none; }
    .sf-snow { position:absolute; top:0; right:0; bottom:0; left:0; pointer-events:none; z-index:1; }
    .sf-snow i { position:absolute; top:-12px; color:#fff; font-style:normal; font-size:9px; opacity:.85; animation:sfSnow linear infinite; }
    .sf-sleigh { position:absolute; top:50%; left:-90px; z-index:3; pointer-events:none; display:flex; align-items:center;
        font-size:22px; line-height:1; animation:sfRun 11s linear infinite; filter:drop-shadow(0 1px 1px rgba(0,0,0,.35)); }
    .sf-sleigh .sf-deer { display:inline-block; transform:scaleX(-1); animation:sfHop .35s ease-in-out infinite alternate; }
    .sf-sleigh .sf-sled { display:inline-block; transform:scaleX(-1); margin-right:-2px; }
    .sf-sleigh .sf-deer + .sf-deer { margin-left:-4px; animation-delay:.17s; }
    @keyframes sfSnow { from { transform:translateY(0) rotate(0); } to { transform:translateY(56px) rotate(180deg); } }
    @keyframes sfRun { 0% { left:-90px; transform:translateY(-50%); } 65% { left:calc(100% + 20px); transform:translateY(-50%); } 100% { left:calc(100% + 20px); transform:translateY(-50%); } }
    @keyframes sfHop { from { transform:scaleX(-1) translateY(1px); } to { transform:scaleX(-1) translateY(-3px); } }
    @keyframes sfBg { from { background-position:0% 50%; } to { background-position:100% 50%; } }
    @keyframes sfPulse { 0%,100% { transform:scale(1); } 50% { transform:scale(1.07); } }
    /* Celulares: no cabe junto a los enlaces de la cabecera */
    @media (max-width: 767.98px) { .sf-wrap { display:none; } }
    @media (prefers-reduced-motion: reduce) {
        .sf-banner, .sf-icon { animation:none; }
        .sf-snow, .sf-sleigh { display:none; }
        .sf-msg { transition:none; }
    }
</style>

<div class="sf-wrap">
    <div class="sf-banner" role="note" aria-label="Saludo de fiestas">
        <span class="sf-snow" aria-hidden="true">
            @foreach ([[6, 0, 4.5], [18, 1.2, 5.5], [31, 2.4, 4.8], [44, .6, 6], [57, 1.8, 5], [70, 3, 5.8], [83, .3, 4.6], [94, 2, 5.4]] as [$x, $d, $t])
                <i style="left:{{ $x }}%;animation-duration:{{ $t }}s;animation-delay:{{ $d }}s;">❄</i>
            @endforeach
        </span>
        <span class="sf-sleigh" aria-hidden="true"><span class="sf-sled">🛷</span><span class="sf-deer">🦌</span><span class="sf-deer">🦌</span></span>
        <span class="sf-icon" aria-hidden="true">🎅</span>
        <span class="sf-tag">🎄 FIESTAS</span>
        <div class="sf-msgs" id="sf-msgs">
            <div class="sf-msg">
                <span class="sf-long">🎄 ¡Feliz <span class="sf-hl">Navidad</span>!</span>
                <span class="sf-short">🎄 ¡Feliz <span class="sf-hl">Navidad</span>!</span>
            </div>
            <div class="sf-msg">
                <span class="sf-long">✨ Próspero <span class="sf-hl">Año Nuevo {{ $sfNewYear }}</span></span>
                <span class="sf-short">✨ Feliz <span class="sf-hl">{{ $sfNewYear }}</span></span>
            </div>
            <div class="sf-msg">
                <span class="sf-long">Les desea <span class="sf-hl">SISCOMFAC SOFTWARE</span></span>
                <span class="sf-short">Les desea <span class="sf-hl">SISCOMFAC</span></span>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        var box = document.getElementById('sf-msgs');
        if (!box || box.getAttribute('data-started')) return;
        box.setAttribute('data-started', '1');
        var msgs = box.querySelectorAll('.sf-msg');
        if (!msgs.length) return;
        msgs[0].classList.add('is-active');
        var banner = box.parentNode;
        var wrap = banner.parentNode;
        var i = 0, paused = false;

        // Ajuste al espacio disponible: si el texto largo no cabe usa el corto; si tampoco, letra menor
        function overflows(sel) {
            var els = box.querySelectorAll(sel);
            for (var k = 0; k < els.length; k++) {
                if (els[k].getBoundingClientRect().width > box.clientWidth + 1) return true;
            }
            return false;
        }
        function fit() {
            // El modo mini fija el ancho; se mide el hueco real con él quitado
            wrap.classList.remove('sf-mini');
            banner.classList.remove('sf-compact', 'sf-tiny');
            if (wrap.getBoundingClientRect().width < 190) { wrap.classList.add('sf-mini'); return; }
            if (overflows('.sf-long')) banner.classList.add('sf-compact');
            if (banner.classList.contains('sf-compact') && overflows('.sf-short')) banner.classList.add('sf-tiny');
        }
        fit();
        // Se observa la cabecera entera: en modo mini la píldora tiene ancho fijo y no avisaría al crecer
        if (window.ResizeObserver) new ResizeObserver(fit).observe(wrap.parentNode);
        window.addEventListener('resize', fit);
        banner.addEventListener('mouseenter', function () { paused = true; });
        banner.addEventListener('mouseleave', function () { paused = false; });
        setInterval(function () {
            if (paused || document.hidden) return;
            var cur = msgs[i];
            i = (i + 1) % msgs.length;
            var next = msgs[i];
            cur.classList.remove('is-active');
            cur.classList.add('is-leaving');
            next.classList.remove('is-leaving');
            next.classList.add('is-active');
            setTimeout(function () { cur.classList.remove('is-leaving'); }, 550);
        }, 3800);
    })();
</script>
@endif
