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

                  <input hidden name="tipo_entidad" value="SUPPLIER">
                 
                  <div id="fila_rut" class="row p-1">
                    <div id="" class="col-xs-12 col-md-4">  
                      <label id="label_rol" for="name">R.U.T</label>
                      <input type="text" class="form-control"  maxlength="12" autocomplete="off" name="rut" id="rut">                
                    </div>
                    <div id="" class="col-xs-12 col-md-2">                      
                      <div class="row py-4"><span id="valid-icon" class="status-icon valid-icon">✔️</span></div>
                      <div class="row py-4"><span id="invalid-icon" class="status-icon invalid-icon">❌</span></div>
                    </div>                  
                  </div>
                   <div id="fila_razon_social" class="row p-1">
                    <label id="label_razon_social" for="name">Razon Social</label>
                    <input type="text" class="form-control" autocomplete="off" name="nombres" id="input_nombres">
                  </div>                 
                  <div id="fila_apellido_paterno" class="row p-1" style="display:none">
                    <label for="name">Apellido Paterno</label>
                    <input disabled ="text" class="form-control" autocomplete="off" name="apellido_paterno" id="input_apellido_paterno">
                  </div>
                  <div id="fila_apellido_materno" class="row p-1" style="display:none">
                    <label for="name">Apellido Materno</label>
                    <input disabled type="text" class="form-control" autocomplete="off" name="apellido_materno" id="input_apellido_materno">
                  </div>
                  <div id="fila_giro_proveedor" class="row p-1">
                    <label for="name">Giro Proveedor</label>
                    <input type="text" class="form-control" autocomplete="off" name="giro_proveedor" id="input_giro_proveedor">
                  </div> 
                  <div id="fila_direccion_proveedor" class="row p-1">                 
                    <label for="name">Direccion Proveedor</label>
                    <input type="text" class="form-control" autocomplete="off" name="direccion_proveedor" id="input_giro_proveedor">
                  </div>
                  <div id="fila_telefonos" class="row p-1">
                      <div class="col-xs-12 col-md-6">
                        <label id="label_telefono_fijo" for="name">Telefono Comercial</label>
                        <input type="text" class="form-control" autocomplete="off" name="telefono_fijo" id="input_telefono_fijo">
                      </div>
                      <div class="col-xs-12 col-md-6">
                        <label for="name">Telefono Movil</label>
                        <input type="text" class="form-control" autocomplete="off" name="telefono_movil" id="input_telefono_movil">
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
   <script type="text/javascript" src="{{asset('js/formularios.js')}}"></script>
    <script type="text/javascript" src="{{asset('js/formatoValidacionRut.js')}}"></script>
<script>
  
  $(function () {

      $('#rut').on('input', function () {

          const limpio = $(this).val().replace(/[^0-9kK]/g, '');
          const formateado = formatearRUT(limpio);

          $('#valid-icon').hide();
          $('#invalid-icon').hide();

          $(this).val(formateado);

          if (limpio.length >= 2) {
              if (validarRUT(formateado)) {
                  $('#valid-icon').show();
                  $(this).addClass('valid').removeClass('invalid');
              } else {
                  $('#invalid-icon').show();
                  $(this).addClass('invalid').removeClass('valid');
              }
          } else {
              $(this).removeClass('valid invalid');
          }

         

          

      });

       $('#check_empresa').on('change',function(){

              const validIcon = document.getElementById('valid-icon');
              const invalidIcon = document.getElementById('invalid-icon');

              validIcon.style.display = 'none';
              invalidIcon.style.display = 'none';
              
              $('input').removeClass('valid')
              $('input').removeClass('invalid')
              $('input').val(''); 

              if (this.checked) {
                  $('#fila_apellido_paterno').hide();
                  $('#fila_apellido_materno').hide();
                  $('#label_razon_social').html('Razon Social');
                  $('#label_rol').html('R.U.T');
                  $('#label_telefono_fijo').html('Telefono Comercial');
                  $('#fila_apellido_paterno :input').prop('disabled', true);
                  $('#fila_apellido_materno :input').prop('disabled', true);                        
              }else {
                  $('#fila_apellido_paterno').show();
                  $('#fila_apellido_materno').show();
                  $('#label_razon_social').html('Nombres');
                  $('#label_rol').html('R.U.N');
                  $('#label_telefono_fijo').html('Telefono Fijo');
                  $('#fila_apellido_paterno :input').prop('disabled', false);
                  $('#fila_apellido_materno :input').prop('disabled', false);              
              }
          }); 

      // $('#rut').keyup(function(){
      //     (validarRUT($('#rut').val()))? $('#btn_registrar').prop('disabled',false):$('#btn_registrar').prop('disabled',true);
      //     })

      // function formatearRUT(rut) {
      //     rut = rut.replace(/[^0-9kK]/g, '');

      //     if (rut.length <= 1) return rut;

      //     const cuerpo = rut.slice(0, -1);
      //     const dv = rut.slice(-1).toUpperCase();

      //     let cuerpoFormateado = '';
      //     for (let i = cuerpo.length - 1, j = 1; i >= 0; i--, j++) {
      //         cuerpoFormateado = cuerpo[i] + cuerpoFormateado;
      //         if (j % 3 === 0 && i !== 0) {
      //             cuerpoFormateado = '.' + cuerpoFormateado;
      //         }
      //     }

      //     return `${cuerpoFormateado}-${dv}`;
      // }

      // function validarRUT(rut) {
      //     rut = rut.replace(/\./g, '').replace(/-/g, '').toUpperCase();

      //     if (!/^[0-9]+[0-9K]$/.test(rut)) return false;

      //     const cuerpo = rut.slice(0, -1);
      //     const dv = rut.slice(-1);

      //     let suma = 0;
      //     let multiplo = 2;

      //     for (let i = cuerpo.length - 1; i >= 0; i--) {
      //         suma += parseInt(cuerpo[i]) * multiplo;
      //         multiplo = multiplo === 7 ? 2 : multiplo + 1;
      //     }

      //     const dvEsperado = 11 - (suma % 11);
      //     let dvCalculado = '';

      //     if (dvEsperado === 11) {
      //         dvCalculado = '0';
      //     } else if (dvEsperado === 10) {
      //         dvCalculado = 'K';
      //     } else {
      //         dvCalculado = dvEsperado.toString();
      //     }

      //     return dv === dvCalculado;
      // }


  });
</script>


 
 
 
@stop


