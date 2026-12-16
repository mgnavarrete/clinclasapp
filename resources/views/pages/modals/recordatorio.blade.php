{{-- Recordatorio de pago con imagen. Lo abre cualquier enlace con data-recordatorio (ver public/js/recordatorio.js) --}}
<div class="modal fade" id="recordatorio" tabindex="-1" aria-labelledby="recordatorioTitulo" aria-hidden="true" data-logo="{{ asset('build/assets/images/brand-logos/desktop-logo.png') }}">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title" id="recordatorioTitulo">Enviar recordatorio</h5>
                    <div class="text-muted fs-13">Para <span data-r="apoderado"></span></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="text-center py-5" data-r="cargando"><span class="spinner-border" role="status"><span class="visually-hidden">Preparando…</span></span></div>
                <div data-r="listo" hidden>
                    <img data-r="imagen" alt="Imagen del recordatorio de pago" class="cc-recordatorio-img">
                    <label class="form-label mt-3" for="recordatorioMensaje">Mensaje</label>
                    <textarea class="form-control" id="recordatorioMensaje" rows="5"></textarea>
                    <div class="fs-13 text-muted mt-2" data-r="ayuda" role="status"></div>
                </div>
            </div>
            <div class="modal-footer justify-content-between" data-r="acciones" hidden>
                <div class="d-flex gap-2">
                    <a class="btn btn-light" data-r="descargar" title="Descargar imagen" aria-label="Descargar imagen"><i class="ri-download-line"></i></a>
                    <button type="button" class="btn btn-light" data-r="texto">Solo texto</button>
                </div>
                <button type="button" class="btn btn-success" data-r="enviar"><i class="ri-whatsapp-line me-1"></i><span></span></button>
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('js/recordatorio.js') }}?v={{ filemtime(public_path('js/recordatorio.js')) }}" defer></script>
