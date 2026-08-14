(function () {
    document.addEventListener('DOMContentLoaded', function () {
        initForm(document.querySelector('#contact_form'), 'contato');
        initForm(document.querySelector('.modern-quote-form'), 'cotacao');
    });

    function gerarEventId() {
        if (window.crypto && crypto.randomUUID) return crypto.randomUUID();
        return 'ev-' + Date.now() + '-' + Math.random().toString(16).slice(2);
    }

    function initForm(form, tipo) {
        if (!form) return;

        var storageKey = 'sabreu_form_enviado_' + tipo;
        var submitBtn = form.querySelector('button[type="submit"], button:not([type])');
        var submitBtnHtml = submitBtn ? submitBtn.innerHTML : '';

        var feedback = document.createElement('div');
        feedback.className = 'form-envio-feedback';
        feedback.style.display = 'none';
        feedback.style.marginTop = '15px';
        form.appendChild(feedback);

        if (localStorage.getItem(storageKey) === '1') {
            lockForm('Você já enviou este formulário. Em breve entraremos em contato.');
        }

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            if (localStorage.getItem(storageKey) === '1') {
                showFeedback('Você já enviou este formulário. Se precisar falar com a gente agora, use o WhatsApp.', false);
                return;
            }

            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = 'Enviando...';
            }

            var formData = new FormData(form);
            formData.append('tipo', tipo);

            // ID único do evento — o MESMO valor viaja pelo navegador (Pixel) e
            // pelo servidor (CAPI), permitindo a deduplicação no Meta.
            var eventId = gerarEventId();
            formData.append('event_id', eventId);
            formData.append('event_source_url', window.location.href);

            fetch('includes/enviar-contato.php', {
                method: 'POST',
                body: formData
            })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    if (data.status) {
                        localStorage.setItem(storageKey, '1');

                        // Avisa o GTM que um lead foi enviado (dispara GA4 + Meta Pixel).
                        var valorLead = (tipo === 'cotacao') ? 50 : 10; // peso p/ otimização
                        window.dataLayer = window.dataLayer || [];
                        window.dataLayer.push({
                            event: 'lead_enviado',
                            form_type: tipo,       // 'contato' ou 'cotacao'
                            value: valorLead,
                            currency: 'BRL',
                            event_id: eventId      // mesmo id enviado ao servidor
                        });

                        form.reset();
                        lockForm(data.message || 'Mensagem enviada com sucesso!');
                    } else {
                        showFeedback(data.message || 'Erro ao enviar a mensagem. Tente novamente.', false);
                        restoreButton();
                    }
                })
                .catch(function () {
                    showFeedback('Erro ao conectar com o servidor. Tente novamente.', false);
                    restoreButton();
                });
        });

        function restoreButton() {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = submitBtnHtml;
            }
        }

        function showFeedback(msg, ok) {
            feedback.textContent = msg;
            feedback.style.color = ok ? '#1a7f37' : '#c0392b';
            feedback.style.display = 'block';
        }

        function lockForm(msg) {
            showFeedback(msg, true);
            Array.prototype.forEach.call(form.querySelectorAll('input, textarea, select, button'), function (el) {
                el.disabled = true;
            });
        }
    }
})();
