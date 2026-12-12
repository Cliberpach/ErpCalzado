<div class="modal inmodal" id="modal_formato_pdf" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                    <span class="sr-only">Cerrar</span>
                </button>
                <i class="fa fa-file-pdf-o modal-icon"></i>
                <h4 class="modal-title">IMPRIMIR PEDIDO</h4>
                <p class="font-bold">PEDIDO # <span id="formato_pdf_pedido_id"></span></p>
            </div>
            <div class="modal-body text-center">
                <p>¿En qué formato desea imprimir?</p>
                <div class="row">
                    <div class="col-6">
                        <button type="button" class="btn btn-primary btn-block btn-formato-pdf" data-formato="ticket">
                            <i class="fas fa-receipt"></i> Ticket
                        </button>
                    </div>
                    <div class="col-6">
                        <button type="button" class="btn btn-success btn-block btn-formato-pdf" data-formato="a4">
                            <i class="fa fa-file-pdf-o"></i> A4
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
