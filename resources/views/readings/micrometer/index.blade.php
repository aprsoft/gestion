@extends('adminlte::page')

@section('title', 'Documentos')

@section('content_header')

<div class="container">
  <div class="row border-bottom border-success py-3">
    <div class="col-xs-12 col-md-6">
        <h1 class="display-3 m-0 mb-2 p-0 text-secondary"><strong>Listado de Lecturas: Medidor N° {{$meter->numero_medidor}}</strong></h1>
    </div>
    <div class="col-xs-12 col-md-6">
      <div class="d-flex justify-content-end ">
        <a href="#" class="btn btn-success btn-lg" id="btnReinicio" data-id="{{ $meter->id }}"
          data-toggle="tooltip" data-placement="bottom" title="Reinicio Medidor">Reinicio</a>
      </div>
    </div>
  </div>
</div>

@stop

@section('content')
  @include('flash::message')
  <div class="container">
    <div class="table-responsive">
        <table class="table table-hover table-bordered" id="readings">
            <thead>
                <tr>
                  <th>ID</th>
                  <th>Lectura</th>
                  <th>Mes</th>
                  <th>Fecha</th>
                  <th>Estado</th>
                  <th>Condicion</th>
                  {{-- <th>Acciones</th> --}}

                </tr>
            </thead>
        </table>
    </div>
  </div>
@stop

{{-- @section('js')
<script>
    $(document).ready(function() {
        $('#readings').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            ajax:"{{route('readings.micrometer.index',$meter->id)}}",
            dataType:'json',
            type:"POST",
            lengthMenu: [[10, 20, 25,-1],[10, 20, 25,"TODOS"]],
            order:[0,"desc" ],
            columns: [
              {data:'id'},
              {data:'lectura'},
              {data:'mes_cobro'},
              {data:'fecha'},
              {data:'condicion_lectura'},
              {data:'validate'},
              {data:'action', name: 'action', orderable: false, searchable: false},
            ],
        });
    });
</script>
@stop --}}

@section('js')


@section('js')


<script>
$(document).ready(function() {
    const tabla = $('#readings').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: "{{ route('readings.micrometer.index', $meter->id) }}",
        dataType: 'json',
        type: "POST",
        lengthMenu: [[10, 20, 25, -1], [10, 20, 25, "TODOS"]],
        order: [0, "desc"],
        columns: [
            {data:'id'},
            {data:'lectura'},
            {data:'mes_cobro'},
            {data:'fecha'},
            {data:'condicion_lectura'},
            {data:'validate'},
            {data:'action', name: 'action', orderable: false, searchable: false},
        ],
    });

    $('#btnReinicio').on('click', function(e) {
        e.preventDefault();
        const meterId = $(this).data('id');
        const rebootUrl = `/lecturas/${meterId}/reinicio`; // o usa route() si prefieres con Blade
        console.log(meterId);

        Swal.fire({
            title: '¿Reiniciar Medidor?',
            text: "Esta acción creará una nueva lectura en 0.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Sí, reiniciar',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#d33',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                $.get(rebootUrl)
                .done(function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Reiniciado',
                        text: 'El medidor fue reiniciado correctamente.',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    tabla.ajax.reload();
                })
                .fail(function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: xhr.responseJSON?.message || 'No se pudo reiniciar el medidor.',
                    });
                });
            }
        });
    });
});
</script>
@stop

@stop


