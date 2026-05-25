{{-- GMC Auth — Transiciones slide (entrada / salida entre vistas) --}}
<script>
(function () {
    'use strict';

    var DURATION = 400;
    var EASING = 'cubic-bezier(0.4, 0, 0.2, 1)';

    function root() {
        return document.getElementById('gmc-page-root');
    }

    function runSlideIn() {
        var el = root();
        if (!el) return;
        el.classList.remove('gmc-slide-out');
        el.classList.add('gmc-slide-in');
    }

    function navigateWithSlideOut(href) {
        var el = root();
        if (!el) {
            window.location.href = href;
            return;
        }
        el.classList.remove('gmc-slide-in');
        el.classList.add('gmc-slide-out');
        window.setTimeout(function () {
            window.location.href = href;
        }, DURATION);
    }

    document.addEventListener('DOMContentLoaded', function () {
        runSlideIn();

        document.querySelectorAll('[data-gmc-nav]').forEach(function (link) {
            link.addEventListener('click', function (e) {
                var href = link.getAttribute('href');
                if (!href || href === '#' || link.target === '_blank') return;
                e.preventDefault();
                navigateWithSlideOut(href);
            });
        });
    });

    window.gmcAuthTransitions = {
        navigate: navigateWithSlideOut,
        duration: DURATION,
        easing: EASING
    };
})();
</script>
