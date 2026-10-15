
<!DOCTYPE html>
<html>
<head>
    {{-- <link rel="stylesheet" href="{{ asset('css/theme-print.css') }}">
    <link rel="stylesheet" href="{{asset('vendor/bootstrap5/dist/css/bootstrap.min.css')}}"> --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        /* Font Text Arial */
        body, html, h1, h2, h3, h4, h5, h6, .h1, .h2, .h3, .h4, .h5, .h6, p { font-family: Arial, sans-serif!important; }
        p, tr td { font-size: 12px!important; }
        .table-condensed > thead > tr > th,
        .table-condensed > tbody > tr > th,
        .table-condensed > tfoot > tr > th,
        .table-condensed > thead > tr > td,
        .table-condensed > tbody > tr > td,
        .table-condensed > tfoot > tr > td {
        padding: 2px 5px;
        }
    </style>
</head>
<body>
<div class="container">
    <div id="fila_encabezado" class="row mb-3" style="background-color: #1AB394">
        <div class="col-xs-12">
            <p class="m-0 py-3" style="color: white;"align="center"><b>APR</b>SOFT ©&nbsp;&nbsp;<?php echo date('Y')?></p>
        </div>
    </div>
    <div id="fila_datos_empresa" class="row">
        <div class="col-xs-6">
            <p><strong>Comite De Agua Potable Rural
            Ex. Hacienda Catapilco<br>
            RUT: 74.024.900-2<br>
            Camino int. s/n parcela 29,<br>
            Catapilco, Comuna Zapallar.<br>
            Teléfono: +56 33 2285109</strong>
            </p>
        </div>       
    </div>
     <div id="fila_comprobante" class="row">            
            <h4 class="font-weight-bold text-uppercase mb-2 p-0 text-primary text-left">Comprobante de Pago Nº {{$payment->id}} </h4>
            {{-- <h4 class="font-weight-bold text-uppercase mb-2 p-0 text-primary text-left">Nº {{$payment->id}}</h4>           --}}
        </div>
    <div  id="fila_datos_clientes" class="row">
        <div class="col-xs-6 col-md-6">
            <div class="w-100 py-5 px-5">
                <table class="table table-nopadding table-borderless w-auto">
                    <tbody>
                        <tr>
                            <td><b>Cliente</b></td>
                            <td>{{$payment->customer->fullName}}</td>
                        </tr>
                        <tr>
                            <td><b>Rut</b></td>
                            <td>{{$payment->customer->rol}}</td>
                        </tr>
                        @if (empty($document->customer->giro))
                        @else
                        <tr>
                            <td><b>Giro</b></td>
                            <td>{{$payment->customer->giro}}</td>
                        </tr>
                        @endif
                        @if (empty($payment->documents[0]->meter->direccion_medidor))
                        @else
                        <tr>
                            <td><b>Direccion</b></td>
                            <td>{{$payment->documents[0]->meter->direccion_medidor}}</td>
                        </tr>
                        @endif
                        <tr>
                            <td><b>Medidor</b></td>
                            <td>{{$payment->documents[0]->meter->numero_medidor}}</td>
                        </tr>
                        <tr>
                            <td><strong>Fecha de Pago:</strong></td>
                            <td>{{$payment->fecha}}</td>
                        </tr>
                        <tr>
                            <td> <strong>Forma de pago :</strong></td>
                            <td>{{$payment->forma_pago }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <br>
    <div id="fila_documentos" class="row">
        <table class="table table-hover" id="document">
            <thead>
                <tr>
                    <th>Tipo Documento</th>
                    <th>Fecha Emision</th>
                    <th>Descripcion</th>
                    <th>Folio</th>
                    <th>Valor</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($payment->documents as $document)
                    <tr>
                        <td>{{ $document->typedocument->name }}</td>
                        <td>{{ $document->fecha }}</td>
                    @if(isset($document->reading->mes_cobro))
                        <td>Consumo:{{ $document->reading->mes_cobro }}</td>
                    @else
                        <td></td>
                    @endif
                        <td>{{$document->folio}}</td>
                        <td>$&nbsp;{{ number_format($document->abonos(),0,',','.') }}</td>
                    </tr>
                @endforeach
                @if (is_null($payment->descuento))
                @else
                <tr class="tam-descripcion"> 
                    <td><br>Descuento:</td>
                    <td>{{$payment->detalle}}</td>
                    <td>${{$payment->descuento}}</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
    <br>
    <br>
    <br>
    <br>
    <br>    
    <div id="fila_total" class="row">
        <div class="pull-right">
        <strong>Total Pagado : $&nbsp;{{number_format($payment->monto,0,',','.')}}</strong>
        <br>
    </div>
    <div id="fila_footer" class="row">
        <div class="col-xs-12">
        <hr>
        <p><strong>Observaciones :</strong><i>Este es un comprobante de pago interno del comite de agua potable emitido post pago de boletas anteriormente emitidas, pero no es valido como documento tributario válido ante el SII.
        <br>
        <br>
        ATTE. COMITE DE AGUA POTABLE</i></p>
        </div>
    </div>
</body>
</html>


