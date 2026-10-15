

@extends('adminlte::page')

@section('title', 'Contratos')

@section('content_header')
    <div class="container">
        <div class="row border-bottom border-success py-3">
            <div class="col-xs-12 col-md-8">
                <h1 id="h1_editar_contrato" class="display-3 m-0 mb-2 p-0"><strong>Contrato Nº {{$customerMeter->id}}</strong></h1>
            </div>
            <div class="col-xs-12 col-md-4">
                <a href="{{ route('contracts.delete',$customerMeter->id) }}" class="btn btn-danger btn-small">Terminar Contrato</a>
                <a href="{{ route('prints.antiguedad',$customerMeter->id) }}" class="btn btn-success btn-small" target="_blank">Certificado Antiguedad</a>
                <a href="{{ route('prints.dotacion',$customerMeter->id) }}" class="btn btn-secondary btn-small" target="_blank">Certificado Dotacion</a>

            </div>
        </div>
    </div>
@stop


@section('content')



<div class="container">
    @include('flash::message')
    @include('layouts._validation-errors')

    {{-- <div id="alert" style="display:none" class="alert">
        <div class="col-xs-12 col-md-6">
            <ul>
            </ul>
        </div>
    </div> --}}

    <form action="{{route('contracts.update',$customerMeter->id)}}" method="POST" role='form' id="frm_edit_contract">
        {{method_field('PUT')}}
        {{csrf_field()}}
        {{-- <meta name="csrf-token" content="{{ csrf_token() }}"> --}}

        <input hidden type='text'  id="es_empresa" name="condicion_cliente" value="{{$customerMeter->customer->condicion_cliente}}"></input>
        <input hidden type='text'  id="customer_id" name="customer_id" value="{{$customerMeter->customer->id}}"></input>
        <input hidden type='text'  id="meter_id" name="meter_id" value="{{$customerMeter->meter->id}}"></input>
        <input hidden type='text'  id="customer_meter_id" name="customer_meter_id" value="{{$customerMeter->id}}"></input>

        <div id="fila_check_editar" class="row p-2">
            <div class="form-check form-switch mx-4">
                <input id="check_editar" name="check" class="form-check-input bg-success"  type="checkbox" role="switch" id="flexSwitchCheckDefault">
                <label class="form-check-label" for="flexSwitchCheckDefault">Editar</label>
            </div>
        </div>
        <div id="fila_contenido" class="row" >
            <div id="columna_datos_cliente"  class="col-xs-12 col-md-6">
                <div id="fila_rol_nombres" class="row">
                    <div id="columna_rol" class="col-xs-12 col-md-4">
                        <div class="row p-1">
                            <label id="rut_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">RUN</label>
                            <input id="rut_input" name="rut"  class="form-control" readonly type="text"   value="{{$customerMeter->customer->rol}}">
                        </div>
                    </div>
                    <div id="columna_nombres" class="col-xs-12 col-md-8">
                        <div class="row p-1">
                            <label id="nombres_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">Nombres</label>
                            <input  id="nombres_input" oninput="upperCaseF(this)" name="nombres"  type="text" class="form-control test disabled"  value="{{$customerMeter->customer->nombres}}">
                        </div>
                    </div>
                </div>
                <div id="fila_apellido_paterno_apellido_materno" class="row">
                    <div id="columna_apellido_paterno" class="col-xs-12 col-md-6">
                        <div class="row p-1">
                            <label id="apellido_paterno_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">Apellido Paterno</label>
                            <input id="apellido_paterno_input" name="apellido_paterno" class="form-control"   maxlength ="10" type="text"  oninput="upperCaseF(this)" placeholder="Apellido Paterno" value="{{$customerMeter->customer->apellido_paterno}}">
                        </div>
                    </div>
                    <div id="columna_apellido_materno" class="col-xs-12 col-md-6">
                        <div class="row p-1">
                            <label id="apellido_materno_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">Apellido Materno</label>
                            <input id="apellido_materno_input" name="apellido_materno" type="text" class="form-control" oninput="upperCaseF(this)" placeholder="Apellido Materno" value="{{$customerMeter->customer->apellido_materno}}">
                        </div>
                    </div>
                </div>
                <div id="fila_giro" class="row">
                    <div id="columna_giro" class="col-md-12 col-md-6">
                        <label id="giro_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">Giro Comercial</label>
                        <input id="giro_input" name="giro" maxlength ="50" type="text" class="form-control " oninput="upperCaseF(this)" placeholder="Giro Empresarial" value="{{$customerMeter->customer->giro}}">
                    </div>
                </div>
                <div id="fila_direccion_cliente_email_cliente" class="row">
                    <div id="columna_direccion_cliente" class="col-xs-12 col-md-12">
                        <div class="row p-1">
                            <label id="direccion_cliente_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">Direccion Cliente</label>
                            <input id="direccion_cliente_input" oninput="upperCaseF(this)" name="direccion_cliente" maxlength ="50" type="text" class="form-control" value="{{$customerMeter->customer->direccion_cliente}}" >
                        </div>
                    </div>
                    {{-- <div id="columna_sector" class="col-xs-12 col-md-4">
                         <div class="row p-1">
                            <label id="sector_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">Sector</label>
                            <input id="sector_input" oninput="upperCaseF(this)" name="sector" maxlength ="30"  autocomplete="off"   type="text" class="form-control " value="{{$customerMeter->customer->sector}}">
                        </div>
                        <div class="row p-1">
                            <label id="email_cliente_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">@ Cliente</label>
                            <input id="email_cliente_input" oninput="upperCaseF(this)" name="email_cliente" maxlength ="40"  autocomplete="off"   type="text" class="form-control " placeholder="@mail cliente" value="{{$customerMeter->customer->email_cliente}}">
                        </div>
                    </div> --}}
                </div>
                <div id="fila_telefono_fijo_telefono_movil_email" class="row">
                    <div id="columna_telefono_fijo" class="col-xs-12 col-md-3">
                        <div class="row p-1">
                            <label id="telefono_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">T. Fijo</label>
                            <input id="telefono_fijo_input" oninput="upperCaseF(this)" maxlength ="9" name="telefono_fijo" type="text" class="form-control input_numero"  value="{{$customerMeter->customer->telefono_fijo}}">
                        </div>
                    </div>
                    <div id="columna_telefono_movil" class="col-xs-12 col-md-3">
                        <div class="row p-1">
                            <label id="telefono_movil_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">T. Movil</label>
                            <input id="telefono_movil_input"  name="telefono_movil" type="text" maxlength ="9" class="form-control input_numero"  value="{{$customerMeter->customer->telefono_movil}}">
                        </div>
                    </div>
                    <div id="columna_email_cliente" class="col-xs-12 col-md-6">
                        <div class="row p-1">
                            <label id="email_cliente_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">@ Cliente</label>
                            <input id="email_cliente_input" oninput="upperCaseF(this)" name="email_cliente" maxlength ="40"  autocomplete="off"   type="text" class="form-control "  value="{{$customerMeter->customer->email_cliente}}">
                        </div>
                    </div>
                </div>
            </div>
            <div id="columna_datos_medidor" class="col-xs-12 col-md-6">
                <div id="fila_numero_medidor_estado_medidor" class="row">
                    <div id="columna_numero_medidor" class="col-xs-12 col-md-4">
                        <div class="row p-1">
                            <label id="numero_medidor_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">N° Medidor</label>
                            <input id="numero_medidor_input" oninput="upperCaseF(this)" name="numero_medidor"   readonly   required type="text" class="form-control" value="{{$customerMeter->meter->numero_medidor}}"  >
                        </div>
                    </div>
                    <div id="columna_estado_medidor" class="col-4">
                        <div class="row p-1">
                            <label id="estado_medidor_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">Estado</label>
                            <select id="estado_medidor_select" name="estado_medidor"  class="custom-select" id="inlineFormCustomSelectPref" value="{{$customerMeter->meter->estado_medidor}}">
                                <option value="{{$customerMeter->meter->estado_medidor}}" selected>{{$customerMeter->meter->estado_medidor}}</option>
                                <option value="4">RESERVADO</option>
                                <option value="1">ACTIVO</option>
                                <option value="3">SUSPENDIDO</option>
                                <option value="2">RETIRADO</option>
                            </select>
                        </div>
                    </div>
                    <div id="columna_tipo_medidor" class="col-4">
                        <div class="row p-1">
                            <label id="tipo_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">Tipo</label>
                            <select readonly id="tipo_medidor_input" name="tipo_medidor"  class="custom-select" id="inlineFormCustomSelectPref">
                                <option value="1" selected>MICROMEDIDOR</option>
                                {{-- <option value="2">REMARCADOR</option> --}}
                            </select>
                        </div>
                    </div>
                </div>
                {{-- <div id="fila_responsable" class="row">
                    <div id="columna_responsable" class="col-12">
                        <div class="row p-1">
                            <label id="responsable_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">Responsable</label>
                            <input id="responsable_input" oninput="upperCaseF(this)" name="responsable" maxlength ="50" type="text" placeholder="Rol Propiedad" class="form-control" value="{{ old('rol')}}">
                        </div>
                    </div>
                </div> --}}
                <div id="fila_rol_propiedad_numero_serie_medidor_fecha_incorporacion" class="row">
                    <div id="columna_rol_propiedad" class="col-4">
                        <div class="row p-1">
                            <label id="rol_propiedad_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">Rol Propiedad</label>
                            <input id="rol_propiedad_input" oninput="upperCaseF(this)" name="rol" maxlength ="15" type="text" placeholder="Rol Propiedad" class="form-control" value="{{$customerMeter->meter->rol}}"  >
                        </div>
                    </div>
                    <div id="columna_numero_serie_medidor" class="col-xs-12 col-md-4">
                        <div class="row p-1">
                            <label id="numero_serie_medidor_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">N° Serie Medidor</label>
                            <input id="numero_serie_medidor_input" oninput="upperCaseF(this)" name="numero_serie" maxlength ="15" type="text" class="form-control" value="{{$customerMeter->meter->numero_serie}}">
                        </div>
                    </div>
                    <div id="columna_fecha_incorporacion" class="col-xs-12 col-md-4">
                        <div class="row p-1">
                            <label id="numero_fecha_incorporacion_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">F. Incorporacion</label>
                            <input id="numero_fecha_incorporacion_input" name="fecha_incorporacion" type="date" class="form-control"  value="{{$customerMeter->fecha_incorporacion}}">
                        </div>
                    </div>
                </div>
                <div id="fila_direccion_medidor_email_medidor" class="row">
                    <div id="columna_direccion_medidor" class="col-xs-12 col-md-7">
                        <div class="row p-1">
                            <label id="direccion_medidor_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">Direccion Medidor</label>
                            <input id="direccion_medidor_input" oninput="upperCaseF(this)" name="direccion_medidor" maxlength ="50" type="text" placeholder="Direccion Medidor" class="form-control" value="{{$customerMeter->meter->direccion_medidor}}" >
                        </div>
                    </div>
                    <div id="columna_email_medidor" class="col-xs-12 col-md-5">
                        <div class="row p-1">
                            <label id="email_medidor_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">@ Facturacion</label>
                            <input id="email_medidor_input" oninput="upperCaseF(this)" name="email_medidor" maxlength ="40" type="text" placeholder="@ Facturacion" class="form-control" value="{{$customerMeter->meter->email_medidor}}" >
                        </div>
                    </div>
                </div>
                <div id="fila_sector_comuna_region" class="row">
                <div id="fila_sector_localidad_comuna_region" class="row">
                    <div id="columna_sector" class="col-3">
                        <div class="row p-1">
                            <label id="sector_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">SECTOR</label>
                            <select id="sector_input" name="sector"  class="custom-select option" id="inlineFormCustomSelectPref">
                                <option value="{{$customerMeter->meter->sector}}" selected>{{$customerMeter->meter->sector}}</option>
                                <option value="PALO COLORADO">PALO COLORADO</option>
                                <option value="LOS NOGALES">LOS NOGALES</option>
                                <option value="LA VIÑA">LA VIÑA</option>
                                <option value="C.LAGUNA">C.LAGUNA</option>
                                <option value="VILLOREO">VILLOREO</option>
                                <option value="EL UNO">EL UNO</option>
                                <option value="EL HUERTO">EL HUERTO</option>
                                <option value="C.INTERIOR">CAMINO INTERIOR</option>
                                <option value="LOS CORRALES">LOS CORRALES</option>
                                <option value="LA MANCERA">LA MANCERA</option>
                                <option value="BOLDAD">BOLDAD</option>
                                <option value="REFUGIO">REFUGIO</option>
                                <option value="VALLE.D.MAR">V.MAR</option>
                                <option value="ENCIERRA">ENCIERRA</option>
                                <option value="V.ESPERANZA">VILLA ESPERANZA</option>
                                <option value="L.MESTIZA">LA MESTIZA</option>
                                <option value="LOS MAYOS">LOS MAYOS</option>
                                <option value="LOMAS DE CATAPILCO">LOMAS DE CATAPILCO</option>
                                <option value="POR DEFINIR">POR DEFINIR</option>
                            </select>
                        </div>
                    </div>
                    <div id="columna_localidad" class="col-3 ">
                        <div class="row p-1">
                            <label id="localidad_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">localidad</label>
                            <input id="localidad_input" oninput="upperCaseF(this)" name="localidad" maxlength ="10"  readonly  type="text" class="form-control" value="LA HACIENDA">
                        </div>
                    </div>
                    <div id="columna_comuna" class="col-3">
                        <div class="row p-1">
                            <label id="comuna_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">Comuna</label>
                            <input id="comuna_input" oninput="upperCaseF(this)" name="comuna" maxlength ="10"  readonly  type="text" class="form-control" value="ZAPALLAR">
                        </div>
                    </div>
                    <div id="columna_region" class="col-3">
                        <div class="row p-1">
                            <label id="region_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">region</label>
                            <input id="region_input" oninput="upperCaseF(this)" name="region" maxlength ="10"  readonly  type="text" class="form-control" value="VALPARAISO">
                        </div>
                    </div>
                </div>
                    {{-- <div id="columna_sector" class="col-4">
                        <div class="row p-1">
                            <label id="sector_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">Localidad</label>
                            <input id="sector_input" oninput="upperCaseF(this)" name="sector" maxlength ="10"  readonly  type="text" class="form-control" value="LA HACIENDA">
                        </div>
                    </div>
                    <div id="columna_comuna" class="col-4">
                        <div class="row p-1">
                            <label id="comuna_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">Comuna</label>
                            <input id="comuna_input" oninput="upperCaseF(this)" name="comuna" maxlength ="10"  readonly  type="text" class="form-control" value="ZAPALLAR">
                        </div>
                    </div>
                    <div id="columna_region" class="col-4">
                        <div class="row p-1">
                            <label id="region_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">region</label>
                            <input id="region_input" oninput="upperCaseF(this)" name="region" maxlength ="10"  readonly  type="text" class="form-control" value="VALPARAISO">
                        </div>
                    </div> --}}
                </div>
            </div>
        </div>
        <div id="fila_pie_pagina" class="d-flex flex-row-reverse bd-highlight">
            <div class="modal-footer">
            <a href="{{route('contracts.index',1)}}" class="btn btn-secondary"><i class="fa-solid fa-backward-step"></i></a>
            <a href="" id="btn_imprimir" class="btn btn-dark">imprimir</a>
            {{-- <button id="btn_submit" style="display:none" type="submit" class="btn btn-success">Crear</button> --}}
            <button id="btn_submit" style="display:none" type="submit" class="btn btn-danger">Actualizar</button>
            </div>
        </div>
    </form>
</div>

@stop

@section('js')
  {{-- <script src="{{asset('js/contracts/edit.js')}}"> </script> --}}
  <script src= "{{asset('js/contracts/formularios.js')}}"></script>

  {{-- <script> let CustomerMeter = @json($customerMeter);
  console.log(CustomerMeter.meter);</script> --}}

  <script>
    $(document).ready(function() {
    console.log('flat');
    es_empresa();

    $('#fila_contenido :input').prop('disabled',true)

    $('#check_editar').on('change',function(){
        if (this.checked)      {
        $('#btn_submit').show();
        $('#btn_submit').prop('disabled', false);
        $('#btn_imprimir').hide();
        $('#btn_imprimir').prop('disabled', true);
        $('#fila_contenido :input').prop('disabled', false);
        $('#fila_apellido_paterno_apellido_materno :input').prop('disabled',function() {
          return $('#es_empresa').val()=='PARTICULAR'?false:true;
        })

        // $("input").attr("readonly", "readonly");
        // $('#rol_label').html('RUT');
        // $('#rol_input').attr('placeholder','RUT')
        // $('#nombres_label').html('Razon Social');
        // $('#nombres_input').attr('placeholder', 'Razon Social')
        // $('#direccion_label').html('Direccion Comercial');
        // $('#customercondition_id').val(2);
        // $('#fila_giro').show();
        // $('#fila_apellido_paterno_materno').hide();
        }
        else
        {
        $('#btn_submit').hide();
        $('#btn_submit').prop('disabled', true);
        $('#btn_imprimir').show();
        $('#btn_imprimir').prop('disabled', false);
        $('#fila_contenido :input').prop('disabled', true);

        // $('#customercondition_id').val(1);
        // $('#rol_label').html('RUN');
        // $('#rol_input').attr('placeholder','RUN')
        // $('#nombres_label').html('Nombres');
        // $('#nombres_input' ).attr('placeholder','Nombres');
        // $('#direccion_label').html('Direccion Cliente');
        // $('#fila_giro').hide();
        // $('#fila_apellido_paterno_materno').show();

        }
    });

    $('#frm_edit_contract').submit(function(e){

        e.preventDefault();
        Swal.fire({
        title: 'Desea confirmar la actualizacion del contrato?',
        // text: "Esta operacion no puede ser reversada",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Si, Actualizar',
        cancelButtonText:'Cancelar',
        allowEnterKey:false

        }).then((result) => {
            if (result.value){
                this.submit();
            //    UpdateContract();
            }
        });
    });

    $("#direccion_cliente_input").keyup(function(){
        var value = $(this).val();
        $("#direccion_medidor_input").val(value);
    });

    $("#email_cliente_input").keyup(function(){
        var value = $(this).val();
        $("#email_medidor_input").val(value);
    });

});


function es_empresa(){
    if ($('#es_empresa').val()=='EMPRESA') {
        console.log($('#es_empresa').val());
        $('#fila_apellido_paterno_apellido_materno').hide();
        $('#fila_apellido_paterno_apellido_materno :input').prop('disabled',true)
        $('#apellido_paterno_input').prop('disabled',true)
        $('#fila_giro').show();
        $('#rut_label').html('RUT');
        $('#nombres_label').html('Razon Social');
        $('#direccion_cliente_label').html('Direccion Comercial');
        $('#email_cliente_label').html('@Comercial');
    }else{

        $('#fila_apellido_paterno_apellido_materno').show();
        $('#fila_giro :input').prop('disabled',true)
        $('#fila_giro').hide();
        // $('#rut_label').html('RUN');
        // $('#nombres_label').html('Nombres');
    }
}

function UpdateContract(){

    $('#btn_submit').prop('disabled',true);
    var customer_meter_id=$('#customer_meter_id').val();
    console.log(customer_meter_id);

    $.ajax({
        data: $('#frm_edit_contract').serialize(),
        url: "/contratos/"+customer_meter_id+"/actualizar",
        type: "POST",
        dataType: 'json',
        success:function(data) {

            window.location.href = "/contratos/1";
            },
        error:function (request) {

            $('#btn_submit').prop('disabled',false);
            response = $.parseJSON(request.responseText);
            console.log(response);
            var resultado='';
            $.each(response.errors, function (index,value){
                resultado = resultado.concat('<li>'+value+'</li>');
            });
            var text='<ul>'+resultado+'<ul>'
            Swal.fire({
                icon: "error",
                // title: "Error",
                // text: "Something went wrong!",
                footer:text
                });
            }
    });
}

</script>
@stop
