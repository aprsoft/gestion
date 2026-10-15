
<!DOCTYPE html>
<html>
<head>

{{-- <link rel="stylesheet" href="{{asset('css/theme-print.css')}}"> --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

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

        div.bitacora {

        font-size: 8px;
        text-align: center;
        }

        div.indicador-servicio {

        font-size: 8px;
        text-align: center;
        width: 285px;
        }

        div.lugar-sii {

        font-size: 13px;
        text-align: center;
        width: 285px;
        }

        div.encabezado-folio {

        font-size: 15px;
        width: 285px;
        text-align: center;
        border:4px;
        border-style: solid;
        border-color: grey;
        }
    </style>
</head>
<body>
    <div class="container">
        <div id="fila_datos_empresa" class="row mb-3">
            <div class="col-xs-6 col-md-6 ">
                <img src="imagenes/gota4.png" width="50" height="50">
                <p>
                    <strong>Comite de Agua Potable Rural Ex. Hacienda Catapilco.</strong><br>
                    <b>Giro:</b> Captación, tratamiento y distribución de agua potable.<br>
                    <b>Direccion:</b> Camino int. s/n parcela 29, Catapilco.<br>
                    <b>Comuna:</b> Zapallar.<br>
                    <b>Telefono:</b> +56 33 2285109<br>
                    <b>Email:</b> exhacienda@aprsoft.cl.<br>
                </p>
            </div>
            <div class="col-xs-6 col-md-6 ">
                    <div class=" encabezado-folio">
                        @if ($document->tipo <> 'TRIBUTARIO')
                            <div>{{ $document->typedocument->name }}</div>
                            <div> Nº {{ $document->id }}</div>
                        @else
                            <div>R.U.T : 74.024.900-2</div>
                            <div>{{ $document->typedocument->name }} </div>
                            <div>Nº {{ $document->folio }} </div>
                        @endif
                    </div>
                    <div class="lugar-sii">S.I.I  -  LA LIGUA.</div>
                    <div class= "indicador-servicio">Indicador de Servicio: Boleta de venta y servicios</div>
            </div>
        </div>

        
        <div id="fila_datos_cliente" class="row">
            <div class="col-xs-6 col-md-6">
                <div class="w-100 py-5 px-5">
                    <table class="table table-nopadding table-borderless w-auto" id="">
                        <tbody>
                            <tr>
                                <td><b>Cliente</b></td>
                                <td>{{$document->customer->fullName}}</td>
                            </tr>
                            <tr>
                                <td><b>Rut</b></td>
                                <td>{{$document->customer->rol}}</td>
                            </tr>
                            @if (empty($document->customer->giro))
                            @else
                            <tr>
                                <td><b>Giro</b></td>
                                <td>{{$document->customer->giro}}</td>
                            </tr>
                            @endif
                            @if (empty($document->meter->direccion_medidor))
                            @else
                            <tr>
                                <td><b>Direccion</b></td>
                                <td>{{$document->meter->direccion_medidor}}</td>
                                </tr>
                            @endif
                            <tr>
                                <td><b>Medidor</b></td>
                                <td>{{$document->meter->numero_medidor}}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-xs-6 col-md-6">
                <div class="w-100 py-5 px-5">
                    <table class="table table-nopadding table-borderless w-auto" id="">
                        <tbody>
                            @if(is_null($document->reading))
                            @else
                            <tr>
                                <td><b>L. Anterior</b></td>
                                {{-- <td>{{ $document->reading->objLecturaAnteriorMeterId()->lectura }}</td> --}}
                            </tr>
                            <tr>
                                <td><b>L. Actual</b></td>
                                <td>{{ $document->reading->lectura}}</td>
                            </tr>
                            <tr>
                                <td><b>(M3) Totales</b></td>
                                {{-- <td>{{ $document->reading->lectura - $document->reading->objLecturaAnteriorMeterId()->lectura}}</td> --}}
                            </tr>
                            <tr>
                                <td><b>Consumo</b></td>
                                <td>{{ $document->reading->mes_cobro }}</td>
                            </tr>
                            @endif
                            <tr>
                                <td><b>Fecha. Emision</b></td>
                                <td>{{ $document->created_at->format('d-m- Y')}}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <br>
        <div id="fila_datos_glosa" class="row ">
            <table class="table table-hover" id="document">
                <thead>
                    <tr>
                        <th>Cantidad</th>
                        <th>Detalle</th>
                        <th>Valor</th>
                        <th>Neto</th>
                        <th>Iva</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($document->details as $detail)
                    <tr>
                        <td>&nbsp;{{ number_format($detail->cantidad,0,',','.') }}</td>
                        <td>{{$detail->detalle}}</td>
                        <td>$&nbsp;{{ number_format($detail->valor,0,',','.') }}</td>
                        <td>$&nbsp;{{ number_format($detail->cantidad*$detail->valor,0,',','.') }}</td>
                        <td>0</td>
                        <td>$&nbsp;{{ number_format($detail->cantidad*$detail->valor,0,',','.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div id="fila_totales" class="row ">
            <div class="pull-right">
                <strong>Mes Actual :$&nbsp;{{ number_format($document->sumaTotal() ,0,',','.') }}
                </strong><br>

                {{-- @if($document->meter->latePaymentByMeter()==0 || $document->documentstatu_id != 2 )
                @else
                <strong>Mes Anterior:$&nbsp;{{ number_format($document->meter->latePaymentByMeter(),0,',','.') }}
                </strong><br>
                @endif --}}


                {{-- @if($document->meter->latePaymentByMeter()==0 || $document->documentstatu_id != 2 )
                @else
                <strong>Total a Pagar:$&nbsp;{{ number_format($document->meter->latePaymentByMeter() + $document->sumaTotal(),0,',','.') }}
                </strong><br>
                @endif                         --}}
                </strong>
            </div>
        </div>
        <br>
        <div id="fila_timbre" class="row ">
                @if ($document->typefolio_id == 11)
                @else
                <div class="col-xs-3 ">
                    @if(is_null($document->caf))
                    @elseif($document->caf->id !=1000)
                    <div> <img src="img/timbraje_2.JPG"  width="100" height="100"></div>
                    <div class="bitacora">SII - La Ligua</div>
                    @elseif($document->caf->id ==1000)
                    <div class="centrado">
                        @if (is_null($document->barcode))
                        <img src="data:image/jpeg;base64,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" width="200" height="100" alt="A 50x50 image">
                        </div>
                        <div class="bitacora">Timbraje Electronico</div>
                        <div class="bitacora">Res.{{$document->numero_resolucion  }} de <?php echo date('Y',strtotime($document->fecha_resolucion))  ?></div>
                        <div class="bitacora">Verifique documento: www.sii.cl</div>
                        </div>
                        @else
                        <div>
                        <img src="data:image/jpeg;base64,{{ $document->barcode->pdf }}" width="200" height="100" alt="A 50x50 image">
                        </div>
                        <div class="bitacora">Timbraje Electronico</div>
                        <div class="bitacora">Res.{{$document->numero_resolucion  }} de <?php echo date('Y',strtotime($document->fecha_resolucion))  ?></div>
                        <div class="bitacora">Verifique documento: www.sii.cl</div>
                        </div>
                        @endif
                    @endif
                </div>
                @endif
        </div>
        <div id="fila_observaciones" class="row ">
            <div class="col-xs-12">
                <hr>
                <p><strong>Obs :</strong><i> Este es un documento tributario no es válido como comprobante de pago. Fecha de vencimiento, dia 20 de cada mes.</i></p>
            </div>
    </div>
</body>
</html>


