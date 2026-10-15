@extends('adminlte::page')
@section('title', 'Mostrar|Comprobante')

@section('content')
@include('flash::message')
<div class="container">
    <div class="row py-3 ">
        <div class="col-xs-12 col-md-4  text-left">
            <h4><strong> Comprobante de Pago Nº {{$payment->id}}</strong></h4>
        </div>
        <div class="col-xs-12 col-md-8 text-right">
            <a href="{{route('emails.payment.send',$payment->id)}}" class="btn btn-success btn-small" data-toggle="tooltip" data-placement="bottom" title="Envio Email"><i class="fa-solid fa-envelope"></i><div class="px-2"></div></a>
            <a href="{{route('prints.payment.voucher',$payment->id)}}" class="btn btn-primary btn-small" target="_blank"  data-toggle="tooltip" data-placement="bottom" title="Impresion Voucher"><i class="fa-solid fa-print"></i><div class="px-2"></div></a>
            <a href="{{route('prints.payment.document',$payment->id)}}" class="btn btn-primary btn-small" target="_blank"  data-toggle="tooltip" data-placement="bottom" title="Impresion Normal"><i class="fa-solid fa-print"></i><div class="px-2"></div></a>
            <a href="{{route('payments.delete',$payment->id)}}" class="anular_pago btn btn-danger btn-small" data-toggle="tooltip" data-placement="bottom" title="Anular Pago"><i class="fa-solid fa-trash"></i><div class="px-2"></div></a>
        </div>
    </div>
    <hr>
    <div class="row p-3">
        <div class="col-xs-12 col-md-6">
            <div><b>Cliente</b></div>
                <div>{{ $payment->customer->fullName }}</div>
                <div><b>Rut</b></div>
                <div>{{ $payment->customer->rol }}</div>
                @if (empty($document->customer->giro))
                @else
                    <div><b>Giro</b></div>
                    <div>{{ $payment->customer->giro }}</div>
                @endif
                @if (empty($payment->documents[0]->meter->direccion_medidor))
                @else
                    <div><b>Direccion</b></div>
                    <div>{{ $payment->documents[0]->meter->direccion_medidor }}</div>
                @endif

        </div>
        <div class="col-xs-12 col-md-4">
            <div><b>Medidor</b></div>
            <div>{{ $payment->documents[0]->meter->numero_medidor }}</div>
            <div> <strong>Fecha de Pago : </strong> </div>
            <div>{{$payment->fecha }}</div>

            <div> <strong>Forma de pago : </strong> </div>
            <div>{{$payment->forma_pago }}</div>

        </div>
        <div class="col-xs-12 col-md-2">
            <div> <strong>Total</strong> <br></div>
            <div>$&nbsp;{{ number_format($payment->monto,0,',','.') }}</div>
            <div><strong>Descuento </strong> <br></div>
            <div>$&nbsp;{{ number_format($payment->descuento,0,',','.') }}</div>
            <div> <strong>Total a Pagar  </strong> <br></div>
            <div>$&nbsp;{{ number_format($payment->monto-$payment->descuento,0,',','.') }}</div>
        </div>


    </div>
    <div class="row ">
        <table class="table table-hover table-bordered" id="document">
            <thead>
                <tr>
                    <th>Tipo Documento</th>
                    <th>Fecha Emision</th>
                    <th>Descripcion</th>
                    <th>Folio</th>
                    <th>Valor</th>
                    <th>Accion</th>
                </tr>
            </thead>
            <tbody>
            @foreach ($payment->documents as $document)
                <tr>
                    <td>{{ $document->typedocument->name }}</td>
                    <td>{{ $document->fecha }}</td>
                @if(isset($document->reading->mes_cobro))
                <td>Consumo:&nbsp;&nbsp;{{ $document->reading->mes_cobro }}</td>
                @else
                <td></td>
                @endif
                    <td>{{$document->folio}}</td>
                    <td>$&nbsp;{{ number_format($document->abonos(),0,',','.') }}</td>
                    <td><a class="btn btn-primary" href="{{ route('documents.show',$document->id) }}" >Mostrar</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@stop

@section('js')
    <script>
        $(function () {
            $('[data-toggle="tooltip"]').tooltip()

            $('.anular_pago').click(function(e) {


                e.preventDefault();
                Swal.fire({
                    title: 'Desea confirmar la ANULACION DEL PAGO',
                    // text: '{{$document->condicion_documento}}',
                    //  text: ('{{$document->condicion_documento}}'=='PAGADO')?'EL PAGO SERA ANULADO':'',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#5cb85c',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Si, enviar',
                    cancelButtonText:'Cancelar',
                    allowEnterKey:false
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '{{route("payments.delete",$payment->id)}}';
                    }
                })
            });

        });
    </script>
@stop
