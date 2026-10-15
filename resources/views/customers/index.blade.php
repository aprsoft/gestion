@extends('adminlte::page')

@section('title', 'Clientes')

@section('content_header')

<div class="container">
  <div class="row border-bottom border-success py-3">
    <div class="col-xs-12 col-md-6">
      <h1 class="display-3 m-0 mb-2 p-0 text-secondary"><strong>Listado de Clientes</strong></h1>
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
  @include('flash::message')
  <div class="container">
    <div class="table-responsive">
      <table class="table table-hover table-bordered" id="customers">
        <thead>
            <tr>
              <th>ID</th>
              <th>Rut</th>
              <th>Cliente</th>
              <th>Tipo</th>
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
            $('#customers').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
                ajax: "{{route('customers.index')}}",
            dataType: 'json',
            type: "POST",
            lengthMenu: [[10, 20, 25,-1],[10, 20, 25,"TODOS"]],
            order: [0,"asc" ],
            columns: [
                {data: 'id',visible: false},
                {data: 'rut', responsivePriority: 1, targets: 0},
                {data: 'cliente', responsivePriority: 2, targets: 1},
                {data: 'tipo'},
                {data: 'action', responsivePriority: 3, targets: 2, name: 'action', orderable: false, searchable: false,className:'text-center'},
            ],
            });
        });
    </script>
@stop


