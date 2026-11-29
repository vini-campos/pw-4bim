<!-- Modal de Delete -->
<div class="modal fade" id="delete-modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    role="dialog" aria-labelledby="modalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modalLabel">Excluir Item</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                Deseja realmente excluir este cliente?
            </div>
            <div class="modal-footer">
                <a id="confirm" class="btn btn-danger" href="#">
                    <i class="fa-solid fa-trash"></i> Sim, excluir
                </a>
                <a id="cancel" class="btn btn-light" data-bs-dismiss="modal" role="button" href="#">
                    <i class="fa-solid fa-circle-xmark"></i> Não
                </a>
            </div>
        </div>
    </div>
</div>