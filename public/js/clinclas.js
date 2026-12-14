/* Clinclas — comportamiento común (avisos y formularios). Sin dependencias de build. */
(function () {
    'use strict';

    function aviso(tipo, texto) {
        if (!texto) return;
        if (!window.Swal) { window.alert(texto); return; }
        var esError = tipo === 'error';
        Swal.fire({
            toast: true,
            position: window.innerWidth < 992 ? 'top' : 'top-end',
            icon: tipo,
            title: texto,
            showConfirmButton: false,
            showCloseButton: true,
            timer: esError ? 7000 : 3500,
            timerProgressBar: true,
        });
    }
    window.clinclasAviso = aviso;

    document.addEventListener('DOMContentLoaded', function () {
        // Mensajes que deja el servidor después de guardar (ver layouts/components/flash)
        var flash = window.__clinclasFlash || {};
        ['error', 'warning', 'success'].some(function (tipo) {
            if (flash[tipo]) { aviso(tipo, flash[tipo]); return true; }
            return false;
        });

        // Evita guardar dos veces por doble clic: desactiva el botón al enviar
        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (!(form instanceof HTMLFormElement) || (form.method || '').toLowerCase() !== 'post') return;
            if (e.defaultPrevented) return;
            form.querySelectorAll('button[type="submit"], button:not([type]), input[type="submit"]').forEach(function (btn) {
                if (btn.dataset.ccOriginal) return;
                btn.dataset.ccOriginal = btn.innerHTML;
                btn.disabled = true;
                if (btn.tagName === 'BUTTON') {
                    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Guardando…';
                }
            });
        });

        // Si el navegador vuelve desde el historial, reactiva los botones
        window.addEventListener('pageshow', function () {
            document.querySelectorAll('[data-cc-original]').forEach(function (btn) {
                btn.disabled = false;
                btn.innerHTML = btn.dataset.ccOriginal;
                delete btn.dataset.ccOriginal;
            });
        });
    });
})();
