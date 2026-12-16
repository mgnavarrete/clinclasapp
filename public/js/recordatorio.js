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

    // Documento de cobro, con la misma información que el PDF
    async function dibujar(d) {
        var F = '"Nunito", sans-serif', W = 1080, M = 64, D = W - M, FILA = 64;
        var AZUL = '#1A4A68', TEXTO = '#26343C', GRIS = '#62747F', LINEA = '#D9DEE2', FONDO = '#F4F6F7';
        var banco = Object.entries(d.transferencia);
        await Promise.all([400, 600, 700, 800].map(function (p) { return document.fonts.load(p + ' 32px "Nunito"'); })).catch(function () {});
        var logo = await cargarLogo();
        if (!logo) throw new Error('sin logo');

        var yTabla = 420, yFin = yTabla + 56 + d.filas.length * FILA;
        var yTotal = yFin + 28 + d.subtotales.length * 46;
        var yBanco = yTotal + 100 + 48, altoBanco = 84 + Math.ceil(banco.length / 2) * 84;
        var H = yBanco + altoBanco + M;

        var cv = document.createElement('canvas');
        cv.width = W; cv.height = H;
        var c = cv.getContext('2d');
        function t(txt, x, y, peso, px, color, o) {
            o = o || {};
            c.font = peso + ' ' + px + 'px ' + F; c.fillStyle = color; c.textAlign = o.der ? 'right' : 'left';
            c.fillText(o.ancho ? recortar(c, txt, o.ancho) : txt, x, y);
        }
        function caja(x, y, w, h, color) { c.fillStyle = color; c.fillRect(x, y, w, h); }

        caja(0, 0, W, H, '#FFFFFF');

        // Encabezado
        var anchoLogo = 480;
        c.imageSmoothingQuality = 'high';
        c.drawImage(logo, M, 52, anchoLogo, anchoLogo * logo.height / logo.width);
        t('DETALLE DE PAGO', D, 122, 700, 26, GRIS, { der: true });
        t(d.mes, D, 170, 800, 40, AZUL, { der: true });
        caja(M, 244, W - 2 * M, 3, AZUL);

        // Datos del cobro
        [['ALUMNO', d.alumno, M, 370], ['APODERADO', d.apoderado, M + 396, 330], ['FECHA DE EMISIÓN', d.emision, M + 752, 200]].forEach(function (x) {
            t(x[0], x[2], 302, 700, 20, GRIS);
            t(x[1], x[2], 342, 700, 28, TEXTO, { ancho: x[3] });
        });

        // Desglose
        var X = [M + 24, M + 270, M + 530];
        caja(M, yTabla - 28, W - 2 * M, 56, AZUL);
        ['FECHA', 'DETALLE', 'ESTADO'].forEach(function (n, i) { t(n, X[i], yTabla + 8, 700, 21, '#FFFFFF'); });
        t('VALOR', D - 24, yTabla + 8, 700, 21, '#FFFFFF', { der: true });
        d.filas.forEach(function (f, i) {
            var y = yTabla + 28 + i * FILA;
            if (i % 2) caja(M, y, W - 2 * M, FILA, FONDO);
            t(f.fecha, X[0], y + 41, 600, 26, TEXTO);
            t(f.detalle, X[1], y + 41, 400, 26, TEXTO);
            t(f.estado, X[2], y + 41, 400, 26, GRIS);
            t(f.valor, D - 24, y + 41, 700, 26, TEXTO, { der: true });
        });
        caja(M, yFin - 28, W - 2 * M, 2, LINEA);

        // Totales
        var XT = M + 400;
        d.subtotales.forEach(function (s, i) {
            t(s[0], XT, yFin + 20 + i * 46, 400, 26, GRIS);
            t(s[1], D - 24, yFin + 20 + i * 46, 700, 26, TEXTO, { der: true });
        });
        t('TOTAL A PAGAR', XT, yTotal + 48, 800, 26, AZUL);
        t(d.total, D - 24, yTotal + 54, 800, 46, AZUL, { der: true });
        caja(XT, yTotal + 80, D - XT, 3, AZUL);

        // Transferencia
        caja(M, yBanco, W - 2 * M, altoBanco, FONDO);
        caja(M, yBanco, 6, altoBanco, AZUL);
        t('DATOS DE TRANSFERENCIA', M + 36, yBanco + 50, 800, 24, AZUL);
        banco.forEach(function (b, i) {
            var x = i % 2 ? M + 500 : M + 36, y = yBanco + 100 + Math.floor(i / 2) * 84;
            t(b[0], x, y, 400, 22, GRIS);
            t(b[1], x, y + 34, 700, 28, TEXTO, { ancho: 430 });
        });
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
