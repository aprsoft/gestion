@extends('adminlte::page')
@section('title', 'Comprobantes de pago')

@section('content_header')
    <div class="container border-bottom border-success py-3">
        <h3>Comprobantes de pago </h3>
    </div>
@stop

@section('content')
    <div class="container">
        @include('flash::message')

        <div class="table-responsive">
            <table class="table table-hover  table-bordered" id="payments">

                <thead>
                    <tr>
                        {{-- <th>Cliente</th> --}}
                        <th>Nº Comprobante</th>
                        <th>Cliente</th>
                        <th>Forma Pago</th>
                        <th>Fecha Pago</th>
                        <th>Monto</th>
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
        $('#payments').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            ajax: "{{route('paids.day.index',$fecha)}}",
            dataType: 'json',
            type: "POST",
            lengthMenu: [[10, 20, 25,-1],[10, 20, 25,"TODOS"]],
            order: [0,"desc" ],
            columns: [
                {data: 'id'},
                {data: 'cliente'},
                {data: 'forma_pago'},
                {data: 'fecha'},
                {data:'monto',render: $.fn.dataTable.render.number( '.','.',0, '$' )},
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ],
        });
        });
    </script>
  @stop





