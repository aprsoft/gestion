
  <!-- Modal -->
  <form id="frm_email_update" method="POST" role='form'>
    {{method_field('PUT')}}
    {{csrf_field()}}
    <div class="modal fade" id="email_medidor_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">



        <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Actualizar<i class="fa-solid fa-envelope  px-3"></i></h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <div class="modal-body">
                <div id="alert" style="display:none" class="alert alert-success">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                    <ul>
                    </ul>
                </div>
                <form id="frm_actualizar_correo">
                    <div class="form-row align-items-center">
                        <input  id="input_email_medidor" name="email_medidor" type="input" autocomplete="off" class="form-control" value="{{$customer->meter->first()->email_medidor}}">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
            <button id="btn_cerrar_modal" type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            <button type="submit" class="btn btn-danger">Actualizar</button>
            </div>
        </div>
        </div>
    </div>
  </form>
