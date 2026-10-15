<!DOCTYPE html>
<html lang="en">

<head>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'PT Sans', sans-serif;
        }

        @page {
            size: 2.8in 11in;
            margin-top: 0cm;
            margin-left: 0cm;
            margin-right: 0cm;
        }

        table {
            width: 100%;
        }

        tr {
            width: 100%;
        }

        h1 {
            text-align: center;
            vertical-align: middle;
        }

        #logo {
            width: 60%;
            text-align: center;
            -webkit-align-content: center;
            align-content: center;
            padding: 5px;
            margin: 2px;
            display: block;
            margin: 0 auto;
        }

        header {
            width: 100%;
            text-align: center;
            -webkit-align-content: center;
            align-content: center;
            vertical-align: middle;
        }

        .items thead {
            text-align: center;
        }

        .center-align {
            text-align: center;
        }

        .bill-details td {
            font-size: 12px;
        }

        .receipt {
            font-size: medium;
        }

        .items .heading {
            font-size: 12.5px;
            text-transform: uppercase;
            border-top:1px solid black;
            margin-bottom: 4px;
            border-bottom: 1px solid black;
            vertical-align: middle;
        }

        .items thead tr th:first-child,
        .items tbody tr td:first-child {
            width: 47%;
            min-width: 47%;
            max-width: 47%;
            word-break: break-all;
            text-align: left;
        }

        .items td {
            font-size: 10px;
            text-align: left;
            vertical-align: bottom;
            width: auto;
        }

        .price::before {
             content: "\20B9";
            font-family: Arial;
            text-align: right;
        }

        .sum-up {
            text-align: right !important;
        }
        .total {
            font-size: 13px;
            border-top:1px dashed black !important;
            border-bottom:1px dashed black !important;
        }
        .total.text, .total.price {
            text-align: right;
        }
        .total.price::before {
            content: "\20B9";
        }
        .line {
            border-top:1px solid black !important;
        }
        .heading.rate {
            width: 20%;
        }
        .heading.amount {
            width: 25%;
        }
        .heading.qty {
            width: 5%
        }
        p {
            padding: 1px;
            margin: 0;
            font-size: 8;
            padding: 10px;
            text-align: center;
        }
        section, footer {
            font-size: 12px;
        }

        th  {
            font-size: 10px;
        }




    </style>
</head>

<body  target>
    <header>
        {{-- <div id="logo" class="media" data-src="gota-de-agua.png" href="imagenes/gota-de-agua.png"></div> --}}
        <img src="imagenes/gota-de-agua.png"  alt="Italian Trulli" width="65" height="65" style="padding: 30px;">
    </header>


    <p><b>Comprobante de pago Nº {{ $payment->id }}</p>
    <p><b>Comite De Agua Potable Rural
        Ex. Hacienda Catapilco</b><br>
        RUT: 74.024.900-2<br>
        Camino int. s/n parcela 29,<br>
        Catapilco, Zapallar.<br>
        Teléfono: +56 33 2285109<br>
        Whatssap: +56 933264686
        <b></p>

    <table class="bill-details" style="padding: 20px;">
        <tbody>
            <tr>
                <td style="font-size: 10px;">Cliente : <span>{{ $payment->customer->fullName }}</span></td>
            </tr>
            {{-- <tr>
                <td style="font-size: 10px;">Medidor: <span>{{ $payment->documents[0]->meter->numero_medidor }}</span></td>
            </tr> --}}
            <tr>
                <td style="font-size: 10px;">Fecha Pago: <span>{{$payment->fecha}}</span></td>
            </tr>
            <tr>
                <td style="font-size: 10px;">Forma Pago: <span>{{$payment->forma_pago}}</span></td>
            </tr>
            <tr>
                <td style="font-size: 10px;">Monto: $ &nbsp;<span>{{number_format($payment->monto,0,',','.')}}</span></td>
            </tr>
            <tr>
                <td style="font-size: 10px;">Descuento: $ &nbsp;<span>{{number_format($payment->descuento,0,',','.')}}</span></td>
            </tr>
            <tr>
                <td style="font-size: 10px;">Total a Pagar: $ &nbsp;<span>{{number_format($payment->monto-$payment->descuento,0,',','.')}}</span></td>
            </tr>
            <br>
            <hr>
            <tr>
                <th class="center-align" colspan="2"><span class="receipt">Detalle</span></th>
            </tr>
        </tbody>
    </table>

    <table class="items" style="padding: 20px;">
        <thead>
            <tr>
                <th>Tipo</th>
                <th>Emision</th>
                <th>Medidor</th>
                <th>descr</th>
                <th>Folio</th>
                <th>Valor</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($payment->documents as $document)
              <tr class="tam-descripcion">
                <td style="font-size: 10px;">{{ $document->typedocument->abrev }}</td>
                <td style="font-size: 10px;">{{ $document->fecha }}</td>
                <td style="font-size: 10px;">{{ $document->meter->numero_medidor }}</td>
                @if(isset($document->reading->mes_cobro))
                  <td style="font-size: 10px;">{{ $document->reading->mes_cobro }}</td>
                @else
                  <td></td>
                @endif
                <td style="font-size: 10px;">{{$document->folio}}</td>
                <td style="font-size: 10px;">$&nbsp;{{ number_format($document->abonos(),0,',','.') }}</td>
              </tr>
            @endforeach
          </tbody>
    </table>
    {{-- <section>
        <p>
            Paid by : <span>CASH</span>
        </p>
        <p style="text-align:center">
            Thank you for your visit!
        </p>
    </section> --}}
    <footer style="text-align:center">
        <p>www.aprsoft.cl</p>
    </footer>

</body>
</html>
