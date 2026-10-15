@extends('adminlte::page')

@section('title', 'Proveedores')

@section('content_header')

<div class="container">
  <div class="row border-bottom border-success py-4">
    <div class="col-xs-12 col-md-6">
      <h1 class="display-3 m-0 mb-2 p-0 text-secondary"><strong>Listado de Proveedores</strong></h1>
    </div>
    <div class="col-xs-12 col-md-6">
      <div class="d-flex justify-content-end ">
          <a href="{{route('suppliers.create')}}" class="btn btn-success btn-lg" data-toggle="tooltip" data-placement="bottom" title="Nuevo Proveedor"><i class="fa-solid fa-plus px-2"></i>Proveedor</a>
      </div>
    </div>
  </div>
</div>

@stop


@section('content')
 
<div class="container">
  @include('flash::message')
    <div class="table-responsive">
      <table class="table table-hover table-bordered" id="suppliers">
        <thead>
            <tr>
              <th>ID</th>
              <th>Rut</th>
              <th>Proveedor</th>              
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
            $('#suppliers').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
                ajax: "{{route('suppliers.index')}}",
            dataType: 'json',
            type: "POST",
            lengthMenu: [[10, 20, 25,-1],[10, 20, 25,"TODOS"]],
            order: [0,"asc" ],
            columns: [
                {data: 'id',visible: false},
                {data: 'rut', responsivePriority: 1, targets: 0},
                {data: 'proveedor', responsivePriority: 2, targets: 1},                
                {data: 'action', responsivePriority: 3, targets: 2, name: 'action', orderable: false, searchable: false,className:'text-center',width:'30%'},
            ],
            });
        });
    </script>
@stop


