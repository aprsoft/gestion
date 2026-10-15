
 <!DOCTYPE html>
<html>
    <head>
    {{-- <link rel="stylesheet" href="css/theme-print.css"/> --}}
    {{-- <link rel="stylesheet" href="css/theme-modified.css<?php echo time(); ?>"> --}}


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

    .border-radius {
    background-color: lightblue;
    border-radius: 10px;
    text-align: center;
    height: 20px;
    width: 100px; ;
    }

  .contenedor::after {
    content: "";
    clear: both;
    display: table;
    padding: 20px;
    }

  .box-logo {
    float: left;
    width: 15%;
    margin-top: 20px;

    }
  .box-datos-empresa {
    float: left;
    width:  50%;

    }
  .box-folio {
    float: left;
    width:  30%;
    }

  .box-timbre {
    float: left;
    width:  40%;
    font-size: 8px;
    text-align: center;
    padding: 10px;
    }

  .box-totales {
    float: right;
    width: 25%;
    font-size: 12px;
    padding: 10px;
    }

  .box-valores {
    float: right;
    width: 10%;
    font-size: 12px;
    padding: 10px;
    }

  div.indicador-servicio {
    font-size: 8px;
    text-align: center;
  }

  div.lugar-sii {
    font-size: 13px;
    text-align: center;
  }

  div.referencias {
    font-size: 10px;
    text-align: left;
  }

  div.encabezado-folio {
    font-size: 15px;
    text-align: center;
    border:3px;
    border-style: solid;
    border-color: grey;
    padding: 10px;
  }

  .bitacora{
    padding: 10px;
  }

  .box-detalle-receptor-col1 {
    float: left;
    width: 70%;
    margin-top: 20px;
  }

  .box-detalle-receptor-col2 {
    float: left;
    width: 30%;
    margin-top: 20px;
  }
    </style>

    {{-- <link rel="icon"  type="image/x-icon" href="/imagenes/gota-de-agua.png">
    <link rel="stylesheet" href="css/print/document.css"> --}}

    </head>
    <body>

        <div id="encabezado" class="contenedor">
            <div id="datos_empresa">
                <div id="empresa_logo" class="box-logo">
                    <img src="imagenes/gota-de-agua.png" width="65" height="65">
                </div>
                <div id="empresa_datos" class="box-datos-empresa">
                    <p>
                        <strong>Comite de Agua Potable Rural Ex. Hacienda Catapilco.</strong><br>
                        <b>Giro:</b> Captación, tratamiento y distribución de agua potable.<br>
                        <b>Direccion:</b> Camino int. s/n parcela 29, Catapilco.<br>
                        <b>Comuna:</b> Zapallar.<br>
                        <b>Telefono:</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;+56 33 2285109<br>
                        <b>Whatssapp:</b>&nbsp;+56 933264686<br>
                        <b>Email:</b>a.p.r.catapilco@gmail.com<br>
                        {{-- <b><i class="fa-solid fa-phone"></i></b>+56 33 2285109<br>
                        <b><i class="fa-brands fa-whatsapp"></i></b>+56 33 2285109<br> --}}
                    </p>
                </div>
            </div>
        </div>
        <hr>
        <div class="contenedor" >
            <h2 align="center"><strong>CERTIFICADO  DE   ANTIGÜEDAD</strong></h2>
        </div>
        <div>
            <p align="justify">
                El  Comité  de   Agua  Potable  Rural  de  la  Ex Hacienda  Catapilco,  RUT:   74.024.900-2, camino interior s/n parcela Nº 29
                Catapilco, Comuna  de  Zapallar: Certifica que existe dotación de agua potable, a nombre de
                <strong>{{ $customerMeter->customer->fullName }}</strong>,@if (is_null($customerMeter->meter->rol) )@else con rol <strong>Nº {{$customerMeter->meter->rol  }}</strong>,
                @endif RUT N° <strong>{{ $customerMeter->customer->rut }}</strong>. En la propiedad ubicada en <strong>{{ $customerMeter->meter->direccion_medidor }}</strong>,
                en la Ex Hacienda Catapilco, Comuna de Zapallar. Desde  el  <strong>{{ $customerMeter->fecha_incorporacion }}</strong>  a esta  fecha.
                Se   extiende  el   presente   certificado  a   petición   del    interesado, para los fines que estime convenientes.</p>
        </div>
        <div class="contenedor">
            <p align="left">Obs: La vigencia de este certiicado es de 90 dias a contar de la fecha de emision, segun indica la ley.</p>
        </div>
        <br>
        <br>
        <div id="firma" class="contenedor">
            <p align="center">Luis De la Barra Pérez</p>
            <p align="center">Presidente</p>
        </div>
        <hr>
        <div>
            <p align="right">La Hacienda, Zapallar,<?php echo date('d-m-Y')?></p>
        </div>



    </body>
</html>









