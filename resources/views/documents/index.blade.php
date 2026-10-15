@extends('adminlte::page')

@section('title', 'Documentos')

@section('content_header')

<div class="container">
  <div class="row border-bottom border-success py-3">
    <div class="col-xs-12 col-md-10">
      <h1 class="display-3 m-0 mb-2 p-0 text-secondary"><strong>Listado de Documentos</strong></h1>
    </div>
    <div class="col-xs-12 col-md-2">
      {{-- <div class="d-flex justify-content-end "> --}}
        <div class="form-floating ">
        <select class="form-select " id="periodos" aria-label="Floating label select example">
            <option selected>{{$año}}</option>
            @foreach($years as $year)
              <option value="{{$year}}">{{$year}}</option>
            @endforeach
          </select>
          <label for="floatingSelect">Periodo</label>
        </div>
          {{-- <a href="{{route('contracts.create')}}" class="btn btn-success btn-lg" data-toggle="tooltip" data-placement="bottom" title="Nuevo Contrato"><i class="fa-solid fa-plus px-2"></i><i class="fa-solid fa-file-contract px-4"></i></a> --}}
      {{-- </div> --}}
    </div>
  </div>
</div>

@stop


@section('content')

  @include('flash::message')
  <div class="container">
    <table class="table table-hover table-bordered"  id="documents">
      <thead>
        <tr>
          <th>id</th>
          <th>Cliente</th>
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
  </div>
@stop


@section('js')
  <script>
    $(function() {
      $('#documents').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax:"{{route('documents.index',$año)}}",
        dataType: 'json',
        type: "POST",
        lengthMenu: [[10, 20, 25,-1],[10, 20, 25,"TODOS"]],
        order: [0,"desc" ],
        columns: [
            {data: 'id',className: 'text-center'},
            {data: 'cliente'},
            {data: 'numero_medidor',className: 'text-center'},
            {data: 'fecha_emision'},
            {data: 'estado'},
            {data: 'detalle'},
            {data: 'folio'},
            {data: 'total',render: $.fn.dataTable.render.number( '.','.',0, '$' )},
            {data: 'action', name: 'action', orderable: false, searchable: false,className: 'text-center'},
        ],
      });
    });
    // $('#periodos').select2();
    $('#periodos').on('change',function(e){
             var periodos= $("#periodos").val();
             console.log(periodos);
             window.location.href = '/documentos/'+periodos+'/año'
        });

  </script>
@stop


