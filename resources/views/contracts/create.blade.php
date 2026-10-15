
@extends('adminlte::page')

@section('title', 'Nuevo Contrato')

@section('content_header')

    <div class="container">
    <div class="row border-bottom border-success py-3">
        <div class="col-xs-12 col-md-6">
        <h1 class="display-3 m-0 mb-2 p-0 text-secondary"><strong>Crear Contrato</strong></h1>
        </div>
        <div class="col-xs-12 col-md-6">
        <div class="d-flex justify-content-end ">
            {{-- <a href="{{route('contracts.create')}}" class="btn btn-success btn-lg" data-toggle="tooltip" data-placement="bottom" title="Nuevo Contrato"><i class="fa-solid fa-plus px-2"></i><i class="fa-solid fa-file-contract px-4"></i></a> --}}
        </div>
        </div>
    </div>
    </div>

@stop

@section('content')

    <form action="{{route('contracts.store')}}" method="POST" id="frm_store_contract">  

        {{ method_field('POST') }}
        {{csrf_field()}}
        <meta name="csrf-token" content="{{ csrf_token() }}">

        {{-- typecustomer_id=1  (socio) --}}
        <input hidden id="typecustomer_id_input" name="typecustomer_id" value="1"></input>
        <input hidden id="customercondition_id_input" name="customercondition_id" value="1"></input>
        <input hidden id="metertype_id" name="metertype_id" value="1"></input>
        <input hidden id="tipo_cliente" name="tipo_cliente" value="1"></input>
        <input hidden id="tipo_medidor" name="tipo_medidor" value="1"></input>
        <input hidden id="condicion_cliente" name="condicion" value="1"></input>
        <input hidden id="parent_id" name="parent_id" value=""></input>
        <input hidden type="text" name="tipoEntidad" value="CUSTOMER">



        <div class="container">
            @include('flash::message')
            @include('layouts._validation-errors')


            <div id="fila_check" class="row p-4 ">
                <div id="columna_check_cliente" class="col-xs-12 col-md-6 px-4">
                    <div id="fila_check_cliente" >
                        <div class="form-check form-switch ">
                            <input  checked id="check_cliente_nuevo" name="check_cliente_nuevo" class="form-check-input bg-success"  type="checkbox" role="switch" id="flexSwitchCheckDefault">
                            <label class="form-check-label" for="flexSwitchCheckDefault">Cliente Nuevo</label>
                        </div>
                    </div>
                    <div id="fila_check_empresa">
                        <div class="form-check form-switch">
                            <input id="check_empresa" name="check_empresa" class="form-check-input bg-success"  type="checkbox" role="switch" id="flexSwitchCheckDefault">
                            <label class="form-check-label" for="flexSwitchCheckDefault">Empresa</label>
                        </div>
                    </div>
                </div>
                <div id="columna_check_medidor" class="col-xs-12 col-md-6 px-4">
                    <div id="fila_check_medidor">
                        <div class="form-check form-switch">
                            <input checked id="check_medidor_nuevo" name="check_medidor_nuevo" class="form-check-input bg-success"  type="checkbox" role="switch" id="flexSwitchCheckDefault">
                            <label class="form-check-label" for="flexSwitchCheckDefault">Medidor Nuevo</label>
                        </div>
                    </div>                  
                </div>
            </div>

        
            <div id="fila_contenido" class="row">            
                <div id="columna_datos_cliente" class="col-xs-12 col-md-6 ">
                    <div class="card">
                        <div class="card-body text-secondary">
                            <div id="cliente_vigente" style="display: none">
                                <label id="label_cliente_vigente" class="my-1 mr-2 " for="inlineFormCustomSelectPref">Clientes</label>
                                <br>
                                <select disabled id="select_customer_id" name="customer_id" style="width: 75%" class=" form-select select2 "  aria-label="Default select example">
                                    {{-- <option>Elegir Medidor</option> --}}
                                    @foreach ( $clientes as $cliente )
                                        <option value="{{$cliente->id}}" >{{$cliente->full_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div id="cliente_nuevo">                    
                                <div id="fila_rut" class="row">
                                    <div id="columna_rut" class="col-xs-12 col-md-4">  
                                        <label id="label_rol" for="name">R.U.T</label>
                                        <input type="text" class="form-control"  maxlength="12" autocomplete="off" name="rut" id="rut" value="{{ old('rut')}}">                
                                    </div>
                                    <div id="columna_status" class="col-xs-12 col-md-1">
                                        <div class="row p-1">                      
                                            <div class="row "><span id="valid-icon" class="status-icon valid-icon">✔️</span></div>
                                            <div class="row "><span id="invalid-icon" class="status-icon invalid-icon">❌</span></div>
                                        </div>
                                    </div>
                                    <div id="columna_nombres" class="col-xs-12 col-md-7">
                                        <div class="row p-1">
                                            <label id="nombres_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">Nombres</label>
                                            <input id="nombres_input"  name="nombres" maxlength ="25" type="text" class="form-control test" value="{{ old('nombres')}}">
                                        </div>
                                    </div>                  
                                </div>                              
                                <div id="fila_apellido_paterno_apellido_materno" class="row">
                                    <div id="columna_apellido_paterno" class="col-xs-12 col-md-6">
                                        <div class="row p-1">
                                            <label id="apellido_paterno_label"  class="my-1 mr-2" for="inlineFormCustomSelectPref">Apellido Paterno</label>
                                            <input id="apellido_paterno_input"  name="apellido_paterno" class="form-control "  maxlength ="20" type="text"   value="{{ old('apellido_paterno')}}">
                                        </div>
                                    </div>
                                    <div id="columna_apellido_materno" class="col-xs-12 col-md-6" >
                                        <div class="row p-1">
                                            <label id="apellido_materno_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">Apellido Materno</label>
                                            <input id="apellido_materno_input" name="apellido_materno" type="text" maxlength ="20" class="form-control" value="{{ old('apellido_materno')}}">
                                        </div>
                                    </div>
                                </div>
                                <div id="fila_giro" class="row" style="display:none">
                                    <div id="columna_giro" class="col-md-12">
                                        <label id="giro_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">Giro Comercial</label>
                                        <input disabled id="giro_input" name="giro" maxlength="30" type="text" class="form-control " value="{{ old('giro')}}">
                                    </div>
                                </div>
                                <div id="fila_direccion_cliente_sector" class="row">
                                    <div id="columna_direccion" class="col-xs-12 col-md-12">
                                        <div class="row p-1">
                                            <label id="direccion_cliente_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">Direccion Cliente</label>
                                            <input id="direccion_cliente_input"  name="direccion_cliente" maxlength ="30" type="text" class="form-control"  value="{{ old('direccion_cliente')}}" >
                                            {{-- <input id="direccion_medidor_input"  name="direccion_medidor" maxlength ="30" type="text" class="form-control" hidden> --}}
                                        </div>
                                    </div>                            
                                </div>
                                <div id="fila_email_telefono_movil" class="row">
                                    <div id="columna_telefono_fijo" class="col-xs-12 col-md-4">
                                        <div class="row p-1">
                                            <label id="telefono_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">Telefono Fijo</label>
                                            <input id="telefono_input" class="form-control input_numero"  name="telefono_fijo" maxlength ="9" type="text" value="{{ old('telefono_fijo')}}">
                                        </div>
                                    </div>
                                    <div id="columna_telefono_movil" class="col-xs-12 col-md-4">
                                        <div class="row p-1">
                                            <label id="telefono_movil_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">Telefono Movil</label>
                                            <input id="telefono_movil_input" class="form-control input_numero" name="telefono_movil" maxlength ="9" type="text"   value="{{ old('telefono_movil')}}">
                                        </div>
                                    </div>
                                    <div id="columna_email_cliente" class="col-xs-12 col-md-4">
                                        <div class="row p-1">
                                            <label id="email_cliente_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">@ Cliente</label>
                                            <input id="email_cliente_input"  name="email_cliente" maxlength ="40"  autocomplete="off"   type="text" class="form-control "  value="{{old('email_cliente')}}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>    
                    </div>
                </div>           
                <div id="columna_datos_medidor" class="col-xs-12 col-md-6">
                    <div class="card">
                        <div class="card-body text-secondary">
                            <div id="medidor_vigente" class="mv" style="display:none">
                                <label for="id_label_single" id="label_medidor_vigente" class="my-1 mr-2" for="inlineFormCustomSelectPref">Medidor</label>
                                <br>
                                <select disabled id="select_meter_id" name="meter_id" class="form-select select2" aria-label="Default select example">                                
                                    @foreach ($meters as $meter )
                                        <option value="{{$meter->id}}">{{$meter->numero_medidor}} </option>
                                    @endforeach
                                </select>
                            </div>
                            <div id="medidor_nuevo" class="mn">
                                <div id="fila_numero_medidor_estado_medidor_tipo_medidor" class="row">
                                    <div id="columna_numero_medidor" class="col-xs-12 col-md-4">
                                        <div class="row p-1">
                                            <label id="numero_medidor_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">N° Medidor</label>
                                            <input id="numero_medidor"  name="numero_medidor" maxlength ="10"  readonly   required type="text" class="form-control" value="{{$numero_medidor}}"  >
                                        </div>
                                    </div>
                                    <div id="columna_estado_medidor" class="col-4">
                                        <div class="row p-1">
                                            <label id="estado_medidor_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">Estado</label>
                                            <select id="estado_medidor_input" name="estado_medidor"  class="custom-select" id="inlineFormCustomSelectPref">
                                                <option value="RESERVADO" selected>RESERVADO</option>
                                                <option value="1">ACTIVO</option>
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
                                <div id="fila_rol_numero_serie_fecha_incorporacion" class="row">
                                    <div id="columna_rol" class="col-4">
                                        <div class="row p-1">
                                            <label id="rol_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">Rol Propiedad</label>
                                            <input id="rol_input"  name="rol" maxlength ="10" type="text" class="form-control" value="{{ old('rol')}}">
                                        </div>
                                    </div>
                                    <div id="columna_numero_serie" class="col-xs-12 col-md-4">
                                        <div class="row p-1">
                                            <label id="numero_serie_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">N° Serie Medidor</label>
                                            <input id="numero_serie_input"  name="numero_serie" type="text" class="form-control" value="{{ old('numero_serie')}}">
                                        </div>
                                    </div>
                                    <div id="columna_fecha_incorporacion" class="col-xs-12 col-md-4">
                                        <div class="row p-1">
                                            <label id="numero_fecha_incorporacion_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">F. Incorporacion</label>
                                            <input id="numero_fecha_incorporacion_input" name="fecha_incorporacion" type="date" class="form-control" value="<?php echo date('Y-m-d')?>">
                                        </div>
                                    </div>
                                </div>
                                <div id="fila_direccion_medidor_email_medidor" class="row">
                                    <div id="columna_direccion_medidor" class="col-xs-12 col-md-7">
                                        <div class="row p-1">
                                            <label id="direccion_medidor_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">Direccion Medidor</label>
                                            <input id="direccion_medidor_input"  name="direccion_medidor" maxlength ="30" type="text" class="form-control" value="{{ old('direccion_medidor')}}">
                                        </div>
                                    </div>
                                    <div id="columna_email_medidor" class="col-xs-12 col-md-5">
                                        <div class="row p-1">
                                            <label id="email_medidor_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">@mail Facturacion</label>
                                            <input id="email_medidor_input" name="email_medidor" maxlength ="40" type="text" class="form-control" value="{{ old('email_medidor')}}">
                                        </div>
                                    </div>
                                </div>
                                <div id="fila_sector_localidad_comuna_region" class="row">
                                    <div id="columna_sector" class="col-3">
                                        <div class="row p-1">
                                            <label id="sector_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">SECTOR</label>
                                            <select id="sector_input" name="sector"  class="custom-select option" id="inlineFormCustomSelectPref">
                                                <option value="PALO COLORADO" selected>PALO COLORADO</option>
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
                                            <input id="localidad_input"  name="localidad" maxlength ="10"  readonly  type="text" class="form-control" value="LA HACIENDA">
                                        </div>
                                    </div>
                                    <div id="columna_comuna" class="col-3">
                                        <div class="row p-1">
                                            <label id="comuna_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">Comuna</label>
                                            <input id="comuna_input"  name="comuna" maxlength ="10"  readonly  type="text" class="form-control" value="ZAPALLAR">
                                        </div>
                                    </div>
                                    <div id="columna_region" class="col-3">
                                        <div class="row p-1">
                                            <label id="region_label" class="my-1 mr-2" for="inlineFormCustomSelectPref">region</label>
                                            <input id="region_input"  name="region" maxlength ="10"  readonly  type="text" class="form-control" value="VALPARAISO">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>        
                </div>
            </div>
            <div id="fila_pie_pagina" class="modal-footer">            
                    <a href="{{route('contracts.index',1)}}" class=" btn btn-secondary btn-small m-1" ><i class="fa-solid fa-backward-step px-2 btn-small"></i></a>
                    <button id="btn_submit" type="submit" class=" btn btn-success btn-small m-1" >Crear</button>           
            </div>
        </div>
    </form>
@stop

@section('css')

 <style>
    input.valid { border: 2px solid green; }
    input.invalid { border: 2px solid red; }    

    .status-icon {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      font-size: 18px;
      display: none;
    }

    .valid-icon {
      color: green;
    }

    .invalid-icon {
      color: red;
    }
  </style>

@stop

@section('js')
    <script type="text/javascript" src="{{asset('js/formValidation.js')}}"></script> 

    <script>
        $(function() {
        

            $('#frm_store_contract').submit(function(e) {
                
                e.preventDefault();
                Swal.fire({
                    title: 'Desea confirmar el ingreso del nuevo contrato?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Si, Ingresar',
                    cancelButtonText:'Cancelar',
                    allowEnterKey:false
                }).then((result) => {
                    if (result.value) {
                        $('#btn_submit').prop('disabled',true);
                        this.submit();
                    }
                });                      
            });

            $('#check_empresa').on('change',function() {
                if (this.checked) {
                    $('#rut_label').html('R.U.T');               
                    $('#nombres_label').html('Razon Social');        
                    $('#fila_apellido_paterno_apellido_materno').hide();                
                    $('#fila_apellido_paterno_apellido_materno :input').prop('disabled', true);
                    $('#fila_giro').show();
                    $('#giro_input').prop('disabled', false);                
                    $('#direccion_label').html('Direccion Comercial');
                    $('#customercondition_id_input').val(2);
                }
                else {
                    $('#rut_label').html('R.U.N');  
                    $('#nombres_label').html('Nombres'); 
                    $('#fila_apellido_paterno_apellido_materno').show();  
                    $('#fila_apellido_paterno_apellido_materno :input').prop('disabled', false);                                   
                    $('#direccion_label').html('Direccion Cliente');
                    $('#fila_giro').hide();
                    $('#giro_input').prop('disabled', true);               
                    $('#customercondition_id_input').val(1);           
                }
            });

            $('#check_cliente_nuevo').on('change',function() {
                if (this.checked) {
                    $('#cliente_nuevo').show();
                    $('#cliente_vigente').hide();
                    $('#fila_check_empresa').show();
                    $('#cliente_nuevo :input').prop('disabled', false);
                    $('#select_customer_id').prop('disabled', true);
                } else {
                    $('#cliente_nuevo').hide();
                    $('#cliente_vigente').show();
                    $('#fila_check_empresa').hide();
                    $('#cliente_nuevo :input').prop('disabled', true);
                    $('#select_customer_id').prop('disabled', false);
                }
            });

            $('#check_medidor_nuevo').on('change',function() {
                if (this.checked) {
                    $('#medidor_nuevo').show();
                    $('#medidor_vigente').hide();
                    $('#medidor_nuevo :input').prop('disabled', false);
                    $('#select_meter_id').prop('disabled', true);
                    $('#numero_medidor').prop('disabled', false);
                } else {
                    $('#medidor_nuevo').hide();
                    $('#medidor_vigente').show();
                    $('#medidor_nuevo :input').prop('disabled', true);
                    $('#select_meter_id').prop('disabled', false);
                    $('#numero_medidor').prop('disabled', true);
                }
            });

            $('.select2').select2({
                placeholder: 'Seleccione un medidor',
                width: '50%',
                dropdownAutoWidth: true,
            });        

            $("#direccion_cliente_input").keyup(function() {
                var value = $(this).val();
                $("#direccion_medidor_input").val(value);
            });

            function validarDatosMV(meter_id) {
                var peticion1 = $.get('/documentos/impagos/'+meter_id+'/medidor');
                var peticion2 = $.get('/contratos/'+meter_id+'/isCurrentContract');

                $.when(peticion1, peticion2).done(function (resp1, resp2) {
                    const unpaidDocumentstract = resp1[0].mensaje;
                    const isCurrentContract = resp2[0].mensaje;
                    const contract_id = resp2[0].contract_id;
                    const meter_id = resp2[0].meter_id;

                    if (unpaidDocumentstract && isCurrentContract) {
                        Swal.fire({
                            title:'Existe un contrato vigente y documentos impagos',                         
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Pagar',
                            cancelButtonText:'Cancelar',
                            allowEnterKey:false                  
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = '/documentos/pagos/'+meter_id+'/medidor';
                            }
                        });                   
                    }
                    else if (!unpaidDocumentstract && isCurrentContract) {
                        Swal.fire({
                            title:'Existe un contrato vigente', 
                            text: 'Si continua se creara un nuevo contrato y se le dara termino al contrato actual',                       
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Aceptar',
                            cancelButtonText:'Cancelar',
                            allowEnterKey:false                  
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $.ajax({
                                    data: $('#frm_store_contract').serialize(),
                                    url: "/contratos/delete-create/"+contract_id,
                                    type: "POST", 
                                    dataType: 'json', 
                                    success:function(response) {
                                        window.location.href = '/contratos/1';
                                    },
                                    error: function(xhr, status, error) {
                                        console.log("Estado:", status);
                                        console.log("Mensaje de error:", error);
                                        console.log("Respuesta del servidor:", xhr.responseText);
                                    }
                                });
                            }
                        });  
                    }
                });
            }
        });
    </script>
@stop


