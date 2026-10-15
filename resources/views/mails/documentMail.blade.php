<!DOCTYPE html>
<html>
    <head>
        <!-- <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge"> -->
    </head>
    <body>
        @if(is_null($document->reading))
            <p>El comite de agua potable rural La Hacienda le adjunta  la boleta de servicios folio Nº {{$document->folio}}</p>
        @else
            <p>El comite de agua potable rural La Hacienda le adjunta  la boleta de servicios folio Nº {{$document->folio}} , correspondiente al periodo de {{$document->reading->mes_cobro}}</p>
        @endif

    </body>
</html>
