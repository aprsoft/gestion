
@extends('adminlte::page')

@section('title', 'Documentos - Cliente')

@section('content_header')
<div class="container">
    <div class="row border-bottom border-success py-4">
        <div class="col-xs-12 col-md-7">
            <h1 class="display-3 m-0 mb-2 p-3 text-secondary"><strong>Listado de Documentos por Medidor para Pago :</strong></h1>

             <div id="fila_medidor" class="row text-secondary p-1">
                <div>
                    <i class="fa-solid fa-clock px-3"></i> {{$meter->numero_medidor}}
                </div>
            </div>

            <div id="fila_cliente" class="row text-secondary p-1">
                <div>
                    <i class="fa-solid fa-user  px-3"></i> {{$meter->customer->first()->fullName}}
                </div>
            </div>
            <div id="fila_email" class="row text-secondary p-1">

                <div class="col-xs-12 col-md-7">
                    <div id="email_medidor" class="py-2"><i class="fa-solid fa-envelope px-3"></i> {{isset($meter->email_medidor)?$meter->email_medidor:''}}</div>
                </div>
                <div class="col-xs-12 col-md-5">
                    <div><button type="button" class="btn btn-danger btn-xxsmall" data-toggle="modal" data-target="#email_medidor_modal"><i class="fa-solid fa-pen"></i></button></div>
                </div>
            </div>
        <div class="col-xs-12 col-md-5">
        </div>
    </div>
</div>
@stop

@section('content')
@include('flash::message')
@include('documents.payment.meter.modal.email')

    <div class="container">
        <form action="{{route('payments.store')}}" id="frm_payment" method="POST" class="m-0 p-0">
            {{ method_field('POST') }}
            {{csrf_field()}}
            {{-- <meta name="csrf-token" content="{{ csrf_token() }}"> --}}

            <div id="fila_pagos" class="row py-4">
                <div id="columna_documentos_pago" class="col-xs-12 col-md-8">
                    <table class="table table-hover table-bordered"  id="documentPaymentCustomer">
                        <thead>
                            <tr>
                            <th>ID</th>
                            <th>Medidor</th>
                            <th>F. Emision</th>
                            <th>Estado</th>
                            <th>Detalle</th>
                            <th>Folio</th>
                            <th>Total</th>
                            <th>
                                <div  class="d-inline-block px-4"><input id="check_todos" type="checkbox"></div>
                                <div  class="d-inline-block">Acciones</div>
                            </th>
                            <tbody id="data">
                            </tbody>

                            </tr>
                        </thead>
                    </table>
                </div>
                <div id="columna_montos_pagos" class="col-xs-12 col-md-4">
                    <div id="fila_forma_pago_fecha_pago" class="row">
                        <div id="columna_1" class="col-xs-12 col-md-6">
                            <div id="fila_forma_pago" class="form-group py-4">
                                <label>Forma de Pago</label>
                                <select class="custom-select form-control" name="forma_pago" size="1" id="selector_forma_pago" >
                                    <option value="1" selected>EFECTIVO</option>
                                    <option value="6">TARJETA DEBITO</option>
                                    <option value="2">TRANSFERENCIA BANCARIA</option>
                                    <option value="3">CREDITO</option>
                                    <option value="4">CHEQUE</option>
                                    <option value="5">DEPOSITO</option>
                                </select>
                            </div>
                        </div>
                        <div id="columna_2" class="col-xs-12 col-md-6">
                            <div id="fila_fecha_pago" class="form-group py-4">
                                <label>Fecha de pago</label>
                                <input id="date" class="form-control" style="line-height: inherit;" type="date" name="fecha" value=<?php echo date("Y-m-d");?>>
                            </div>
                        </div>
                    </div>
                    <div id="fila_check_descuento_input_descuento" class="row py-4">
                        <div id="columna_1" class="col-xs-12 col-md-6">
                            <div id="fila_check_descuento">
                                <div class="form-check form-switch">
                                    <input  unchecked id="check_descuento" name="check_cliente_nuevo" class="form-check-input bg-success"  type="checkbox" role="switch" id="flexSwitchCheckDefault">
                                    <label class="form-check-label" for="flexSwitchCheckDefault">Descuento</label>
                                </div>
                            </div>
                        </div>
                        <div id="columna_2" class="col-xs-12 col-md-6">
                             <div id="fila_descuento" class="form-group ">
                                <input id="input_descuento" name="descuento" class="form-control input_numero moneda descuento" style="display:none" type="text"  autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div id="fila_detalle_descuento" class="row">
                        <input id="input_detalle" name="detalle" class="form-control" style="display:none" type="text"  autocomplete="off" placeholder="Detalle del Descuento">
                    </div>
                    <div id="fila_monto_total" class="row ">
                        <div class="form-group">
                            <label>Total </label>
                            <input id="monto" class="form-control moneda" type="text" readonly />
                        </div>
                    </div>
                    <div id="fila_efectivo_vuelto" class="row">
                        <div id="columna_1" class="col-xs-12 col-md-6">
                            <div class="form-group">
                                <label>Efectivo </label>
                                <input id="efectivo" class="form-control moneda" type="text"/>
                            </div>
                        </div>
                        <div id="columna_2" class="col-xs-12 col-md-6">
                            <div class="form-group">
                                <label>Vuelto </label>
                                <input id="vuelto" class="form-control moneda" type="text" readonly/>
                            </div>
                        </div>
                    </div>
                    <div id="fila_transaccion" class="row py-2" style="display:none">
                        <label>Nº Transaccion</label>
                        <input id="numero_comprobante" name="numero_comprobante" class="form-control" type="text"/>
                    </div>
                    <div id="fila_pagar" class="row py-2">
                        <button id="btn_pagar" type="submit" class="btn btn-success"><i class="fa-solid fa-sack-dollar"></i></button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@stop

@section('js')
  <script>
    $(document).ready(function() {



        $('#documentPaymentCustomer').DataTable({
            scrollY:        '500px',
            scrollCollapse: true,
            paging:         false,
            processing: true,
            serverSide: true,
            responsive: true,
            dom: 'Btip',
            ajax: "{{route('documents.payment.meter.index',$meter->id)}}",
            dataType: 'json',
            type: "POST",
            lengthMenu: [[10, 20, 25,-1],[10, 20, 25,"TODOS"]],
            order: [0,"desc" ],
            columns: [
                {data: 'id',visible:false,className:'text-center'},
                {data: 'numero_medidor',responsivePriority: 2, targets: 1,className:'text-center'},
                {data: 'fecha_emision',className:'text-center'},
                {data: 'estado'},
                {data: 'detalle'},
                {data: 'folio'},
                {data: 'total',responsivePriority: 3, targets: 2,render: $.fn.dataTable.render.number( '.','.',0, '$' ),className:'text-center'},
                {data: 'action',responsivePriority: 1, targets: 0, name: 'action', orderable: false, searchable: false,className:'text-center'},
            ],
        });

        function limpiarFormatoMoneda()  {
            $(".moneda").each(function(){
            $(this).val($(this).val().replace(/[$.]/g,''));
            });
        }

        function crearformatoMoneda() {
            $(".moneda").each(function(){

            $(this).val('$'+$(this).val().replace(/\D/g, "")
            .replace(/([0-9])([0-9]{3})$/, '$1.$2')
            .replace(/\B(?=(\d{3})+(?!\d)\.?)/g, "."));
            });
        }

        function limpiarEfectivoVuelto() {
            $('#efectivo').val('');
            $('#vuelto').val('');
        }

        function calcular() {

            limpiarFormatoMoneda();
            let tot = $('#monto');
            let descuento= parseInt( ($('.descuento').val()==='')? 0:$('.descuento').val());
            tot.val(0);
            $('.check_montos').each(function(){

                if($(this).hasClass('check_montos')){
                tot.val(($(this).is(':checked') ? parseFloat($(this).attr('monto')) : 0) + parseFloat(tot.val()) );
                    //+  $('#descuento').is(':checked')? parseFloat(descuento*-1):0
                    console.log(1);
                }
                else{
                    tot.val(parseFloat(tot.val()) + (isNaN(parseFloat($(this).val())) ? 0 : parseFloat($(this).val())));
                }
            });
            tot.val(parseFloat(tot.val())-parseInt(descuento));
            crearformatoMoneda();
        }

        $(document).on('keyup','#efectivo',function(e) {

            limpiarFormatoMoneda();
            let total=$('#monto').val();
            let efectivo=$('#efectivo').val();
            let vuelto=$('#vuelto').val(0);
            vuelto.val(efectivo-total);
             if(e.keyCode == 8) {
            $('#vuelto').val('');
            $('#efectivo').val('');
            }
            crearformatoMoneda();
        });

        $(document).on('click keyup','.check_montos,.descuento',function(){

            if ($(".check_montos").length == $(".check_montos:checked").length){
                $("#check_todos").prop("checked", true);
            } else {
                $("#check_todos").prop("checked", false);
                // $('#check_descuento').prop("checked", false);
            }

            if ($(".check_montos:checked").length==0){
                $('#check_descuento').prop("checked", false);
                $('#input_descuento').prop("disabled", true);
                $('#input_descuento').hide();
                $('#input_descuento').val('');
                $('#efectivo').val('');
                $('#vuelto').val('');
            }
            limpiarEfectivoVuelto()
            calcular();
        });

        $('#check_descuento').on('change',function(e){

            if ($('.check_montos:checked').length === 0){
                e.preventDefault();
                Swal.fire({
                icon:'error',
                title:'Error',
                text:'Debe elegir al menos un documento de pago para aplicar un descuento',
                })
                $('#check_descuento').prop('checked',false)
            }else{
                if (this.checked){
                    $("#input_descuento").show();
                    $('#input_descuento').prop("disabled", false);
                    $('#input_descuento').focus().select();
                    $("#input_detalle").show();
                    $('#input_detalle').prop("disabled", false);

                    calcular();
                }
                else{
                    $('#input_descuento').hide();
                    $('#input_descuento').val('');
                    $("#input_detalle").hide();
                    $('#input_detalle').prop("disabled", true);
                    $('#detalle').val('');
                    $('#monto').val(0);
                    $('#efectivo').val(0);
                    $('#vuelto').val(0);

                    calcular();
                }
            }
        });



         $('#frm_email_update').submit(function(e){
            e.preventDefault();

             $.ajax({
                data: $('#frm_email_update').serialize(),
                url: "{{route('meters.email.update',$meter->id)}}",
                type: "POST",
                dataType: 'json',
                success:function(response) {
                    $('#email_medidor').html('<i class="fa-solid fa-envelope  px-3"></i>'+response.mensaje);
                    $('#btn_cerrar_modal').trigger('click');
                },
                error: function(xhr, status, error,message) {
                    // Código a ejecutar si ocurre un error
                    // alert('Error: ' + xhr.status + ' - ' + error);
                    $('#input_email_medidor').val('');
                    $('#alert').empty();
                    $('#alert').append("<p>El @mail ingresado es incorrecto, intentelo nuevamente.</p>");
                    $('#alert').show();
                    $("#input_email_medidor").focus();
                    // console.log('Error: ' + xhr.status + ' - ' + error+message);
                }
            });

         });

        $('#frm_payment').submit(function(e){
            if ($('.check_montos:checked').length === 0) {
                e.preventDefault();
                Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Debe elegir al menos un documento de pago',
                })
            }
            else{
                var indice_pago = $('#selector_forma_pago').val();
                var metodo_pago = ["EFECTIVO", "TRANSFERENCIA BANCARIA", "CREDITO","CHEQUE","DEPOSITO"];
                e.preventDefault();
                Swal.fire({
                        title: 'Esta seguro que desea Realizar el pago ?',
                        text: "Metodo Pago:"+ metodo_pago[indice_pago - 1],
                        icon: 'warning',
                        showCancelButton: true,
                        cancelButtonText:'Cancelar',
                        confirmButtonColor: '#5cb85c',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Si, Confirmar pago'
                    }).then((result)=>{
                    if (result.value){
                        this.submit()
                    }
                })
            }
        });

        $("#check_todos").click(function(){
            $(".check_montos").prop("checked", this.checked);

                if(!(this.checked)){
                    $('#input_descuento').prop("disabled", true);
                    $('#input_descuento').hide();
                    $('#input_descuento').val('');
                    $('#check_descuento').prop('cheked',false);
                }
                calcular();
        });

        // $("#selector_forma_pago").change(function(){
        //     if ($(this).val()==='6'){
        //         $("#fila_transaccion").show();
        //         $("#fila_vuelto").hide();
        //     }else{
        //         $("#fila_transaccion").hide();
        //         $("#fila_vuelto").show();
        //     }
        // });

         $("#selector_forma_pago").change(function(){

            if ($(this).val()==='1') {

                $("#fila_efectivo").css('visibility','visible');
                $("#fila_vuelto").css('visibility','visible');
                $("#fila_transaccion").hide();
            }else if ($(this).val()==='6') {

                $("#fila_efectivo").css('visibility','hidden');
                $("#fila_vuelto").css('visibility','hidden');
                $("#fila_transaccion").show();
            }
            else {
                $("#fila_efectivo").css('visibility','hidden');
                $("#fila_vuelto").css('visibility','hidden');
                $("#fila_transaccion").hide()
            }
        });

        $('.input_numero').keypress(function(tecla) {
            if(tecla.charCode < 48 || tecla.charCode > 57) return false;
        });




    });
  </script>

@endsection
