<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InicioController extends Controller
{

     public function index() {

		return view('inicio');

		// $curl = curl_init();
		// curl_setopt_array($curl, array(
		// CURLOPT_URL =>"https://dev-api.haulmer.com/v2/dte/document/",
		// CURLOPT_RETURNTRANSFER => true,
		// CURLOPT_ENCODING => '',
		// CURLOPT_MAXREDIRS => 10,
		// CURLOPT_TIMEOUT => 0,
		// CURLOPT_FOLLOWLOCATION => true,
		// CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		// CURLOPT_CUSTOMREQUEST => 'POST',
		// // CURLOPT_POSTFIELDS =>'{"Page":"1","TipoDTE":{"eq":"33"},"FchEmis":{"gte":"2020-05-13"},"RUTEmisor":{"eq":"76430498"}}',
		// // CURLOPT_POSTFIELDS =>'{"Page":"1","TipoDTE":{"eq":"33"},"FchEmis":{"eq":"2020-05-13"}}',
		// // CURLOPT_POSTFIELDS =>'{"Page":"'.$pagina.'","TipoDTE":{"eq":"'.$tipo_documento.'"},"FchEmis":{"gte":"'.$fecha.'"}}',
		// // CURLOPT_POSTFIELDS =>'{"Page":"'.$pagina.'","TipoDTE":{"eq":"'.$tipo_documento.'"}}',
		// // CURLOPT_POSTFIELDS =>'{"Page":"'.$pagina.'","FchEmis":{"gte":"'.$fecha.'"}}',
        // CURLOPT_POSTFIELDS =>'{"Page":"0","FchEmis":{"gte":"2025-05-01"}}',
		// CURLOPT_HTTPHEADER => array(
		// "apikey:928e15a2d14d4a6292345f04960f4bd3",
		// "Content-Type: application/json"
		// ),
		// ));

		// //crear manejo errores

		// $response = curl_exec($curl);
		// $respuesta=json_decode($response);
		// dd($respuesta);
    // }


    // $curl = curl_init();
	// 	$url='https://api.haulmer.com/v2/dte/document/78371600-3/33/322336/json';
	// 	//$url="https://api.haulmer.com/v2/dte/document/76411321-7/33/15835155/json";
	// 	//dd($url);
	// 	// $url="https://dev-api.haulmer.com/v2/dte/document/".$rut."/".$tipo_documento."/".$folio."/".$formato;
	// 	//$url= "https://dev-api.haulmer.com/v2/dte/document/76423895-8/34/396/json";

	// 	curl_setopt_array($curl, array(
    //         CURLOPT_URL => $url,
    //         CURLOPT_RETURNTRANSFER => true,
    //         CURLOPT_ENCODING => "",
    //         CURLOPT_MAXREDIRS => 10,
    //         CURLOPT_TIMEOUT => 0,
    //         CURLOPT_FOLLOWLOCATION => true,
    //         CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    //         CURLOPT_CUSTOMREQUEST => "GET",
    //         CURLOPT_HTTPHEADER => array("apikey:1648a6daf01f462b9c3f63fcd7e4182a"),
	// 	));

	// 	$response = curl_exec($curl);
	// 	$respuesta=json_decode($response);
	// 	dd($respuesta);
	// 	curl_close($curl);
	// 	return $respuesta;
    }
}
