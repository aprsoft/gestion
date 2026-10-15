@extends('adminlte::page')
@section('title', 'Informe | Cajas')

@section('content_header')
    <div class="container">
        <div class="row border-bottom border-success py-3">
            <div class="col-xs-12 col-md-7">
                <h1 >Informe de caja</h1>
            </div>
            <div class="col-xs-12 col-md-2">
                <div class="form-group">
                    <input  class="form-control" style="line-height: inherit;" type="date"  name="fecha" id="fecha" value={{ $fecha }}>
                </div>
            </div>
            <div class="col-xs-12 col-md-3">
                <a href="#" class="btn btn-success btn-small"><i class="fa-solid fa-envelope"></i></a>
                <a href="#" class="btn btn-dark btn-small "><i class="fa-solid fa-print"></i></a>
            </div>
        </div>
    </div>
@stop

@section('content')
    <div class="container">
        @include('flash::message')
        <div class="row">
            <div class="col-xs-12 col-md-6" >
                <div class="row">
                    <div id="ingresos" class="col-xs-12 col-md-6">
                        <table >
                            <tbody>
                                <h6 class="text-primary">Ingresos</h6>
                                <tr>
                                <td>Total Efectivo</td>
                                <td>$&nbsp;{{ number_format($totalEfectivo,0,',','.') }}</td>
                                </tr>
                                <tr>
                                <td>Total Depositos</td>
                                <td>$&nbsp;{{ number_format($totalDeposito,0,',','.') }}</td>
                                </tr>
                                <tr>
                                <td>Total Cheques</td>
                                <td>$&nbsp;{{ number_format($totalCheque,0,',','.') }}</td>
                                </tr>
                                <tr>
                                <td>Total Transferencias</td>
                                <td>$&nbsp;{{ number_format($totalTransferencia,0,',','.') }}</td>
                                </tr>
                                <tr>
                                <td>Total Tarjetas</td>
                                <td>$&nbsp;{{ number_format($totalTarjetas,0,',','.') }}</td>
                                </tr>
                                <tr>
                                <td><hr>Total Ingresos</td>
                                <td><hr><strong>$&nbsp;{{ number_format($total,0,',','.') }}</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div id="egresos" class="col-xs-12 col-md-6">
                        <table >
                            <tbody>
                                <h6 class="text-primary">Egresos</h6>
                                <tr>
                                <td>Total Efectivo</td>
                                <td>$&nbsp;{{ number_format($egresos_efectivo,0,',','.') }}</td>
                                </tr>
                                <tr>
                                <td>Total Cheques</td>
                                <td>$&nbsp;{{ number_format($egresos_cheque,0,',','.') }}</td>
                                </tr>
                                <tr>
                                <td>Total Transferencias</td>
                                <td>$&nbsp;{{ number_format($egresos_transferencia,0,',','.') }}</td>
                                </tr>
                                <tr>
                                <td> <hr>Total Egresos</td>
                                <td><hr><strong>$&nbsp;{{ number_format($egresos,0,',','.') }}</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-xs-12 col-md-6" >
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
        </div>
    </div>
@stop

@section('js')
    <script>
        $("#fecha").on('change',function () {
        // var fecha = document.getElementById('fecha').value;
        window.location.href = "{{route('cashReport','2025-05-03')}}";

        });
    </script>
@stop
@section('js')
<script>
    $(document).ready(function() {
    $('#payments').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: "{{route('payments.index')}}",
        dataType: 'json',
        type: "POST",
        lengthMenu: [[10, 20, 25,-1],[10, 20, 25,"TODOS"]],
        order: [0,"desc" ],
        dom:'n',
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

