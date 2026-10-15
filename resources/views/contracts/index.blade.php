@extends('adminlte::page')

@section('title', 'Contratos')

@section('content_header')
  <div class="container border-bottom border-success py-3">
    <div class="row">
      <div class="col-xs-12 col-md-6">
        <h1 class="display-3 m-0 mb-2 p-0 text-secondary"><strong>Listado de Contratos</strong></h1>
      </div>
      <div class="col-xs-12 col-md-6">
        <div class="d-flex justify-content-end ">
            <a href="{{route('contracts.create')}}" class="btn btn-success btn-md" data-toggle="tooltip" data-placement="bottom" title="Nuevo Contrato"><i class="fa-solid fa-plus px-2"></i>Contrato</a>
        </div>
      </div>
    </div>
  </div>
@stop

@section('content')
<div class="container">
    @include('flash::message')

    @if (session('mensaje'))
        <div class="alert alert-success">
            {{ session('mensaje') }}
        </div>
    @endif

    <div class="block py-4">
        <nav>
            <div class="nav nav-tabs " id="nav-tab" role="tablist">
                <button class="nav-link active " id="nav-vigente-tab" data-bs-toggle="tab" data-bs-target="#nav-vigente" type="button" role="tab" aria-controls="nav-vigente" aria-selected="true">Vigentes</button>
                <button class="nav-link" id="nav-novigente-tab" data-bs-toggle="tab" data-bs-target="#nav-novigente" type="button" role="tab" aria-controls="nav-novigente" aria-selected="false">Terminados</button>
            </div>
        </nav>
    </div>

    <div class="tab-content" id="nav-tabContent">
      <div class="tab-pane fade show active" id="nav-vigente" role="tabpanel" aria-labelledby="nav-vigente-tab">
        <div class=" table-responsive-sm ">
              <table class="table table-hover table-bordered table-sm " id="contract_vigente">
                <thead>
                  <tr>
                      <th>Nº Contrato</th>
                      <th>Rut</th>
                      <th>Cliente</th>
                      <th>Medidor</th>
                      <th>Direccion Medidor</th>
                      <th>Estado Medidor</th>
                      <th>Estado Contrato</th>
                      <th>Email</th>
                      <th>Fecha Inicio</th>
                      <th>Acciones</th>
                  </tr>
                </thead>
              </table>
        </div>
      </div>
      <div class="tab-pane fade" id="nav-novigente" role="tabpanel" aria-labelledby="nav-novigente-tab">
        <div class=" table-responsive-sm ">
          <table class="table table-hover table-bordered table-sm " id="contract_novigente">
            <thead>
              <tr>
                  <th>Nº Contrato</th>
                  <th>Rut</th>
                  <th>Cliente</th>
                  <th>Medidor</th>
                  <th>Estado Medidor</th>
                  <th>Estado Contrato</th>
                  <th>Email</th>
                  <th>Fecha Inicio</th>
                  <th>Acciones</th>
              </tr>
            </thead>
          </table>
        </div>
      </div>
    </div>
</div>
@stop


@section('js')
  {{-- <script src="{{asset('views/contracts/js/index.js')}}"></script> --}}

<script>
    $(document).ready(function() {

        $('#contract_vigente').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            ajax: "{{route('contracts.index',1)}}",
            dataType: 'json',
            type: "POST",
            lengthMenu: [[10, 20, 25,-1],[10, 20, 25,"TODOS"]],
            order: [0,"desc" ],
            columns: [

                {data: 'numero_contrato',width: '1%',className: 'text-center'},
                {data: 'rut',width: '3%',className: 'text-center'},
                {data: 'cliente', responsivePriority: 1, targets: 2,width: '25%'},
                {data: 'numero_medidor', responsivePriority: 3, targets: 3,width: '1%',className: 'text-center'},
                {data: 'direccion_medidor', responsivePriority: 3, targets: 3,width: '1%',className: 'text-center'},
                {data: 'estado_medidor', responsivePriority: 4, targets: 4,width: '1%',className: 'text-center'},
                {data: 'estado_contrato',width: '1%',className: 'text-center'},
                {data: 'email_cliente',width: '1%',className: 'text-center'},
                {data: 'fecha_incorporacion',width: '10%',className: 'text-center'},
                {data: 'action', responsivePriority: 2, targets: 7, name: 'action', orderable: false, searchable: false,width: '10%',className: 'text-center'},
            ],
        });

        $('#contract_novigente').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            ajax: "{{route('contracts.index',2)}}",
            dataType: 'json',
            type: "POST",
            lengthMenu: [[10, 20, 25,-1],[10, 20, 25,"TODOS"]],
            order: [3,"desc" ],
            columns: [

            {data: 'numero_contrato',width: '1%',className: 'text-center'},
                {data: 'rut',width: '3%',className: 'text-center'},
                {data: 'cliente', responsivePriority: 1, targets: 2,width: '25%'},
                {data: 'numero_medidor', responsivePriority: 3, targets: 3,width: '1%',className: 'text-center'},
                {data: 'estado_medidor', responsivePriority: 4, targets: 4,width: '1%',className: 'text-center'},
                {data: 'estado_contrato',width: '1%',className: 'text-center'},
                {data: 'email_cliente',width: '1%',className: 'text-center'},
                {data: 'fecha_incorporacion',width: '10%',className: 'text-center'},
                {data: 'action', responsivePriority: 2, targets: 7, name: 'action', orderable: false, searchable: false,width: '10%',className: 'text-center'},
            ],
        });

    });
</script>

<script>
    $(function () {
        $('[data-toggle="tooltip"]').tooltip()
        $('[data-toggle="ver"]').tooltip()
    });
</script>

@stop
