@extends('adminlte::page')

@section('title', 'Crear | Proveedor')

@section('content_header')

<div class="container">
  <div class="row border-bottom border-success py-3">
    <div class="col-xs-12 col-md-6">
      <h1 class="display-3 m-0 mb-2 p-0 text-secondary"><strong>Crear Proveedor</strong></h1>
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
 
<div class="container">
  @include('flash::message')
  @include('layouts._validation-errors')

  <form action="{{ route("suppliers.store") }}" method="POST"> 
    {{method_field('POST')}}
    {{csrf_field()}}

    <input hidden name="tipoEntidad" value="SUPPLIER">

    <div id="fila_check_empresa" class="row py-4">
      <div id="columna_check" class="col-xs-12 col-md-6 px-4">                
        <div class="form-check form-switch ">
            <input  checked id="check_empresa" name="check_empresa" class="form-check-input bg-success"  type="checkbox" role="switch" id="flexSwitchCheckDefault">
            <label class="form-check-label" for="flexSwitchCheckDefault">Empresa</label>
        </div>                
      </div>          
    </div>
    <div id="fila_datos" class="row">
        <div class="col-xs-12 col-md-6">
            <div class="card">
                <div class="card-body text-secondary">                  
                 
                  <div id="fila_rut" class="row p-1">
                    <div id="" class="col-xs-12 col-md-4">  
                      <label id="label_rol" for="name">R.U.T</label>
                      <input type="text" class="form-control"  maxlength="12" autocomplete="off" name="rut" id="rut" value="{{old('rut')}}">                
                    </div>
                    <div id="" class="col-xs-12 col-md-2">                      
                      <div class="row py-4"><span id="valid-icon" class="status-icon valid-icon">✔️</span></div>
                      <div class="row py-4"><span id="invalid-icon" class="status-icon invalid-icon">❌</span></div>
                    </div>                  
                  </div>
                  <div id="fila_razon_social" class="row p-1">
                    <label id="label_razon_social" for="name">Razon Social</label>
                    <input type="text" class="form-control" autocomplete="off" name="nombres" id="input_nombres" value="{{old('nombres')}}">
                  </div>                 
                  <div id="fila_apellido_paterno" class="row p-1" style="display:none">
                    <label for="name">Apellido Paterno</label>
                    <input disabled type="text" class="form-control" autocomplete="off" name="apellido_paterno" id="input_apellido_paterno" value="{{old('apellido_paterno')}}">
                  </div>
                  <div id="fila_apellido_materno" class="row p-1" style="display:none">
                    <label for="name">Apellido Materno</label>
                    <input disabled type="text" class="form-control" autocomplete="off" name="apellido_materno" id="input_apellido_materno" value="{{old('apellido_materno')}}">
                  </div>
                  <div id="fila_giro_proveedor" class="row p-1">
                    <label for="name">Giro Proveedor</label>
                    <input type="text" class="form-control" autocomplete="off" name="giro_proveedor" id="input_giro_proveedor" value="{{old('giro_proveedor')}}">
                  </div> 
                  <div id="fila_direccion_proveedor" class="row p-1">                 
                    <label for="name">Direccion Proveedor</label>
                    <input type="text" class="form-control" autocomplete="off" name="direccion_proveedor" id="input_direccion_proveedor" value="{{old('direccion_proveedor')}}">
                  </div>
                  <div id="fila_telefonos" class="row p-1">
                      <div class="col-xs-12 col-md-6">
                        <label id="label_telefono_fijo" for="name">Telefono Comercial</label>
                        <input type="text" class="form-control" autocomplete="off" name="telefono_fijo" id="input_telefono_fijo" value="{{old('telefono_fijo')}}">
                      </div>
                      <div class="col-xs-12 col-md-6">
                        <label for="name">Telefono Movil</label>
                        <input type="text" class="form-control" autocomplete="off" name="telefono_movil" id="input_telefono_movil" value="{{old('telefono_movil')}}">
                      </div>
                  </div>
                  <div id="fila_email_proveedor" class="row p-1">
                    <label for="email">Email Proveedor</label>
                    <input type="text" name="email" id="email" class="form-control" name="email_proveedor" id="input_email_proveedor">          
                  </div> 
                  <div id="fila_botones" class="modal-footer py-4">                    
                      <a href="{{ route("suppliers.index") }}" class="btn btn-secondary m-1">Cancelar</a>
                      <button disabled id="btn_registrar" type="submit" class="btn btn-success m-1">Guardar</button>                    
                  </div> 
                </div>
            </div>
        </div>
    </div>
  </form>
</div>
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
@stop


