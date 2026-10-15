<?php

/*
APIKEY (PRODUCCION)
$curlopt_url = 'https://api.haulmer.com/v2/dte/document';
apikey:1648a6daf01f462b9c3f63fcd7e4182a

APIKEY (DESARROLLO)
$curlopt_url = 'https://dev-api.haulmer.com/v2/dte/document';
apikey:928e15a2d14d4a6292345f04960f4bd3
*/

if (env('APP_DEBUG')) {

    // Desarrollo
    return [

        'curlopt_url'=> 'https://dev-api.haulmer.com/v2/dte/document',
        'curlopt_url_document_received' => 'https://dev-api.haulmer.com/v2/dte/document/received',
        'curlopt_url_document_detail' =>'https://dev-api.haulmer.com/v2/dte/document/',
        'apikey'=>'apikey:928e15a2d14d4a6292345f04960f4bd3',
        'RUTEmisor'=>'76795561-8',
        'RznSocEmisor'=>'HAULMER SPA',
        'Acteco'=>479100,
        'CdgSIISucur'=>'81303347',
        'DirOrigen'=>'Camino int. s/n parcela 29,Catapilco',
        'CmnaOrigen'=>'Zapallar',
        'GiroEmisor'=>'Captación, tratamiento y distribución de agua',
        'Contacto'=>'',
        'CmnaRecep'=>'Zapallar',
        'barcode'=>'aprsoftc_timbres_desarrollo',
    ];
}
else {
    // Produccion
    return [

        'curlopt_url'=>'https://api.haulmer.com/v2/dte/document',
        'curlopt_url_document_received'=>'https://api.haulmer.com/v2/dte/document/received',
        'curlopt_url_document_detail'=>'https://api.haulmer.com/v2/dte/document/',
        'apikey'=>'apikey:1648a6daf01f462b9c3f63fcd7e4182a',
        'RUTEmisor'=>'74024900-2',
        'RznSocEmisor'=>'COMITE DE AGUA POTABLE RURAL EX HACIENDA DE CATAPILCO',
        'CdgSIISucur'=>'',
        'Acteco'=>'360000',
        'DirOrigen'=>'Camino int. s/n parcela 29 Catapilco',
        'CmnaOrigen'=>'Zapallar',
        'GiroEmisor'=>'Captación tratamiento y distribución de agua',
        'CmnaRecep'=>'Zapallar',
        'Contacto'=>'',
        'barcode'=>'aprsoftc_timbres_produccion',

    // 'curlopt_url'=>env('curlopt_url'),
    // 'curlopt_url_document_received' =>env('curlopt_url_document_received'),
    // 'curlopt_url_document_detail' =>env('curlopt_url_document_detail'),
    // 'apikey'=>env('apikey'),
    // 'RUTEmisor'=>env('RUTEmisor'),
    // 'RznSocEmisor'=>env('RznSocEmisor'),
    // 'Acteco'=>env('Acteco'),
    // 'CdgSIISucur'=>env('CdgSIISucur'),
    // 'DirOrigen'=>env('DirOrigen'),
    // 'CmnaOrigen'=>env('CmnaOrigen'),
    // 'GiroEmisor'=>env('GiroEmisor'),
    // 'Contacto'=>env('Contacto'),
    // 'CmnaRecep'=>env('CmnaRecep')
    ];
}




