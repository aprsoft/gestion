@extends('adminlte::page')

@section('title', 'Editar | Proveedor')

@section('content_header')

<div class="container">
  <div class="row border-bottom border-success py-3">
    <div class="col-xs-12 col-md-6">
      <h1 class="display-3 m-0 mb-2 p-0 text-secondary"><strong ><div id="encabezado" >Mostrar Proveedor </div></strong></h1>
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
  <form action="{{ route("suppliers.store") }}" method="POST"> 
    {{method_field('PUT')}}
    {{csrf_field()}}
    <div id="fila_check_edit" class="row py-4">
      <div id="columna_check" class="col-xs-12 col-md-6 px-4">                
        <div class="form-check form-switch ">
            <input  unchecked id="check_edit" name="check_cliente_nuevo" class="form-check-input bg-success"  type="checkbox" role="switch" id="flexSwitchCheckDefault">
            <label class="form-check-label" for="flexSwitchCheckDefault">Editar</label>
        </div>                
      </div>          
    </div>
    <div  id="fila_datos" class="row">
        <div class="col-xs-12 col-md-6">
            <div class="card">
                <div class="card-body text-secondary">
                  {{-- <h5 class="card-title">Agregar Nuevo Usuario</h5> --}}            
                  @csrf
                  <input hidden type="text" id="input_tipo_proveedor" value="{{$supplier->tipo_proveedor}}">
                  <label for="name">Rut</label>
                  <input type="text" class="form-control" autocomplete="off" name="rut" id="input_rut" value="{{$supplier->rol}}">
                  <label id="label_nombres" for="name">Nombres</label>
                  <input type="text" class="form-control" autocomplete="off" name="nombres" id="input_nombres" value="{{$supplier->nombres}}">
                  <div id="fila_apellido_paterno" class="row" style="display:none">
                    <label for="name">Apellido Paterno</label>
                    <input type="text" class="form-control" autocomplete="off" name="apellido_paterno" id="input_apellido_paterno" value="{{$supplier->apellido_paterno}}">
                  </div> 
                  <div id="fila_apellido_materno" class="row" style="display:none">
                    <label for="name">Apellido Paterno</label>
                    <input type="text" class="form-control" autocomplete="off" name="apellido_materno" id="input_apellido_materno" value="{{$supplier->apellido_materno}}">
                  </div> 
                  <label for="name">Giro Proveedor</label>
                  <input type="text" class="form-control" autocomplete="off" name="giro_proveedor" id="input_giro_proveedor" value="{{$supplier->giro_proveedor}}">
                  <label for="name">Direccion Proveedor</label>
                  <input type="text" class="form-control" autocomplete="off" name="direccion_proveedor" id="input_giro_proveedor" value="{{$supplier->direccion_proveedor}}">
                  <label for="name">Telefono Fijo</label>
                  <input type="text" class="form-control" autocomplete="off" name="telefono_fijo" id="input_telefono_fijo" value="{{$supplier->telefono_fijo}}">
                  <label for="name">Telefono Movil</label>
                  <input type="text" class="form-control" autocomplete="off" name="telefono_movil" id="input_telefono_movil" value="{{$supplier->telefono_movil}}">
                  <label for="email">Email Proveedor</label>
                  <input type="text" name="email" id="email" class="form-control" name="email_proveedor" id="input_email_proveedor" value="{{$supplier->email_proveedor}}">          
                </div>
            </div>
        </div>
    </div>
    <div id="fila_botones"class="row">
    <div class="col-xs-12 col-md-6">   
    <a href="{{ route("suppliers.index") }}" class="btn btn-secondary mt-3">Cancelar</a>
     <button class="btn btn-dark mt-3">Imprimir</button>
    </div>
    </div>
  </form>
</div>
@stop

@section('js')
  <script>
    $(document).ready(function() {

      
      if ($('#input_tipo_proveedor')! =='EMPRESA') {

            $('#label_nombres').html('Nombres');
            $('#fila_apellido_paterno').show();
            $('#fila_apellido_materno').show();

      }else{
            $('#label_nombres').html('Razon Social');
            $('#fila_apellido_paterno').hide();
            $('#fila_apellido_materno').hide();

      }

       $('#fila_datos :input').prop('disabled', true);      

      $('#check_edit').on('change',function(){
          if (this.checked) {
            
             $('#encabezado').html('Editar Proveedor');
              $('#fila_datos').prop('disabled', false);  
            
          }else {
            $('#encabezado').html('Mostrar Proveedor');
              $('#fila_datos').prop('disabled', true);               
          }
      });

    });
  </script>   
@stop

