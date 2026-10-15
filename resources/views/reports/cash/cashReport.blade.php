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
                {{-- <a href="#" class="btn btn-success btn-small"><i class="fa-solid fa-envelope"></i></a>
                <a href="#" class="btn btn-dark btn-small "><i class="fa-solid fa-print"></i></a> --}}
            </div>
        </div>
    </div>
@stop

@section('content')
    <div class="container">
        @include('flash::message')
        <div class="row">
            <div id="columna_detalle"class="col-xs-12 col-md-4" >
                <div id="fila_detalle"class="row">
                    <div id="ingresos" class="col-xs-12 col-md-6">
                        <table >
                            <tbody>
                                <h6 class="text-primary">Ingresos</h6>
                                <tr>
                                <td>Efectivo</td>
                                <td>$&nbsp;{{ number_format($totalEfectivo,0,',','.') }}</td>
                                </tr>
                                <tr>
                                <td>Depositos</td>
                                <td>$&nbsp;{{ number_format($totalDeposito,0,',','.') }}</td>
                                </tr>
                                <tr>
                                <td>Cheques</td>
                                <td>$&nbsp;{{ number_format($totalCheque,0,',','.') }}</td>
                                </tr>
                                <tr>
                                <td>Transferencias</td>
                                <td>$&nbsp;{{ number_format($totalTransferencia,0,',','.') }}</td>
                                </tr>
                                <tr>
                                <td>Tarjetas</td>
                                <td>$&nbsp;{{ number_format($totalTarjetas,0,',','.') }}</td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                    <div id="egresos" class="col-xs-12 col-md-6">
                        <table >
                            <tbody>
                                <h6 class="text-primary">Egresos</h6>
                                <tr>
                                <td>Efectivo</td>
                                <td>$&nbsp;{{ number_format($egresos_efectivo,0,',','.') }}</td>
                                </tr>
                                <tr>
                                <td>Cheques</td>
                                <td>$&nbsp;{{ number_format($egresos_cheque,0,',','.') }}</td>
                                </tr>
                                <tr>
                                <td>Transferencias</td>
                                <td>$&nbsp;{{ number_format($egresos_transferencia,0,',','.') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div id="fila_totales" class="row">
                    <div id="col_total_ingresos" class="col-xs-12 col-md-6">
                        <table>
                            <tbody>
                                <tr>
                                    <td><hr>Total Ingresos</td>
                                    <td><hr><strong>$&nbsp;{{ number_format($total,0,',','.') }}</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div id="col_total_ingresos" class="col-xs-12 col-md-6">
                        <table>
                            <tbody>
                                <tr>
                                    <td><hr>Total Egresos</td>
                                    <td><hr><strong>$&nbsp;{{ number_format($egresos,0,',','.') }}</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div id="columna_datatable" class="col-xs-12 col-md-8" >
                <div class="table-responsive">
                    <table class="table table-hover table-bordered" id="payments">
                        <thead>
                            <tr>
                                {{-- <th>Cliente</th> --}}
                                <th>Nº</th>
                                <th>Cliente</th>
                                <th>Tipo</th>
                                <th>Fecha</th>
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
             var fecha= $("#fecha").val();
             console.log(fecha);
             window.location.href = '/informe/'+fecha+'/caja'
        });


        $(document).ready(function() {
            $('#payments').DataTable({
                scrollY: '300px',
                scrollCollapse: true,
                paging: false,
                processing: true,
                serverSide: true,
                responsive: true,
                dom: "tip",
                ajax: "{{route('paids.day.index',$fecha)}}",
                dataType: 'json',
                type: "POST",
                lengthMenu: [[10, 20, 25,-1],[10, 20, 25,"TODOS"]],
                order: [0,"desc" ],
                columns: [
                    {data: 'id',className: 'text-center'},
                    {data: 'cliente',className: 'text-start'},
                    {data: 'forma_pago',className: 'text-start'},
                    {data: 'fecha',className: 'text-start'},
                    {data: 'monto',render: $.fn.dataTable.render.number( '.','.',0, '$' ),className: 'text-center'},
                    {data: 'action', name: 'action', orderable: false, searchable: false,width: '10%',className: 'text-center' },
                ],
            });
        });
    </script>
@stop

