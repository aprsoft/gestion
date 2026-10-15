@extends('adminlte::page')

@section('title', 'Aprsoft - Servicios')

@section('content_header')
<div class="container py-2  border-bottom border-success">
    @include('flash::message')
    <div class="row py-2">
        <h1 class="display-3 m-0 mb-2  text-secondary"><strong><i class="fa-solid fa-plus px-2"></i> Documento</strong></h1>
    </div>
    <div class="row py-2">
        <div class="col-xs-12 col-md-6">
            <div id="fila_cliente" class="row text-secondary p-1">
                <div>
                    <i class="fa-solid fa-user  px-3"></i> {{$customer->fullName}}
                </div>
            </div>
            <div id="fila_email" class="row text-secondary p-1">
                <div class="col-xs-12 col-md-6">
                    <div class="py-2"><i class="fa-solid fa-envelope  px-3"></i> {{isset($customer->first()->meter->email_medidor)?4:$customer->meter->first()->email_medidor}}</div>
                </div>
                <div class="col-xs-12 col-md-6">
                    <div><button type="button" class="btn btn-danger btn-xxsmall" data-toggle="modal" data-target="#exampleModal"> <i class="fa-solid fa-pen"></i> </button></div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('content')

@include('documents.payment.customer.modal.email')
@include('layouts._validation-errors')

<form id="frm_registrar" action="{{route('documents.services.store')}}" method="POST">
    {{ method_field('POST') }}
    {{csrf_field()}}
    <div class="container py-4">

        <div id="fila_informacion_pago" class="row">
            <div id="columna_servicios" class="col-xs-12 col-md-8">
                {{-- <div class=" row pre-scrollable"> --}}
                {{-- <div class="table-responsive py-4"> --}}
                    <table class="table table-hover table-bordered py-4" id="services">
                        <thead>
                            <tr>
                                <th>Servicio</th>
                                <th>Neto</th>
                                <th>acciones</th>
                            </tr>
                        </thead>
                        {{-- <tbody>
                            @foreach ($services as $service)
                                <tr>
                                    <td>{{$service->name}}</td>
                                    <td>${{number_format( $service->valor,0,',','.')}}</td>
                                    <td><input type="checkbox" name="service_id[]"  tu-attr-precio="{{$service->valor}}" class="mis-checkboxes" value={{$service->id}}></td>
                                </tr>
                            @endforeach
                        </tbody> --}}
                    </table>
                {{-- </div> --}}

                <div class="table-responsive pre-scrollable py-4">
                    <table class="table table-hover table-bordered header_fijo" id="selected_services">
                        <thead style="position: sticky;top: 0">
                            <tr>
                                <th style="width:74%" >Servicio</th>
                                <th style="width:14%">Neto</th>
                                <th>Acciones</th>
                            </tr>
                        </div>
                    </table>
                </div>
            </div>
            <div id="columna_informacion_pago" class="col-xs-12 col-md-4">
                    <div id="fila_tipo_documento" class="p-1 row">
                        <div class="col-xs-12 col-md-12">
                            <select class="custom-select form-control " name="meter_id"  id="selector_meter">
                                @foreach ($customer->meter as $meter)
                                    <option value="{{$meter->id}}">{{$meter->tipo_medidor}} :&nbsp; &nbsp;{{$meter->numero_medidor}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div id="fila_tipo_documento" class="p-1 row">
                        <div class="col-xs-12 col-md-12">
                            <select class="custom-select form-control" name="typedocument_id"  id="dynamic_select">
                                <option value="12" >BOLETA EXENTA ELECTRONICA</option>
                                {{-- <option value="3" >BOLETA ELECTRONICA</option>
                                <option value="4" >FACTURA ELECTRONICA</option> --}}
                            </select>
                        </div>
                    </div>
                    <div id="fila_forma_pago" class="p-1 row">
                        <div class="col-xs-12 col-md-6">
                            <select class="custom-select form-control" name="waytopay_id" size="1" id="dynamic_select_2" >
                                <option value="1" selected>EFECTIVO</option>
                                <option value="6">T.DEBITO</option>
                                <option value="7">T.CREDITO</option>
                                <option value="2">TRANSFERENCIA BANCARIA</option>
                                <option value="4">CHEQUE</option>
                                <option value="5">DEPOSITO</option>
                            </select>
                        </div>
                        <div class="col-xs-12 col-md-6">
                            <input id="fecha_encargo" class="form-control" style="line-height: inherit;" type="date" name="fecha" value=<?php echo date("Y-m-d");?>>
                        </div>
                    </div>
                    <div id="fila_check_descuento" class="p-2 row">
                        <div class="col">
                            <div class="form-check form-check-inline">
                            <!--  <input  class="form-check-input" type="checkbox" id="descuento_check" value="option1" unchecked> -->
                                <input  class="form-check-input formato-moneda" type="checkbox" id="descuento_check" unchecked>
                                <label class="form-check-label" for="inlineCheckbox1">Descuento</label>
                            </div>
                        </div>
                    </div>
                    <div id="fila_input_descuento" class="p-2 row pt-4"  style="display:none">
                        <div class="col-xs-12 col-md-6">
                            <input id="descuento" name="descuento" class="form-control input_numeric moneda descuento" type="text"  autocomplete="off">
                        </div>
                        {{-- <div class="col">  --}}
                            {{-- <input placeholder="Detalle ...." id="detalle" name="detalle" class="form-control" type="text"> --}}
                        {{-- </div> --}}
                    </div>
                    <div id="fila_input_total" class="p-2 form-group">
                        <label>Total </label>
                        <input id="monto" class="form-control  moneda" type="text" readonly />
                    </div>
            </div>
        </div>
        <div id="fila_boton_dte" class="modal-footer">
            {{-- <a href="{{route('editContract',$objMeter->contracts[0]->id)}}" class="btn btn-primary">Actualizar Datos</a> --}}
            <button id="btn_emitir_dte" type="submit" class="btn btn-success">Emitir DTE</button>
        </div>
    </div>
</form>
@stop

@section ('css')

<style>
/* .header_fijo {
  width: 750px;
  table-layout: fixed;
  border-collapse: collapse;
} */
.header_fijo thead {
  background-color: #333;
  color: #FDFDFD;
}
/* .header_fijo thead tr {
  display: block;
  position: relative;
}
.header_fijo tbody {
  display: block;
  overflow: auto;
  width: 100%;
  height: 300px;
} */
</style>
@stop



@section ('js')
    <script type="text/javascript">

        $(document).ready(function() {
            var i=0

            $('#services').on( 'click','tr',function() {

                i++;
                var filaDataTable = table.row(this).data();

                filaGrilla='<tr><td>1</td><td>$200.000</td><td><button type="button" class="btn btn-danger btn-xsmall"><i class="fa-solid fa-trash"></i></button></td></tr>'

                $('#selected_services').append(filaGrilla);

                console.log(i);
            });

        var table=$('#services').DataTable({
            scrollY:'200px',
            scrollCollapse:true,
            paging:false,
            processing:true,
            serverSide:true,
            responsive:true,
            ajax: "{{route('services.create.document.index')}}",
            dataType: 'json',
            type: "POST",
            dom:"ft",
            lengthMenu: [[10, 20, 25,-1],[10, 20, 25,"TODOS"]],
            order: [0,"asc" ],
            columns: [
                // {data:'id'},
                {data:'nombre',width:'75%'},
                {data:'valor',render: $.fn.dataTable.render.number( '.','.',0, '$' ),className:'text-start'},
                {data:'action', name: 'action', orderable: false, searchable: false,className:'text-center'},
            ],
        });

            $(document).on('click keyup','.mis-checkboxes,.mis-adicionales',function() {
                calcular();
            });

            $('#descuento_check').on('change',function(e){
                if ($('.mis-checkboxes:checked').length === 0){
                    e.preventDefault();
                    Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Debe elegir al menos un documento de pago para aplicar un descuento',
                    })
                    $('#descuento_check').prop('checked',false)

                }else{
                    if (this.checked) {
                    $("#descuento_row").show();
                    $('#descuento').focus().select();
                    calcular();
                    }
                    else{

                    $('#descuento_row').hide();
                    $('#descuento').val('');
                    $('#detalle').val('');
                    // $('#monto').val(0);
                    calcular();
                    }
                }
            });

            $('frm_registrar').submit(function(e){
                if ($('.mis-checkboxes:checked').length === 0){
                    e.preventDefault();
                    Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Debe elegir al menos un documento de pago',
                    })
                }
                else{
                    var indice_pago = $('#dynamic_select_2').val();
                    var metodo_pago = ["EFECTIVO", "TRANSFERENCIA BANCARIA", "CREDITO","CHEQUE","DEPOSITO"];
                    console.log('sweet');
                    e.preventDefault();
                    Swal.fire({
                        title: 'Esta seguro que desea Realizar el pago ?',
                        text: "Metodo Pago:"+ metodo_pago[indice_pago - 1],
                        icon: 'warning',
                        showCancelButton: true,
                        cancelButtonText:'Cancelar',
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Si, Confirmar pago'
                    }).then((result) =>{
                    if (result.value){
                        console.log('send');
                        this.submit();
                    }
                    })
                }
            });

            $( "#descuento" ).keyup(function(){
                calcular();
            });

            $("#checkTodos").change(function(){
                $("input:checkbox").prop('checked', $(this).prop("checked"));
            });

            $("#selector_meter").change(function(){
                if ($(this).val()==='6'){
                    $("#transbank").show();
                }
                else{
                    $("#transbank").hide();
                }
            });

            function limpiarFormatoMoneda(){
                $(".moneda").each(function(){
                    $(this).val($(this).val().replace(/[$.]/g,''));
                });
            }

            function crearformatoMoneda(){
                $(".moneda").each(function(){
                    $(this).val('$'+$(this).val().replace(/\D/g, "")
                    .replace(/([0-9])([0-9]{3})$/, '$1.$2')
                    .replace(/\B(?=(\d{3})+(?!\d)\.?)/g, "."));
                });
            }

            function calcular(){
                limpiarFormatoMoneda();
                let tot = $('#monto');
                let descuento= parseInt( ($('.descuento').val()==='')? 0:$('.descuento').val());
                tot.val(0);

                $('.mis-checkboxes,.mis-adicionales').each(function(){
                    if($(this).hasClass('mis-checkboxes')){
                    tot.val(($(this).is(':checked') ? parseFloat($(this).attr('tu-attr-precio')) : 0) + parseFloat(tot.val()) );
                    //+  $('#descuento').is(':checked')? parseFloat(descuento*-1):0
                    }
                    else{
                    tot.val(parseFloat(tot.val()) + (isNaN(parseFloat($(this).val())) ? 0 : parseFloat($(this).val())));
                    }
                });
                    console.log(tot.val()-descuento)

                tot.val(parseFloat(tot.val())-parseInt(descuento));
                crearformatoMoneda();
            }
        });
    </script>
@endsection
