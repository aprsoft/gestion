@extends('adminlte::page')

@section('title', 'Documentos - Cliente')

@section('content_header')
  <div class="container ">
    <div class="row border-bottom border-success py-4">
      <div class="col-xs-12 col-md-6">
        <h1 class="display-3 m-0 mb-2 p-0 text-secondary"><strong>Listado de Documentos</strong></h1>
        <h1 class="display-3 m-0 mb-2 p-0 text-secondary"><strong>{{$customer->fullName}}</strong></h1>
    </div>
      <div class="col-xs-12 col-md-6">
        <div class="d-flex justify-content-end ">
            <a href="{{route('documents.customer.create',$customer->id)}}" class="btn btn-success"> <strong>+</strong> Documento</a>
        </div>
      </div>
    </div>
  </div>
@stop

@section('content')

  <div class="container">
    @include('flash::message')
      <table class="table table-hover table-bordered"  id="documentsCustomer">
        <thead>
          <tr>
            <th>id</th>
            <th>Medidor</th>
            <th>F. Emision</th>
            <th>Estado</th>
            <th>Detalle</th>
            <th>Folio</th>
            <th>Nº Comprobante</th>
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
      $('#documentsCustomer').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: "{{route('documents.customer.index',$customer->id)}}",
        dataType: 'json',
        type: "POST",
        lengthMenu: [[10, 20, 25,-1],[10, 20, 25,"TODOS"]],
        order: [0,"desc" ],
        columns: [
            {data: 'id'},
            {data: 'numero_medidor',className:'text-center'},
            {data: 'fecha_emision',className:'text-center'},
            {data: 'estado',className:'text-center'},
            {data: 'detalle'},
            {data: 'folio'},
            {data: 'comprobante','name':'comprobante',className:'text-center',
                fnCreatedCell: function (nTd, sData, oData, iRow, iCol) {
                    if(oData.comprobante) {
                    $(nTd).html("<a class='text-success' href='/pagados/"+oData.comprobante+"/mostrar'>"+oData.comprobante+"</a>");
                    }
                }
            },
            {data: 'total',render: $.fn.dataTable.render.number( '.','.',0, '$' ),className:'text-start'},
            {data: 'action', name: 'action', orderable: false, searchable: false,className:'text-center'},
        ],
      });
    });
  </script>
@endsection
