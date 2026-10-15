@extends('adminlte::page')

@section('title', 'Clientes | Pagos')

@section('content_header')
    <div class="container">
        <div class="row border-bottom border-success py-4">
            <div  class="col-xs-12 col-md-12">
            <h1 class="display-3 m-0 mb-2 p-0 text-secondary"><strong id="encabezado">Listado de Medidores para Pago</strong></h1>
            </div>
        </div>
    </div>
@stop

@section('content')
@include('flash::message')
<div class="container">
    <div id="tab_medidores_clientes" class="block py-4">
        <nav>
            <div class="nav nav-tabs " id="nav-tab" role="tablist">
            <button class="nav-link active " id="nav-medidores-tab" data-bs-toggle="tab" data-bs-target="#nav-medidores" type="button" role="tab" aria-controls="nav-medidores" aria-selected="true">Medidores</button>
            <button class="nav-link" id="nav-clientes-tab" data-bs-toggle="tab" data-bs-target="#nav-clientes" type="button" role="tab" aria-controls="nav-clientes" aria-selected="false">Clientes</button>
            </div>
        </nav>
    </div>
    <div class="tab-content" id="nav-tabContent">
        <div class="tab-pane fade show active" id="nav-medidores" role="tabpanel" aria-labelledby="nav-medidores-tab">
            <div id="table_medidores" class="table-responsive">
                <table class="table table-hover table-bordered" id="metersPayment">
                    <thead>
                        <tr>
                        <th>Nº Medidor</th>
                        <th>Cliente</th>
                        <th>Acciones</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>

        <div class="tab-pane fade" id="nav-clientes" role="tabpanel" aria-labelledby="nav-clientes-tab">
            <div id="table_clientes" class="table-responsive">
                <table class="table table-hover table-bordered" id="customersPayment">
                    <thead>
                        <tr>
                            <th>Rut</th>
                            <th>Cliente</th>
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
  <script>
    $(document).ready(function() {
        $('#customersPayment').DataTable({

            processing: true,
            serverSide: true,
            responsive: true,
            ajax: "{{route('customers.payment.index')}}",
            // ajax: "/clientes",
            dataType: 'json',
            type: "POST",
            lengthMenu: [[10, 20, 25,-1],[10, 20, 25,"TODOS"]],
            order: [0,"asc" ],
            columns: [
                // {data: 'id'},
                {data: 'rut', width: '10%'},
                // {data: 'numero_medidor',className: 'text-center'},
                {data: 'cliente'},
                {data: 'action', name: 'action', orderable: false, searchable: false,width: '10%',className: 'text-center'},
            ],
        });

        $('#metersPayment').DataTable({

            processing: true,
            serverSide: true,
            responsive: true,
            ajax: "{{route('meters.payment.index')}}",
            dataType: 'json',
            type: "POST",
            lengthMenu: [[10, 20, 25,-1],[10, 20, 25,"TODOS"]],
            order: [0,"asc" ],
            columns: [
                {data: 'numero_medidor',className: 'text-center'},
                {data: 'cliente'},
                {data: 'action', name: 'action', orderable: false, searchable: false,width: '10%',className: 'text-center'},
            ],
        });
    });


    $('#nav-medidores-tab').click(function(){
        $('#encabezado').html('Listado de Medidores para Pago');
     });
    $('#nav-clientes-tab').click(function(){
     $('#encabezado').html('Listado de Clientes para Pago')
    });


  </script>

@stop


