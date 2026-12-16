/*
 * Recordatorio de pago con imagen.
 * WhatsApp no permite adjuntar archivos desde un enlace, así que:
 *  - celular: menú de compartir del teléfono, con la imagen adjunta
 *  - computador: copia la imagen y abre el chat, donde se pega con Ctrl+V
 */
(function () {
    'use strict';
    var modal = document.getElementById('recordatorio');
    if (!modal) return;
    var r = function (n) { return modal.querySelector('[data-r="' + n + '"]'); };
    var mensaje = document.getElementById('recordatorioMensaje');
    var esTactil = window.matchMedia('(pointer: coarse)').matches;
    var comoPegar = esTactil ? 'mantén presionado el cuadro de texto y elige Pegar' : 'usa Ctrl+V';
    var datos, blob, archivo, urlImagen, turno = 0;

    var puedeCompartir = function () { return esTactil && archivo && navigator.canShare && navigator.canShare({ files: [archivo] }); };
    var puedeCopiar = function () { return !!(navigator.clipboard && navigator.clipboard.write && window.ClipboardItem); };
    var enlace = function () { return datos.enlace.split('?')[0] + '?text=' + encodeURIComponent(mensaje.value); };

    function cargarLogo() {
        return new Promise(function (ok) {
            var img = new Image();
            img.onload = function () { ok(img); };
            img.onerror = function () { ok(null); };
            img.src = modal.dataset.logo;
        });
    }

    // Corta con "…" lo que no cabe
    function recortar(c, texto, ancho) {
        if (c.measureText(texto).width <= ancho) return texto;
        while (texto && c.measureText(texto + '…').width > ancho) texto = texto.slice(0, -1);
        return texto + '…';
    }

    async function dibujar(d) {
        var F = '"Nunito", sans-serif', W = 1080, M = 72, FILA = 68;
        var banco = Object.entries(d.transferencia || {});
        await Promise.all([400, 600, 700, 800].map(function (p) { return document.fonts.load(p + ' 32px "Nunito"'); })).catch(function () {});
        var logo = await cargarLogo();
        var yLista = 420, yTotal = yLista + d.filas.length * FILA + 28;
        var yBanco = yTotal + 130 + 56;
        var H = banco.length ? yBanco + 60 + banco.length * 50 + 60 : yTotal + 130 + 72;

        var cv = document.createElement('canvas');
        cv.width = W; cv.height = H;
        var c = cv.getContext('2d');
        var t = function (txt, x, y, peso, px, color, alinear) {
            c.font = peso + ' ' + px + 'px ' + F; c.fillStyle = color; c.textAlign = alinear || 'left'; c.fillText(txt, x, y);
        };
        c.fillStyle = '#FFFFFF'; c.fillRect(0, 0, W, H);
        c.fillStyle = '#F6F4EF'; c.fillRect(0, 0, W, 220);
        c.fillStyle = '#D9675B'; c.fillRect(0, 220, W, 6);
        var x = M;
        if (logo) { var h = 140, w = h * logo.width / logo.height; c.drawImage(logo, M, 40, w, h); x = M + w + 32; }
        t(recortar((c.font = '800 46px ' + F, c), d.profesional, W - x - M), x, 108, 800, 46, '#1F4E6B');
        if (d.titulo) t(d.titulo, x, 156, 600, 30, '#5F7480');

        t('Pago de ' + d.mes, M, 304, 800, 44, '#1F4E6B');
        t(recortar((c.font = '600 34px ' + F, c), d.alumno, W - 2 * M), M, 354, 600, 34, '#5F7480');

        d.filas.forEach(function (f, i) {
            var y = yLista + i * FILA;
            c.fillStyle = '#E8E6DF'; c.fillRect(M, y - 20, W - 2 * M, 2);
            t(f.fecha, M, y + 26, 700, 30, '#26343C');
            t(f.valor, W - M, y + 26, 700, 30, '#26343C', 'right');
            t(recortar((c.font = '400 28px ' + F, c), f.texto, 520), M + 230, y + 26, 400, 28, '#5F7480');
        });

        c.fillStyle = '#1F4E6B'; c.beginPath();
        c.roundRect ? c.roundRect(M, yTotal - 20, W - 2 * M, 120, 24) : c.rect(M, yTotal - 20, W - 2 * M, 120);
        c.fill();
        t('Total a pagar', M + 36, yTotal + 52, 700, 34, '#FFFFFF');
        t(d.total, W - M - 36, yTotal + 58, 800, 54, '#FFFFFF', 'right');

        if (banco.length) {
            t('Datos para transferir', M, yBanco, 800, 34, '#1F4E6B');
            banco.forEach(function (b, i) {
                t(b[0], M, yBanco + 60 + i * 50, 400, 28, '#5F7480');
                t(b[1], M + 280, yBanco + 60 + i * 50, 700, 28, '#26343C');
            });
        }
        return new Promise(function (ok, mal) { cv.toBlob(function (b) { b ? ok(b) : mal(new Error('sin imagen')); }, 'image/png'); });
    }

    function mostrar(listo) {
        r('cargando').hidden = listo; r('listo').hidden = !listo; r('acciones').hidden = !listo;
    }

    async function abrir(a) {
        var mio = ++turno;
        mostrar(false); r('apoderado').textContent = '';
        var ventana = bootstrap.Modal.getOrCreateInstance(modal);
        ventana.show();
        try {
            var resp = await fetch(a.dataset.recordatorio, { headers: { Accept: 'application/json' } });
            if (!resp.ok) throw new Error(resp.status);
            var d = await resp.json(), b = await dibujar(d);
            if (mio !== turno) return; // se abrió otro mientras tanto
            datos = d; blob = b;
            archivo = new File([b], d.archivo, { type: 'image/png' });
            if (urlImagen) URL.revokeObjectURL(urlImagen);
            urlImagen = URL.createObjectURL(b);
        } catch (e) {
            if (mio !== turno) return;
            ventana.hide();
            clinclasAviso('error', 'No se pudo preparar la imagen. Intenta de nuevo.');
            return;
        }
        r('apoderado').textContent = datos.apoderado;
        r('imagen').src = urlImagen;
        r('descargar').href = urlImagen; r('descargar').download = datos.archivo;
        mensaje.value = datos.mensaje;
        r('enviar').querySelector('span').textContent = puedeCompartir() ? 'Compartir imagen' : 'Copiar imagen y abrir chat';
        r('ayuda').textContent = puedeCompartir()
            ? 'Se abrirá el menú de compartir: elige WhatsApp y busca a ' + datos.apoderado + '. El mensaje queda copiado por si no aparece.'
            : 'Se abrirá el chat con el mensaje escrito. Para pegar la imagen, ' + comoPegar + '.';
        mostrar(true);
    }

    async function enviar() {
        if (puedeCompartir()) {
            // Sin esperar: compartir exige hacerse dentro del mismo toque
            try { navigator.clipboard.writeText(mensaje.value).catch(function () {}); } catch (e) {}
            try { await navigator.share({ files: [archivo], text: mensaje.value }); }
            catch (e) { if (e.name !== 'AbortError') clinclasAviso('error', 'No se pudo compartir. Descarga la imagen y adjúntala en WhatsApp.'); }
            return;
        }
        var copiada = false;
        if (puedeCopiar()) {
            try { await navigator.clipboard.write([new ClipboardItem({ 'image/png': blob })]); copiada = true; } catch (e) {}
        }
        if (!copiada) r('descargar').click();
        r('ayuda').textContent = copiada ? 'Imagen copiada. Para pegarla en el chat, ' + comoPegar + '.' : 'No se pudo copiar, así que la imagen se descargó: adjúntala en el chat.';
        if (!window.open(enlace(), '_blank')) clinclasAviso('warning', 'El navegador bloqueó la ventana de WhatsApp. Permite las ventanas emergentes e intenta de nuevo.');
    }

    document.addEventListener('click', function (e) {
        var a = e.target.closest('[data-recordatorio]');
        if (a) { e.preventDefault(); abrir(a); }
    });
    r('enviar').addEventListener('click', enviar);
    r('texto').addEventListener('click', function () { window.open(enlace(), '_blank'); });
})();
