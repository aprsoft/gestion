@extends('adminlte::page')

@section('title', 'Documento')

@section('content')
    <div class="container">

        @include('flash::message')
        <div id="fila_botones" class="row py-4 border-bottom border-success">
            <div id="columna_botones1" class="col-xs-12 col-md-8">
            </div>
            <div id="columna_botones2" class="col-xs-12 col-md-4">
                @if ($document->condicion_documento=='MOROSO' || $document->condicion_documento=='PENDIENTE' )
                    <a href="{{route('documents.payment.customer.index',$document->customer->id)}}" class=" btn btn-dark btn-xsmall" data-toggle="tooltip" data-placement="bottom" title="Pagar"><i class="fa-solid fa-sack-dollar"></i></a>
                @endif
                @if ($document->payment->count() > 0)
                    <a href="{{route('paids.show',$document->payment->first()->id)}}" class=" btn btn-secondary btn-xsmall" data-toggle="tooltip" data-placement="bottom" title="Comprobante Pago"><i class="fa-solid fa-ticket"></i></a>
                @endif
                    <a href="{{route('emails.document.send',$document->id)}}" class=" btn btn-success btn-xsmall" data-toggle="tooltip" data-placement="bottom" title="Envio Email"><i class="fa-solid fa-envelope"></i></a>
                    <a href="{{route('prints.document.tax',$document->id)}}" class=" btn btn-primary btn-xsmall" target="_blank"  data-toggle="tooltip" data-placement="bottom" title="Imprimir"><i class="fa-solid fa-print"></i></a>
                @if ($document->typedocument->name == 'NOTA DE CREDITO' || $document->condicion_documento == 'ANULADO' )
                @else
                    <a id="envio_nota_credito" href="{{route('documents.nc.store',$document->id)}}" class=" envio_nota_credito btn btn-danger btn-xsmall" data-toggle="tooltip" data-placement="bottom" title="Emitir N.Credito"><i class="fa-solid fa-file-invoice"></i></a>
                @endif
            </div>
        </div>
        <div id="fila_encabezado" class="row py-4 border-bottom border-success">
            <div id="columna_tipo_folio" class="col-xs-12 col-md-3">{{$document->typedocument->name}} N° :&nbsp;&nbsp;<strong>{{$document->folio}} </strong></div>
                @if ($document->typedocument->name == 'NOTA DE CREDITO')
                    <div id="columna_tipo_folio" class="col-xs-12 col-md-3">Ref :{{$documentoReferencia->typedocument->name}} N° :&nbsp;&nbsp;<strong>{{$documentoReferencia->folio}} </strong></div>
                @endif
            <div id="columna_condicion_documento" class="col-xs-12 col-md-3 text-success">{{$document->condicion_documento}}</div>
            {{-- <div id="columna_botones" class="col-xs-12 col-md-4">
                @if ($document->payment->count() > 0)
                    <a href="{{route('paids.show',$document->payment->first()->id)}}" class=" btn btn-secondary btn-xsmall" data-toggle="tooltip" data-placement="bottom" title="Comprobante Pago"><i class="fa-solid fa-ticket"></i></a>
                @endif
                <a href="{{route('emails.document.send',$document->id)}}" class=" btn btn-success btn-xsmall" data-toggle="tooltip" data-placement="bottom" title="Envio Email"><i class="fa-solid fa-envelope"></i></a>
                <a href="{{route('prints.document.tax',$document->id)}}" class=" btn btn-primary btn-xsmall" target="_blank"  data-toggle="tooltip" data-placement="bottom" title="Imprimir"><i class="fa-solid fa-print"></i></a>
                @if ($document->typedocument->name == 'NOTA DE CREDITO' || $document->condicion_documento == 'ANULADO' )
                @else
                    <a id="envio_nota_credito" href="{{route('documents.nc.store',$document->id)}}" class=" envio_nota_credito btn btn-danger btn-xsmall" data-toggle="tooltip" data-placement="bottom" title="Emitir N.Credito"><i class="fa-solid fa-file-invoice"></i></a>
                @endif
                <form action="{{route('payments.store')}}" id="frm_payment" method="POST" class="m-0 p-0">
                    <input hidden name="document_id" value="{{$document->id}}">
                    <button id="btn_pagar" type="submit" class="btn btn-dark btn-xsmall"><i class="fa-solid fa-sack-dollar"></i></button>
                </form>
            </div> --}}
        </div>
        <div id="fila_fechas_lecturas" class="row py-4 border-bottom border-success">
            <div id="columna_fecha_emision" class="col-xs-12 col-md-3">F.Emision:&nbsp;&nbsp;{{$document->fecha}}&nbsp;&nbsp;</div>
            @if (!is_null($document->reading))
                <div id="columna_fecha_pago" class="col-xs-12 col-md-2">F.Pago:&nbsp;&nbsp;{{(!empty($document->payment->fecha))?$document->payment->fecha:$document->fecha_pago}}</div>
                <div id="columna_lectura_anterior" class="col-xs-12 col-md-2">L. Anterior:&nbsp;&nbsp;{{$document->reading->objLecturaAnteriorMeterId()->lectura}};&nbsp;&nbsp;Mts(2)</div>
                <div id="columna_lectura_actual" class="col-xs-12 col-md-2">L. Actual:&nbsp;&nbsp;{{$document->reading->lectura}}&nbsp;&nbsp;Mts(2)</div>
                <div id="columna_consumo" class="col-xs-12 col-md-2">Consumo:&nbsp;&nbsp;{{$document->reading->lectura-$document->reading->objLecturaAnteriorMeterId()->lectura}}&nbsp;&nbsp;Mts(3)</div>
            @endif

        </div>
        <div id="fila_montos" class="row py-4 border-bottom border-success">
            <div id="columna_total_mes" class="col-xs-12 col-md-2">Total Exento:&nbsp;&nbsp;$&nbsp;{{number_format($document->sumaTotalSinSubsidios(),0,',','.')}}</div>
            @if ($document->typedocument->name == 'BOLETA EXENTA')
                <div id="columna_total_mes" class="col-xs-12 col-md-2">Monto Subsidio:&nbsp;&nbsp;$&nbsp;{{number_format($document->montoSubsidio(),0,',','.')}}</div>
                <div id="columna_total_mes" class="col-xs-12 col-md-2">Cuota Convenio:&nbsp;&nbsp;$&nbsp;{{number_format($document->montoCuotaConvenio(),0,',','.')}}</div>
                <div id="columna_tota_moroso" class="col-xs-12 col-md-2">Total Moroso:&nbsp;&nbsp;$&nbsp;{{number_format($document->meter->saldoPendiente(),0,',','.')}}</div>
            @endif
            @if ($document->typedocument->name == 'BOLETA EXENTA')
                <div id="columna_total_mes" class="col-xs-12 col-md-2"><strong>Total Pagar:&nbsp;&nbsp;$&nbsp;{{number_format($document->sumaTotal()+$document->meter->saldoPendiente(),0,',','.')}}</strong></div>
            @else
                @if (!is_null($document->reading))
                    <div id="columna_total_mes" class="col-xs-12 col-md-2"><strong>Total Pagar:&nbsp;&nbsp;$&nbsp;{{number_format($document->sumaTotal(),0,',','.')}}</strong></div>
                @endif
            @endif
        </div>
        <div id="fila_cuerpo" class="row py-4">
            <div id="columna_datos" class="col-xs-12 col-md-5">
                <div class="d-inline"><strong>Cliente :</strong ></div><div class="text-success d-inline  px-2">{{$document->customer->fullName}}</div>
                <div><strong>Medidor : </strong><div class="d-inline text-success px-2">{{$document->meter->numero_medidor}}</div></div>
                <div><strong>Rut : </strong>{{$document->customer->rol}}</div>
                <div><strong>Direccion Cliente : </strong>{{$document->customer->direccion_cliente}}</div>
                <div><strong>Email Cliente : </strong>{{$document->customer->email_cliente}}</div>
                <div><strong>Telefono Fijo : </strong>{{$document->customer->telefono_fijo}}</strong>{{$document->customer->telefono_movil}}</div>

                <div><strong>Tipo : </strong>{{$document->meter->tipo_medidor}}</div>
                <div><strong>Direccion : </strong>{{$document->meter->direccion_medidor}}</div>
                <div><strong>Email Facturacion : </strong>{{$document->meter->email_medidor}}</div>
            </div>
            <div id="columna_detalle" class="col-xs-12 col-md-7">
                <table class="table table-hover table-bordered"  id="documents">
                    <thead>
                        <tr>
                            <th>Cantidad</th>
                            <th>Valor</th>
                            <th>Detalle</th>
                            <th>Neto</th>
                            <th>Iva</th>
                            <th>Total</th>
                        </tr>
                </table>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script  type="text/javascript">
        $(document).ready(function() {

            $('#documents').DataTable({
                scrollY:        '300px',
                scrollCollapse: true,
                paging:         false,
                processing: true,
                serverSide: true,
                responsive: true,
                dom:'tip',
                ajax:"{{route('documents.show',$document->id)}}",
                dataType: 'json',
                type: "POST",
                lengthMenu: [[10, 20, 25,-1],[10, 20, 25,"TODOS"]],
                order: [0,"desc" ],
                columns: [
                    {data: 'cantidad',className: 'text-center'},
                    {data: 'valor',render: $.fn.dataTable.render.number( '.','.',0, '$' ),className: 'text-center'},
                    {data: 'detalle',width: '80%'},
                    {data: 'neto',render: $.fn.dataTable.render.number( '.','.',0, '$' ),className: 'text-center'},
                    {data: 'iva',render: $.fn.dataTable.render.number( '.','.',0, '$' ),className: 'text-center'},
                    {data: 'total',render: $.fn.dataTable.render.number( '.','.',0, '$' ),className: 'text-center'},
                ],
            });

            $('[data-toggle="tooltip"]').tooltip()
            // $('[data-toggle="ver"]').tooltip()

            $('.envio_nota_credito').click(function(e) {

                // let id=document.getElementById("documentId").value
                e.preventDefault();
                Swal.fire({
                    title: 'Desea confirmar el envio de la NOTA DE CREDITO?',
                    // text: '{{$document->condicion_documento}}',
                    text: ('{{$document->condicion_documento}}'=='PAGADO')?'EL PAGO SERA ANULADO':'',
                    icon: 'warning',
                    showCancelButton: true,
                    // confirmButtonColor: '#3085d6',
                    confirmButtonColor: '#5cb85c',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Si, enviar',
                    cancelButtonText:'Cancelar',
                    allowEnterKey:false
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '{{route("documents.nc.store",$document->id)}}';
                    }
                })
            });
        });

         $('#frm_payment').submit(function(e){
            if ($('.check_montos:checked').length === 0) {
                e.preventDefault();
                Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Debe elegir al menos un documento de pago',
                })
            }
            else{
                var indice_pago = $('#selector_forma_pago').val();
                var metodo_pago = ["EFECTIVO", "TRANSFERENCIA BANCARIA", "CREDITO","CHEQUE","DEPOSITO"];
                e.preventDefault();
                Swal.fire({
                        title: 'Esta seguro que desea Realizar el pago ?',
                        text: "Metodo Pago:"+ metodo_pago[indice_pago - 1],
                        icon: 'warning',
                        showCancelButton: true,
                        cancelButtonText:'Cancelar',
                        confirmButtonColor: '#5cb85c',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Si, Confirmar pago'
                    }).then((result)=>{
                    if (result.value){
                        this.submit()
                    }
                })
            }
        });


    </script>


@stop


