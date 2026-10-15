@extends('adminlte::page')
@section('title', 'Lecturas')

@section('content_header')

  <div class="container">
    <div class="row py-4 d-block d-md-flex align-items-center">
      <div class="col-xs-12 col-md-6">
        <h1 class="display-3 m-0 mb-2 p-0"><strong>Ingreso Lecturas</strong></h1>
        <h6 ><strong>( envia DTE al SII )</strong></h6>
      </div>
    </div>
  </div>


@stop

@section('css')
  {{-- <link rel="stylesheet" type="text/css" href="/bootstrap/css/bootstrap.min.css"> --}}
  {{-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> --}}
@stop

@section('content')

<form action="{{route('documents.consumption.store' )}}" method="POST" role='form' id="frm_registrar_lectura" class="registrar_lectura">
  {{-- <form action="" method="POST" role='form' id="frm_registrar_lectura" class="registrar_lectura"> --}}

  @include('layouts._validation-errors')

  @include('flash::message')

  @csrf

    <div class="container">

      <div class="row" >
        <div class="col-xs-12 col-md-5">

          <div class="form-group">
            <div  id="alert"  class="alert alert-success alert-dismissible fade show" role="alert">
            </div>
          </div>

          <div class="form-group">
            <div id="progress" class='progress'>
              <div id='progressBar1'  class='progress-bar' role='progressbar' aria-valuenow='0' aria-valuemin='0' aria-valuemax='100' style='width: 0%'>0%</div>
            </div>
          </div>

          <div class="form-group">
            <label>Lectura Anterior</label>
            <input type="text" id="lectura_anterior" name="lectura_anterior" class="form-control " readonly >
          </div>

          <div class="form-group">
            <label>Fecha Lectura Anterior</label>
            <input type="text" id="fecha_lectura_anterior" name="fecha_lectura_anterior" class="form-control " readonly >
          </div>

          <div class="form-group">
            <label >Fecha de facturacion</label><br>
            <input class="form-control" style="line-height: inherit;" type="date"  name="fecha" id="fecha" value="<?php echo date('Y-m-d')?>">
          </div>

          <div class="form-group">
            <label>Lectura Nueva</label>
            <input type="text" id="lectura_nueva" name="lectura_nueva" class="form-control input_numero" maxlength ="5"  autocomplete="off">
          </div>

          <div class="form-group">
            <label for="">Medidor</label>
            <select class="custom-select form-control" name="meter_id"  id="selector"></select>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-xs-12 col-md-6">
          <div class="form-group">
             <button id="btn_registrar_lectura" type="submit" class="btn btn-primary">Crear lectura</button>
        
                {{-- <span style="background-color: #ffe082; padding: 4px 8px; border-radius: 6px; font-weight: 600;">
                    Hola, chiquillas, como estan ? no olviden que debo supervisar la subida de los estados
                </span> --}}
         </div>
        </div>
      </div>

    </div>
</form>

@stop


@section('js')

<script type="text/javascript">
    $(document).ready(function() {

        limpiarAvisos()
        cargarSelector();
        cargarLecturaAnterior(1);

        $('#selector').select2();

        $('.input_numero').keypress(function(tecla) {
            if(tecla.charCode < 48 || tecla.charCode > 57) return false;
        });

        $('#selector').on('select2:select',function(e){
            var data = e.params.data;
            limpiarAvisos();
            $('#lectura_nueva').val('');
            cargarLecturaAnterior(data.id)
        });

        $('#frm_registrar_lectura').submit(function(e) {

            lectura_anterior=$('#lectura_anterior').val();
            lectura_nueva=$('#lectura_nueva').val();
            diferencial_lecturas=parseInt(lectura_nueva)-parseInt(lectura_anterior);
            e.preventDefault();
                if (diferencial_lecturas >=0 && diferencial_lecturas <= 30){
                    Swal.fire({
                        title: 'Esta seguro que desea ingresar '+ diferencial_lecturas+' Mts(3)',
                        text: "Nueva Lectura:"+lectura_nueva,
                        html:"<hr><div class='d-flex justify-content-center'><p><strong>Lectura Anterior : "+ lectura_anterior+"</strong></p></div><div class='d-flex justify-content-center'><p><strong>Nueva Lectura : "+lectura_nueva+"</strong></p></div>",
                        icon: 'warning',
                        showCancelButton: true,
                        cancelButtonText:'Cancelar',
                        confirmButtonColor: '#5cb85c',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Si, Ingresar Lectura'
                        }).then((result) =>{
                            if (result.value){
                            //this.submit();
                            postRegistrarLectura();
                            }
                        })
                }
                else if (diferencial_lecturas < 0){
                    Swal.fire(
                    'Error',
                    'Lectura menor que la anterior',
                    'error'
                    )
                }
                else if ( $('#lectura_nueva').val() == ''){
                    Swal.fire({
                    icon: "error",
                    title: "Error...",
                    text: "Debe ingresar un lectura.",
                    });
                }
                else if (diferencial_lecturas > 30){
                    Swal.fire({
                    title: 'Esta seguro que desea ingresar '+ diferencial_lecturas+' Mts(3)',
                    text: "Nueva Lectura:"+lectura_nueva,
                    html:"<hr><p class='text-danger'><strong> EXCEDE EL PROMEDIO DE 30 MTS(3) </strong></p><div class='d-flex justify-content-center'><p><strong>Lectura Anterior : "+ lectura_anterior+"</strong></p></div><div class='d-flex justify-content-center'><p><strong>Nueva Lectura : "+lectura_nueva+"</strong></p></div>",
                    icon: 'warning',
                    showCancelButton: true,
                    cancelButtonText:'Cancelar',
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Si, Ingresar Lectura'
                        }).then((result) => {
                            if (result.value) {
                                postRegistrarLectura();
                            }
                        })


                }
        });

        function limpiarAvisos() {
            $('#alert').empty();
            $('#alert').hide();
            $('#progress').hide();
        }

        function cargarSelector() {
            $.ajax({
                type: 'GET',
                url: "{{route('documents.consumption.create')}}",
                success: function(response){
                $.each(response, function (indice, row){
                        $('#selector').append("<option value='" + row.id + "'>" + row.numero_medidor + "</option>");
                });
                }
            });
        }

        function cargarLecturaAnterior(meter_id) {

            var url = "{{route('lectura_anterior',"meter_id")}}";
            url = url.replace('meter_id',meter_id);

            $.ajax({
                type: 'GET',
                url: url,
                success: function(response) {
                    $('#lectura_anterior').val(response.lectura);
                    $('#fecha_lectura_anterior').val(response.fecha +' '+' - ' +response.mes_cobro);
                }
            });
        }

        function postRegistrarLectura() {

            $('#btn_registrar_lectura').prop('disabled',true);
            $.ajax({
                data: $('#frm_registrar_lectura').serialize(),
                url: "{{route('documents.consumption.store')}}",
                type: "POST",
                dataType: 'json',
                xhr:function(){
                    console.log('flat: xhr');
                    var xhr = $.ajaxSettings.xhr();
                    xhr.upload.onprogress = function (event){
                        var perc = Math.round((event.loaded / event.total) * 100);
                        // $("#nombreArchivoCalendario1").text(inputFile.name);
                        // $("#progressBar1").text(perc + '% Procesando......');
                        // $("#progressBar1").css('width', perc + '%');
                        $("#progressBar1").text('Procesando......');
                        $("#progressBar1").css('width',perc + '%');
                    };
                    return xhr;
                },
                beforeSend:function(xhr) {
                    console.log('flat: beforeSend');
                    $("#progress").show()
                    $("#progressBar1").prop('0%');
                    $("#progressBar1").text('0%');
                    $("#progressBar1").css('width', '0%');
                },
                success:function(response) {
                    console.log(response.objLectura.fecha);

                    $("#progressBar1").addClass("progress-bar-success");
                    $("#progressBar1").text('Procesado');
                    $('#btn_registrar_lectura').prop('disabled',false);
                    $('#alert').empty();
                    $('#alert').append("<p>"+response.mensaje+"</p>");
                    // $('#lectura_anterior').val(response.objLectura.lectura);
                    $('#lectura_anterior').val($('#lectura_nueva').val());
                    $('#lectura_nueva').val('');
                    $('#fecha_lectura_anterior').val(response.objLectura.fecha +' '+' - ' +response.objLectura.mes_cobro)
                    $('#alert').show();
                },
                error: function(xhr, status, error) {
                    // Código a ejecutar si ocurre un error
                    console.log('Error: ' + xhr.status + ' - ' + error);
                }
            });
        }
    });
</script>
@stop
