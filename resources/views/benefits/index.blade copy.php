
@extends('adminlte::page')

@section('title', 'Subsidios')

@section('content_header')
    <div class="container-fluid">
        <div class="row ">
            <div class="col-xs-12 col-md-6">
                <h1 class="display-3 m-0 mb-2 p-0"><strong>Subsidios</strong></h1>
            </div>
            <div class="col-xs-12 col-md-6 text-right" >
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#createBenefit"><strong>+</strong> Subsidio</button>
            </div>
        </div>
    </div>
@stop

@section('content')
<div class="container-fluid">
    <form action="{{route('benefits.store')}}" method="POST" role='form'>
    {{ csrf_field()}}

    <!-- Modal -->
        <div class="modal fade" id="createBenefit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header" >
                            <h5 class="modal-title" id="createBenefitLabel">Crear Subsidio</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                    </div>

                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xs-12 col-md-12">
                            <div class="form-group">
                                <label for="">Tipo de Subsidio</label>
                                <select class="form-control" id="benefit_select" name="subsidytype_id">
                                    <!-- @foreach($subsidytypes as  $subsidytypes)
                                        <option value={{$subsidytypes->id}}>
                                            {{$subsidytypes->name}}
                                        </option>
                                    @endforeach -->
                                    <option value=5>Monto (Incluye Cargo fijo)</option>
                                    <option value=2>Monto (No incluye Cargo fijo)</option>
                                    <option value=3>Total Mts(3) (No incluye Cargo fijo)</option>
                                    <option value=4>Total (incluye Cargo fijo y mts(3) )</option>
                                </select>
                            </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-xs-12 col-md-6">
                                <div class="form-group">
                                    <label for="">Medidor</label>
                                    <select class="form-control" id="meter_select" name="meter_id">
                                        @foreach($meters as $meter)
                                            <option value={{$meter->id}}>
                                            {{ $meter->numero_medidor }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="">* Monto o Metros (0:Total)</label>
                                    <input autocomplete="off"  id="monto" type="text" onkeydown="upperCaseF(this)" style="text-transform: uppercase" name="monto" class="form-control input_numeric" value={{old('monto')}}>
                                </div>
                                <div class="form-group">
                                    <label for="">* Meses (0:Permanente)</label>
                                    <input autocomplete="off" type="text" onkeydown="upperCaseF(this)" style="text-transform: uppercase" name="meses" class="form-control input_numeric" required value={{old('meses')}}>
                                </div>

                            </div>

                            <div class="col-xs-12 col-md-6">

                                <div class="form-group">
                                    <label for="">Origen Subsidio</label>
                                    <select class="form-control" id="type_select" name="type">
                                        <option value="1" selected=>INTERNO</option>
                                        {{-- <option value="2">MUNICIPAL</option>
                                        <option value="3">CONVENIO</option>
                                        <option value="4">COMUNAL</option>
                                        <option value="4">OTROS</option> --}}
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="">Fecha</label>
                                    <input  type="date"  name="fecha" class="form-control " required value="<?php echo date("Y-m-d");?>">
                                </div>


                            </div>
                        </div>{{--  fin class="row" --}}














                                <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                                <button type="submit" class="btn btn-primary">Guardar</button>
                                </div>
                        </div>

                    </div>
            </div>

        </div>
    <!-- End Modal -->

    </form>


    <div class="table-responsive">
       <table class="table table-hover  table-bordered" id="benefits">
          <thead>
              <tr>
                  <th>Medidor</th>
                  <th>origen</th>
                  {{-- <th>Subsidiado</th>                --}}
                  <th>Tipo de Subsidio</th>
                  <th>Monto</th>
                  <th>Meses</th>
                  <th>Saldo Meses</th>
                  <th>Estado</th>
                  <th>Acciones</th>
              </tr>
          </thead>
      </table>
    </div>
</div>
@stop

@section('js')
<script type="text/javascript">
  function upperCaseF(a){
    setTimeout(function(){
        a.value = a.value.toUpperCase();
    }, 1);
    }
</script>

  <script type="text/javascript">

  $(document).ready(function() {
      $('a').click(function() {
      $('input[type="text"]').val('');
      });
  });

  </script>

<script type="text/javascript">

$(document).ready(function() {
    $('.input_numeric').keypress(function(tecla) {
        if(tecla.charCode < 48 || tecla.charCode > 57) return false;
    });
});

</script>


<script type="text/javascript">

    $("#meter_select").select2({
    tags: false,
    width: '100%'
    });
</script>

<script type="text/javascript">

    $("#benefit_select").select2({
    tags: false,
    width: '100%'
    });
</script>

<script type="text/javascript">

    $("#type_select").select2({
    tags: false,
    width: '100%'
    });
</script>

<script type="text/javascript">
  function checkRut(rut) {
    // Despejar Puntos
    var valor = rut.value.replace('.','');
    // Despejar Guión
    valor = valor.replace('-','');

    // Aislar Cuerpo y Dígito Verificador
    cuerpo = valor.slice(0,-1);
    dv = valor.slice(-1).toUpperCase();

    // Formatear RUN
    rut.value = cuerpo + '-'+ dv

    // Si no cumple con el mínimo ej. (n.nnn.nnn)
    if(cuerpo.length < 7) { rut.setCustomValidity("RUT Incompleto"); return false;}

    // Calcular Dígito Verificador
    suma = 0;
    multiplo = 2;

    // Para cada dígito del Cuerpo
    for(i=1;i<=cuerpo.length;i++) {

        // Obtener su Producto con el Múltiplo Correspondiente
        index = multiplo * valor.charAt(cuerpo.length - i);

        // Sumar al Contador General
        suma = suma + index;

        // Consolidar Múltiplo dentro del rango [2,7]
        if(multiplo < 7) { multiplo = multiplo + 1; } else { multiplo = 2; }

    }

    // Calcular Dígito Verificador en base al Módulo 11
    dvEsperado = 11 - (suma % 11);

    // Casos Especiales (0 y K)
    dv = (dv == 'K')?10:dv;
    dv = (dv == 0)?11:dv;

    // Validar que el Cuerpo coincide con su Dígito Verificador
    if(dvEsperado != dv) { rut.setCustomValidity("RUT Inválido"); return false; }

    // Si todo sale bien, eliminar errores (decretar que es válido)
    rut.setCustomValidity('');
}
</script>




  <script>
            $(document).ready(function() {
              $.fn.dataTable.ext.errMode = 'none';
                $('#benefits').DataTable({
                    "order": [0, "asc" ],
                    "dom": 'lBfrtip',
                    "responsive": true,
                    "processing": true,
                    "serverSide": true,
                    "ajax": "{!! route('apiBenefits') !!}",
                    "dom": 'lBfrtip',
                          "buttons": [
                        {
                            "extend":'pdfHtml5',
                            "title":'Listado de subsidios',
                            "titleAttr":'Exportar a pdf',
                            "className":'btn btn-danger ',
                             "text":'<i class="fas fa-file-pdf"></i>',
                                    "exportOptions": {
                                    "columns": [0,1,2,3,4,5,6]
                                    }
                        }, //fin  "extend":'pdf',

                        {
                            "extend":'excelHtml5',
                            "title":'Listado de subsidios : ',
                            "titleAttr":'Exportar a excel',
                            "className":'btn btn-success',
                             "text":'<i class="fas fa-file-excel"></i>',
                                    "exportOptions": {
                                    "columns": [0,1,2,3,4,5,6]
                                    }
                        },//fin  "extend":'excel',

                        {
                            "extend":'print',
                            "text":'<i class="fas fa-print"></i>',
                            "titleAttr":'Imprimir',
                             "className":'btn btn-dark',
                            "title":'Listado de subsidios:',
                                    "exportOptions": {
                                    "columns": [0,1,2,3,4,5,6]
                                }, //fin  "extend":'print',
                        }
                    ],

                    "columns": [

                        // {data: 'id'},
                        {data: 'numero_medidor'},
                        {data: 'type'},
                        // {data: 'nombres'},
                        {data: 'name'},
                         {data: 'monto'},
                        {data: 'meses'},
                        {data: 'saldo_meses'},
                        {data: 'state'},
                        {data: 'action', name: 'action', orderable: false, searchable: false},

                    ],
                    language: {
                    "decimal": "",
                    "emptyTable": "No hay informacion",
                    "info": "Mostrando _START_ a _END_ registros de un total de _TOTAL_ .",
                    "infoEmpty": "No existen registros",
                    "infoFiltered": "(Filtrado de _MAX_ total Registros)",
                    "infoPostFix": "",
                    "thousands": ",",
                    "lengthMenu": "Mostrando  _MENU_ Registros",
                    "loadingRecords": "Cargando...",
                    "processing": "Procesando...",
                    "search": "Buscar:",
                    "zeroRecords": "Sin resultados encontrados",
                        "paginate": {
                        "first": "Primero",
                        "last": "Ultimo",
                        "next": "Siguiente",
                        "previous": "Anterior"
                        }
                    }, // fin language
                });
            });
        </script>







@stop



