 @extends('adminlte::page')



@section('title', 'Servicios')



@section('content_header')
<div class="container">
  <div class="row py-4 d-block d-md-flex align-items-center border-bottom border-success">
    <div class="col-xs-12 col-md-6">
      <h1 class="display-3 m-0 mb-2 p-0"><strong>Servicios</strong></h1>
    </div>
      <div class="col-xs-12 col-md-6 text-right">
       <a href="{{route('services.create')}}" class="btn btn-success">+ Servicio</a>
    </div>
  </div>
</div>

@stop


@section('content')

<div class="container">
    @include('flash::message')
    <div class="table-responsive">
        <table class="table table-hover  table-bordered" id="services">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Servicio</th>
                    <th>Valor</th>
                    {{-- <th>Iva</th>
                    <th>Total</th> --}}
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
      $('#services').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: "{{route('services.index')}}",
        dataType:'json',
        type: "POST",
        lengthMenu: [[10, 20, 25,-1],[10, 20, 25,"TODOS"]],
        order: [0,"desc" ],
        columns: [
            {data:'id'},
            {data:'nombre'},
            {data:'valor',render: $.fn.dataTable.render.number( '.','.',0, '$' )},
            {data:'action', name: 'action', orderable: false, searchable: false},
        ],
      });
    });


</script>
@stop
