<<!DOCTYPE html>
<html>
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <title></title>
      <link rel="stylesheet" href="">
      <style>
        .contenedor {
            width: 700px;
            height: 400px;
            font-size:25px;
            margin-left: 0px;
            margin-top: 0px;
        }

        th {
          margin-right:10px;
        }

        .tam-descripcion {
          font-size:20px
        }

      </style>
    </head>
    <body>
      <div class="contenedor">

          <div>
              <p>Comite De Agua Potable Rural
              Ex. Hacienda Catapilco<br>
              RUT: 74.024.900-2<br>
              Camino int. s/n parcela 29,<br>
              Catapilco, Comuna Zapallar.<br>
              Teléfono: +56 33 2285109
              </p>
          </div>

          <div>
              <p align= "center"><strong> Comprobante de pago Nº {{ $payment->id }}</strong> </p>
          </div>
          <br>

          <div >
              <table>
                <tbody>
                    <tr>
                      <td><b>Cliente</b></td>
                      <td>{{ $payment->customer->fullName }}</td>
                    </tr>
                    <tr>
                      <td><b>Rut</b></td>
                      <td>{{ $payment->customer->rol }}</td>
                    </tr>
                     @if (empty($document->customer->giro))
                     @else
                      <tr>
                        <td><b>Giro</b></td>
                        <td>{{ $payment->customer->giro }}</td>
                      </tr>
                      @endif
                      @if (empty($payment->documents[0]->meter->direccion_medidor))
                     @else
                      <tr>
                        <td><b>Direccion</b></td>
                        <td>{{ $payment->documents[0]->meter->direccion_medidor }}</td>
                      </tr>
                      @endif
                    <tr>
                      <td><b>Medidor</b></td>
                      <td>{{ $payment->documents[0]->meter->numero_medidor }}</td>
                    </tr>
                    <tr>
                      <td> <b>Fecha de Pago </b> </td>
                      <td>{{$payment->fecha}}</td>
                    </tr>
                        <tr>
                      <td> <strong>Forma de pago  </strong> </td>
                      <td>{{$payment->forma_pago }}</td>
                    </tr>

                  </tbody>
                </table>
          </div>

          <br>


          <div>
              <table width="100%"  cellpadding="1">
                <thead>
                    <tr>
                        <th align= "left">Tipo</th>
                        <th align= "left">Emision</th>
                        <th align= "left">Descripcion</th>
                        <th align= "left">Folio</th>
                        <th align= "left">Valor</th>
                    </tr>
                </thead>

                <tbody>
                  @foreach ($payment->documents as $document)
                    <tr class="tam-descripcion">
                      <td>{{ $document->typedocument->name }}</td>
                      <td>{{ $document->fecha }}</td>
                      @if(isset($document->reading->mes_cobro))
                        <td >Consumo:{{ $document->reading->mes_cobro }}</td>
                      @else
                        <td></td>
                      @endif
                      <td>{{$document->folio}}</td>
                      <td>$&nbsp;{{ number_format($document->abonos(),0,',','.') }}</td>
                    </tr>
                  @endforeach
                </tbody>
                 @if (is_null($payment->descuento))
                  @else
                  <tr class="tam-descripcion"> <td>Descuento:</td><td>{{$payment->detalle}}</td><td>${{$payment->descuento}}</td></tr>
                  @endif

              </table>
          </div>


          <br>

          <div>
              <strong>Total Pagado : $&nbsp;{{ number_format($payment->monto - $payment->descuento,0,',','.') }}</strong>
          </div>

          <br>

          <div>
              <p><strong>Obs:</strong> Este es un comprobante de pago emitido post pago de boletas anteriormente emitidas, pero no es valido como documento tributario válido ante el SII. </p>
          <br>
              <p>Atte. Comite de agua potable rural Ex.Hacienda de Catapilco</p>
          </div>

          <br>

        {{--   <div>
              <p  style="color: black;" align="center"><b>APR</b>SOFT ©&nbsp;&nbsp;<?php echo date('Y')?></p>
          </div> --}}

          <br>
          <br>
       </div>

    </body>
</html>
