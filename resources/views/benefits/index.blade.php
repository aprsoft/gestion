
@extends('adminlte::page')

@section('title', 'Subsidios')

@section('content_header')
    <div class="container">
        <div class="row border-bottom border-success p-4 ">
            <div class="col-xs-12 col-md-6">
                <h1 class="display-3 m-0 mb-2 p-0"><strong>Subsidios</strong></h1>
            </div>
            <div class="col-xs-12 col-md-6 text-right" >
                <a href="{{route('benefits.create')}}" class="btn btn-success"><strong>+</strong> Subsidio</a>
            </div>
        </div>
    </div>
@stop

@section('content')
<div class="container">
    @include('flash::message')
    <div class="table-responsive">
       <table class="table table-hover  table-bordered" id="benefits">
          <thead>
              <tr>
                  <th>Medidor</th>
                  <th>Cliente</th>
                  <th>Condicion</th>
                  {{-- <th>origen</th> --}}
                  {{-- <th>Subsidiado</th> --}}
                  <th>Tipo</th>
                  <th>Monto</th>
                  <th>Meses</th>
                  {{-- <th>Saldo Meses</th>
                  <th>Estado</th> --}}
                  <th>Acciones</th>
              </tr>
          </thead>
      </table>
    </div>
</div>
@stop


@section('js')
  <script>
    $(document).ready(function() {
      $('#benefits').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
         ajax: "{{route('benefits.index')}}",
        dataType: 'json',
        type: "POST",
        lengthMenu: [[10, 20, 25,-1],[10, 20, 25,"TODOS"]],
        order: [0,"asc" ],
        columns: [
            {data: 'numero_medidor'},
            {data: 'cliente'},
            {data: 'condicion_subsidio'},
            {data: 'tipo_subsidio'},
            {data: 'monto',render: $.fn.dataTable.render.number( '.','.',0, '$' )},            
            {data: 'meses'},
            // {data: 'tipo'},
            {data: 'action', name: 'action', orderable: false, searchable: false,className:'text-center'},
        ],
      });
    });
  </script>
@stop



