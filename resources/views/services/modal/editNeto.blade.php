
  <!-- Modal -->
    <form id="frm_update_valor">
        {{method_field('PUT')}}
        {{csrf_field()}}
        <div class="modal fade" id="modalUpdateValor" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div id="container" class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Actualizar<i class="fa-solid fa-envelope  px-3"></i></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div id="body" class="modal-body">
                        <div id="alert" style="display:none" class="alert alert-success">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                            <ul>
                            </ul>
                        </div>
                        <div id="fila_form" class="form-row align-items-center">
                            <label id="label_service"></label>
                            <input id="input_id" hidden name="id" type="input" autocomplete="off" class="form-control">
                            <input id="input_valor" name="valor" type="input" autocomplete="off" class="form-control moneda">
                        </div>
                    </div>
                    <div id="footer" class="modal-footer">
                        <button  type="button" class="btn btn-secondary cerrar_modal_edit" data-dismiss="modal">Cerrar</button>
                        <button  type="submit" class="btn btn-danger">Actualizar</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

