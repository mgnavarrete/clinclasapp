{{-- Un solo modal para editar cualquier sesión o reunión del calendario; se rellena al hacer clic en el evento --}}
<div class="modal fade" id="editEventoCal" tabindex="-1" aria-labelledby="editEventoCalTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" id="editEventoCalForm">
                @csrf
                <div class="modal-header">
                    <div>
                        <h6 class="modal-title" id="editEventoCalTitulo"></h6>
                        <div class="text-muted fs-12" id="editEventoCalCuando"></div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label">Estado</label>
                    <div class="d-flex flex-wrap gap-2 mb-3" id="editEventoCalEstados" role="radiogroup"></div>
                    <label for="editEventoCalNotas" class="form-label">Notas <span class="text-muted">(opcional)</span></label>
                    <textarea class="form-control" id="editEventoCalNotas" name="notas" rows="3" placeholder="Observaciones de la sesión…"></textarea>
                </div>
                <div class="modal-footer justify-content-between">
                    <a href="#" class="btn btn-light" id="editEventoCalFicha"><i class="ri-user-line me-1"></i>Ver ficha</a>
                    <button type="submit" class="btn btn-primary"><i class="ri-save-line me-1"></i>Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
