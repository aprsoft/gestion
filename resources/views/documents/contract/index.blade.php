@extends('adminlte::page')

@section('title','Documentos')

@section('content_header')
  <div class="container py-4">
    <div class="row">
      <div class="col-xs-12 col-md-8">
        <h1 class="display-1 m-0 mb-2 p-0 text-secondary"><strong>Contrato N° {{$customerMeter->id}}</strong></h1>
        <h1 class="display-1 m-0 mb-2 p-0 text-secondary"><strong>Cliente: {{$customerMeter->customer->fullName}}</strong></h1>
        <h1 class="display-1 m-0 mb-2 p-0 text-secondary"><strong>Medidor N°: {{$customerMeter->meter->numero_medidor}}</strong></h1>

      </div>
      <div class="col-xs-12 col-md-4">
        <div class="d-flex justify-content-end ">
            <h1 class="display-3 m-0 mb-2 p-0 text-secondary"><strong>Listado de Documentos</strong></h1>

            {{-- <a href="{{route('contracts.create')}}" class="btn btn-success btn-lg" data-toggle="tooltip" data-placement="bottom" title="Nuevo Contrato"><i class="fa-solid fa-plus px-2"></i><i class="fa-solid fa-file-contract px-4"></i></a> --}}
        </div>
      </div>
    </div>
  </div>
@stop

@section('content')
 @include('flash::message')
  <div class="container">
      <table class="table table-hover table-bordered"  id="documentsContract">
        <thead>
          <tr>
            <th>id</th>
            <th>Medidor</th>
            <th>F. Emision</th>
            <th>Estado</th>
            <th>Detalle</th>
            <th>Folio</th>
            <th>Total</th>
            <th>Acciones</th>
          </tr>
        </thead>
      </table>
  </div>
@stop

@section('js')
  <script>
    $(document).ready(function() {
      $('#documentsContract').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: "{{route('documents.contract.index',$customerMeter->id)}}",
        dataType: 'json',
        type: "POST",
        lengthMenu: [[10, 20, 25,-1],[10, 20, 25,"TODOS"]],
        order: [1,"asc" ],
        columns: [
            {data: 'id'},
            {data: 'numero_medidor'},
            {data: 'fecha_emision'},
            {data: 'estado'},
            {data: 'detalle'},
            {data: 'folio'},
            {data: 'total',render: $.fn.dataTable.render.number( '.','.',0, '$' )},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
      });
    });
  </script>
@endsection
