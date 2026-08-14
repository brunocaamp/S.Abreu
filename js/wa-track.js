(function () {
    // Rastreia cliques em botões de WhatsApp (wa.me) por dois caminhos, com o
    // MESMO event_id, para o Meta deduplicar:
    //   1) Servidor  -> Conversions API (evento Contact) via includes/wa-track.php
    //   2) Navegador -> Meta Pixel (evento Contact) via GTM, ouvindo o dataLayer

    function gerarEventId() {
        if (window.crypto && crypto.randomUUID) return crypto.randomUUID();
        return 'ev-' + Date.now() + '-' + Math.random().toString(16).slice(2);
    }

    document.addEventListener('click', function (e) {
        var link = e.target.closest(
            'a[href*="wa.me"], a[href*="api.whatsapp.com"], a[href*="whatsapp://"]'
        );
        if (!link) return;

        var eventId   = gerarEventId();
        var sourceUrl = window.location.href;
        var linkUrl   = link.href;

        // 1) Servidor (CAPI Contact) — sendBeacon é confiável mesmo se a página navegar.
        try {
            var data = new FormData();
            data.append('event_id', eventId);
            data.append('event_source_url', sourceUrl);
            data.append('link_url', linkUrl);

            if (navigator.sendBeacon) {
                navigator.sendBeacon('includes/wa-track.php', data);
            } else {
                fetch('includes/wa-track.php', { method: 'POST', body: data, keepalive: true });
            }
        } catch (err) { /* nunca atrapalha a abertura do WhatsApp */ }

        // 2) Navegador (Pixel Contact via GTM) — mesmo event_id para deduplicar.
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({
            event: 'whatsapp_click',
            event_id: eventId,
            link_url: linkUrl
        });
    }, true);
})();
