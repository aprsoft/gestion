<?php

 namespace App\Traits;

 use App\Models\ResponseDte;
 use App\Models\Document;
 use App\Models\Barcode;
 use Illuminate\Support\Facades\DB;

 trait TransaccionesDte
 {

	public static function envioDatosApi($objDocument) {

        // Emisor
            DB::statement(DB::raw('set @row1:=0'));
            DB::statement(DB::raw('set @row2:=0'));
            DB::statement(DB::raw('set @fila1:=0'));
            DB::statement(DB::raw('set @fila2:=0'));
            DB::statement(DB::raw('set @fila3:=0'));

            $TipoDTE=$objDocument->typedocument->codigo;
            $IndServicio=3;
            $fecha_emision=$objDocument->fecha;
            $curlopt_url=config('aprsoft.curlopt_url');
            $curlopt_url_document_received=config('aprsoft.curlopt_url_document_received');
            $curlopt_url_document_detail=config('aprsoft.curlopt_url_document_detail');
            $RUTEmisor=config('aprsoft.RUTEmisor');
            $RznSocEmisor=config('aprsoft.RznSocEmisor');
            $Acteco=config('aprsoft.Acteco');
            $apikey=config('aprsoft.apikey');
            $CdgSIISucur=config('aprsoft.CdgSIISucur');
            $DirOrigen=config('aprsoft.DirOrigen');
            $CmnaOrigen=config('aprsoft.CmnaOrigen');
            $GiroEmisor=config('aprsoft.GiroEmisor');
            $Contacto=config('aprsoft.Contacto');

    

		// Receptor
            $RUTRecep=$objDocument->customer->rut;
            $RznSocRecep=$objDocument->customer->fullName;
            $GiroRecep='';
            // $DirRecep=is_null($objDocument->meter)?$objDocument->customer->datos()->direccion:$objDocument->meter->datos()->direccion;
            $DirRecep=$objDocument->meter->direccion_medidor;
            $CmnaRecep=config('aprsoft.CmnaRecep');            

            

            if ($objDocument->reading && $objDocument->meter) {

                $lecturaActual      = $objDocument->meter->objUltimaLectura()->lectura;
                $lecturAnterior     = $objDocument->meter->objPenultimaLectura()->lectura;
                $infoLecturas       = 'Lectura Actual: '.$lecturaActual.' - Lectura Anterior : '.$lecturAnterior;
                $infoMedidor        = 'Medidor N° : '.$objDocument->meter->numero_medidor;  
                $infoCustomDocument = $infoMedidor.' | '.$infoLecturas;                

            }elseif ($objDocument->meter) {
                $infoCustomDocument = 'Medidor N° : '.$objDocument->meter->numero_medidor;  

            }else {

                 $infoCustomDocument = "";
            }           

            

            // dd($infoConsumo);

		// Detalle de servicios (detalles)

            $detServicios = $objDocument->details()
                ->whereNotIn('details.service_id',[11])
                ->where('details.estado_detalle', 1)
                ->select(
                    DB::raw('@row1:=@row1+1 as NroLinDet, 1 as IndExe'),
                    'details.detalle as NmbItem',
                    'details.cantidad as QtyItem',
                    DB::raw('ABS(details.valor) as PrcItem'),
                    DB::raw('ABS(details.valor * details.cantidad) as MontoItem')
                )
                ->get()
                ->toArray();

                  // dd($detServicios);

		// Descuentos y recargos globales (DscRcgGlobal[])

            $detDesc = $objDocument->details()
                ->Where('details.service_id',10)
                ->where('details.estado_detalle', 1)
                ->select(
                    DB::raw('@fila1:=@fila1+1 as NroLinDR'),
                    DB::raw('"D" as TpoMov'),
                    DB::raw('"$" as TpoValor'),
                    DB::raw('ABS(details.valor) as ValorDR'),
                    DB::raw('1 as IndExeDR')
                )
                ->get()
                ->toArray();

            $totalDescuento = (collect($detDesc)->sum('ValorDR')?? 0);


        // dd($totalDescuento);
        // dd($detDesc);

		//Subtotales informativos

        
            $detSubtotInf=$objDocument->details()
                ->WhereIn('details.service_id',[11])
                ->where('details.estado_detalle',1)
                // ->select(DB::raw('@fila3:=@fila3+1 as NroSTI,details.detalle as GlosaSTI,(details.valor) as ValSubtotSTI'))
                ->select(DB::raw('@fila3:=@fila3+1 as NroSTI,details.detalle as GlosaSTI'))
                ->first();
           

            if  (isset($detSubtotInf)){             
                 $detSubtotInf = $detSubtotInf->getAttributes();
            }else {
                  $detSubtotInf = [];
            }

          

            


		// Totales            

            $sumaTotalSinSubsidios = $objDocument->sumaTotalSinSubsidios();
            $MntExe=$sumaTotalSinSubsidios;
            $MntTotal=$sumaTotalSinSubsidios;
            $TotalPeriodo=$sumaTotalSinSubsidios;
            $MntNeto=$objDocument->sumaNetoSinSubsidios();
            $VlrTotal=$sumaTotalSinSubsidios;
           
            $IVA=0;
            $TasaIVA=0;
            $MntTotalCliente=$objDocument->sumaTotal();

            // $subTotalSubsidio = $detSubtotInf->SubTotExeSTI;
            //dd($subTotalSubsidio);

            $saldoAnterior = (int)$objDocument->meter?->saldoPendiente() ?? 0;
            
            $VlrPagar = $VlrTotal + $saldoAnterior - $totalDescuento;
                        // $VlrPagar = $VlrTotal + $saldoAnterior - $totalDescuento;

            $email = $objDocument->customer->email_cliente?? '';
            //dd(json_encode($email));

  

        // Crear json del DTE
            switch ($objDocument->typedocument->codigo) {

                // BOLETA EXENTA ELECTRONICA
                    case 41:

                        $array = [
                            "response" => ["PDF","TIMBRE","FOLIO","RESOLUCION"],
                            "dte" => [
                                "Encabezado" => [
                                    "IdDoc" => [
                                        "TipoDTE" => $TipoDTE,
                                        "Folio" => 0,
                                        "FchEmis" => $fecha_emision,
                                        "IndServicio" => $IndServicio
                                    ],
                                    "Emisor" => [
                                        "RUTEmisor" => $RUTEmisor,
                                        "RznSocEmisor" => $RznSocEmisor,
                                        "GiroEmisor" => $GiroEmisor,
                                        "CdgSIISucur" => $CdgSIISucur,
                                        "DirOrigen" => $DirOrigen,
                                        "CmnaOrigen" => $CmnaOrigen
                                    ],
                                    "Receptor" => [
                                        "RUTRecep" => $RUTRecep,
                                        "RznSocRecep" => $RznSocRecep,
                                        "DirRecep" => $DirRecep
                                    ],
                                    "Totales" => [
                                        "MntExe" => $MntExe?? 0,
                                        "MntTotal" => $MntTotal?? 0,
                                        "TotalPeriodo" => $TotalPeriodo ?? 0,
                                        "SaldoAnterior" => $saldoAnterior ?? 0,
                                        "VlrPagar" => $VlrPagar ?? 0
                                    ]
                                ],
                                "Detalle" => $detServicios,
                                "SubTotInfo" => $detSubtotInf,
                                "DscRcgGlobal" => $detDesc
                            ],
                            "sendEmail" => [
                                "to" => $email,
                                "BCC" => "respaldoaprhacienda@gmail.com,boletas.lahacienda@aprsoft.cl"
                            ],
                            "custom"=> [
                                "informationNote" => $infoCustomDocument,                                                           

                            ]
                        ];

                         //dd($array);

                        $dte = json_encode($array, JSON_UNESCAPED_UNICODE);

                    break;

                // NOTA DE CREDITO EXENTA ELECTRONICA

                    case 61:

                        // REFERENCIAS (Referencia)
                        // CodRef
                        // 1.- ANULA DOCUMENTO DE REFERENCIA
                        // 2.- CORRIGE TEXTO DOCUMENTO DE REFERENCIA
                        // 3.- CORRIGE MONTOS

                        if (isset($objDocument->parent_id)) {
                            $objSummarieDocumentParent=Document::find($objDocument->parent_id);
                            $TpoDocRef=$objSummarieDocumentParent->typedocument->codigo;
                            $FolioRef=$objSummarieDocumentParent->folio;
                            $FchRef=$objSummarieDocumentParent->fecha;
                            $CodRef=$objDocument->CodRef;
                        }

                        // $dte='{
                        //     "response":["TIMBRE","FOLIO","RESOLUCION"],
                        //     "dte":{
                        //     "Encabezado":{
                        //         "IdDoc":{"TipoDTE":'.$TipoDTE.',"Folio":0,"FchEmis":"'.date('Y-m-d').'","TpoTranVenta":"1","FmaPago":"2"},
                        //         "Emisor":{"RUTEmisor":"'.$RUTEmisor.'","RznSoc":"'.$RznSocEmisor.'","GiroEmis":"'.$GiroEmisor.'","Acteco":"'.$Acteco.'","DirOrigen":"'.$DirOrigen.'","CmnaOrigen":"'.$CmnaOrigen.'","Telefono":"00"},
                        //         "Receptor":{"RUTRecep":"'.$RUTRecep.'","RznSocRecep":"'.$RznSocRecep.'","GiroRecep":"'.$GiroRecep.'","Contacto":"'.$Contacto.'","DirRecep":"'.$DirRecep.'","CmnaRecep":"'.$CmnaRecep.'"},
                        //         "Totales":{"MntExe":'.$MntExe.',"MntTotal":'.$MntTotal.',"MontoPeriodo":'.$TotalPeriodo.',"VlrPagar":'.$VlrPagar.'}
                        //         },
                        //     "Detalle":'.json_encode($detServicios).',
                        //     "DscRcgGlobal":'.json_encode($detDesc).',
                        //     "Referencia":[{"NroLinRef":1,"TpoDocRef":'.$TpoDocRef.',"FolioRef":'.$FolioRef.',"FchRef":"'.$FchRef.'","CodRef":'.$CodRef.'}]}
                        //     }';


                        $array = [
                            "response" => ["TIMBRE","FOLIO","RESOLUCION"],
                            "dte" => [
                                "Encabezado" => [
                                    "IdDoc" => [
                                        "TipoDTE" => $TipoDTE,
                                        "Folio" => 0,
                                        "FchEmis" => date('Y-m-d'),
                                        "TpoTranVenta" => "1",
                                        "FmaPago" => "2"
                                    ],

                                    "Emisor" => [
                                        "RUTEmisor" => $RUTEmisor,
                                        "RznSoc" => $RznSocEmisor,
                                        "GiroEmis" => $GiroEmisor,
                                        "Acteco" => $Acteco,
                                        "DirOrigen" => $DirOrigen,
                                        "CmnaOrigen" => $CmnaOrigen,
                                        "Telefono" => "00"
                                    ],

                                    "Receptor" => [
                                        "RUTRecep" => $RUTRecep,
                                        "RznSocRecep" => $RznSocRecep,
                                        "GiroRecep" => $GiroRecep,
                                        "Contacto" => $Contacto,
                                        "DirRecep" => $DirRecep,
                                        "CmnaRecep" => $CmnaRecep
                                    ],

                                    "Totales" => [
                                        "MntExe" => $MntExe ?? 0,
                                        "MntTotal" => $MntTotal ?? 0,
                                        "MontoPeriodo" => $TotalPeriodo ?? 0,
                                        // "VlrPagar" => $VlrPagar ?? 0
                                    ]
                                ],

                                "Detalle" => $detServicios,
                                // "DscRcgGlobal" => $detDesc,

                                "Referencia" => [
                                    [
                                        "NroLinRef" => 1,
                                        "TpoDocRef" => $TpoDocRef,
                                        "FolioRef" => $FolioRef,
                                        "FchRef" => $FchRef,
                                        "CodRef" => $CodRef
                                    ]
                                ]
                            ],
                            "sendEmail" => [
                                "to" => $email,
                                "BCC" => "respaldoaprhacienda@gmail.com,boletas.lahacienda@aprsoft.cl"
                            ]
                        ];

                        //dd($array);
                        $dte = json_encode($array, JSON_UNESCAPED_UNICODE);

                    break;

                // NOTA DE DEBITO EXENTA ELECTRONICA
                        case 56:
                            // $dte='{"response":["XML","PDF","TIMBRE","LOGO","FOLIO","RESOLUCION"],"dte":{"Encabezado":{"IdDoc":{"TipoDTE":56,"Folio":0,"FchEmis":"{{DateToday}}","FmaPago":"2"},"Emisor":{"RUTEmisor":"76795561-8","RznSoc":"HAULMERSPA","GiroEmis":"VENTAALPORMENORENEMPRESASDEVENTAADISTANCIAVÍAINTERNET;COMERCIOELEC","Acteco":479100,"DirOrigen":"ARTUROPRAT527CURICO","CmnaOrigen":"Curicó","CdgSIISucur":"81303347"},"Receptor":{"RUTRecep":"76430498-5","RznSocRecep":"HOSTYSPA","GiroRecep":"EMPRESASDESERVICIOSINTEGRALESDEINFO","Contacto":"+56969195057","DirRecep":"ArturoPrat5273pisooficina1","CmnaRecep":"CURICÓ"},"Totales":{"MntNeto":2000,"TasaIVA":"19","IVA":380,"MntTotal":2380,"MontoPeriodo":2380,"VlrPagar":2380}},"Detalle":[{"NroLinDet":1,"NmbItem":"item","QtyItem":1,"PrcItem":2000,"MontoItem":2000}],"Referencia":[{"NroLinRef":1,"TpoDocRef":"33","FolioRef":"109","FchRef":"2018-08-16","CodRef":"3"}]}}';

                            // REFERENCIAS (Referencia)
                            // CodRef
                            // 1.- ANULA DOCUMENTO DE REFERENCIA
                            // 2.- CORRIGE TEXTO DOCUMENTO DE REFERENCIA
                            // 3.- CORRIGE MONTOS

                            if (isset($objDocument->parent_id)) {
                                $objSummarieDocumentParent=Document::find($objDocument->parent_id);
                                $TpoDocRef=$objSummarieDocumentParent->typedocument->codigo;
                                $FolioRef=$objSummarieDocumentParent->folio;
                                $FchRef=$objSummarieDocumentParent->fecha;
                                $CodRef=$objDocument->CodRef;
                            }

                            // $dte='{
                            //         "response":["PDF","TIMBRE","FOLIO","RESOLUCION"],
                            //         "dte":{
                            //             "Encabezado":{
                            //                 "IdDoc":{"TipoDTE":'.$TipoDTE.',"Folio":0,"FchEmis":"'.date('Y-m-d').'","TpoTranVenta":"1","FmaPago":"2"},
                            //                 "Emisor":{"RUTEmisor":"'.$RUTEmisor.'","RznSoc":"'.$RznSocEmisor.'","GiroEmis":"'.$GiroEmisor.'","Acteco":"'.$Acteco.'","DirOrigen":"'.$DirOrigen.'","CmnaOrigen":"'.$CmnaOrigen.'","Telefono":"00"},
                            //                 "Receptor":{"RUTRecep":"'.$RUTRecep.'","RznSocRecep":"'.$RznSocRecep.'","GiroRecep":"'.$GiroRecep.'","Contacto":"'.$Contacto.'","DirRecep":"'.$DirRecep.'","CmnaRecep":"'.$CmnaRecep.'"},
                            //                 "Totales":{"MntExe":'.$MntExe.',"MntTotal":'.$MntTotal.',"MontoPeriodo":'.$TotalPeriodo.',"VlrPagar":'.$VlrPagar.'}
                            //                 },
                            //             "Detalle":'.json_encode($detServicios).',"DscRcgGlobal":'.json_encode($detDesc).',
                            //             "Referencia":[{"NroLinRef":1,"TpoDocRef":'.$TpoDocRef.',"FolioRef":'.$FolioRef.',"FchRef":"'.$FchRef.'","CodRef":'.$CodRef.'}]}
                            //         }';


                            $array = [
                                "response" => ["PDF","TIMBRE","FOLIO","RESOLUCION"],

                                "dte" => [
                                    "Encabezado" => [
                                        "IdDoc" => [
                                            "TipoDTE" => $TipoDTE,
                                            "Folio" => 0,
                                            "FchEmis" => date('Y-m-d'),
                                            "TpoTranVenta" => "1",
                                            "FmaPago" => "2"
                                        ],

                                        "Emisor" => [
                                            "RUTEmisor" => $RUTEmisor,
                                            "RznSoc" => $RznSocEmisor,
                                            "GiroEmis" => $GiroEmisor,
                                            "Acteco" => $Acteco,
                                            "DirOrigen" => $DirOrigen,
                                            "CmnaOrigen" => $CmnaOrigen,
                                            "Telefono" => "00"
                                        ],

                                        "Receptor" => [
                                            "RUTRecep" => $RUTRecep,
                                            "RznSocRecep" => $RznSocRecep,
                                            "GiroRecep" => $GiroRecep,
                                            "Contacto" => $Contacto,
                                            "DirRecep" => $DirRecep,
                                            "CmnaRecep" => $CmnaRecep
                                        ],

                                        "Totales" => [
                                            "MntExe" => $MntExe ?? 0,
                                            "MntTotal" => $MntTotal ?? 0,
                                            "MontoPeriodo" => $TotalPeriodo ?? 0,
                                            "VlrPagar" => $VlrPagar ?? 0
                                        ]
                                    ],

                                    "Detalle" => $detServicios,
                                    "DscRcgGlobal" => $detDesc,

                                    "Referencia" => [
                                        [
                                            "NroLinRef" => 1,
                                            "TpoDocRef" => $TpoDocRef,
                                            "FolioRef" => $FolioRef,
                                            "FchRef" => $FchRef,
                                            "CodRef" => $CodRef
                                        ]
                                    ]
                                ]
                            ];

                        $dte = json_encode($array, JSON_UNESCAPED_UNICODE);
                        
                        break;
            }

  
        // Curl
          //dd($dte);
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL=>$curlopt_url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS =>$dte,
                CURLOPT_HTTPHEADER => array(
                    $apikey,
                    "Idempotency-Key:".$objDocument->id,
                    "Content-Type: application/json"
                    ),
            ));

             $response=json_decode(curl_exec($curl),true);
            //dd($response);
            // curl_close($curl);

        // return self::ingresoRespuestaApi($response,$objDocument);
        return $response;
    }

    public static function ingresoExitoRespuestaApi($respuestaApi,$objDocument) {

		// Warning: Emision DTE (API)
            if (isset($respuestaApi["WARNING"])) {
                // $advertencias=array();

                // $warnings = extractWarnings($respuestaApi['WARNING']);
                // foreach ($warnings as $msg) {
                //     // Aquí haces lo que necesites con cada mensaje de advertencia
                //     array_push($advertencias,$msg);    
                //     // echo "Advertencia: " . $msg . "\n";
                // }
                //dd($advertencias);
                //dd('warning');
                // $advertencias=array();
                // foreach ($respuestaApi["WARNING"][0][0] as $clave=>$valor) {
                //         array_push($advertencias,$clave.'->'.$valor);                        
                // }

                // $cadena_advertencias= implode(";",$advertencias);               

                // dd($cadena_advertencias);

                // $objResponseDte=ResponseDte::create([
                //     'document_id'=>$objDocument->id,
                //     'cliente'=>$objDocument->customer->fullName,
                //     'numero_medidor'=>$objDocument->meter->numero_medidor,
                //     // 'warning'=>$cadena_advertencias,
                //     'warning'=>'warning',

                //     'mes_facturacion'=>$objDocument->reading->mes_cobro
                // ]);

                // Ingreso datos de la respuestaApi de la API al resumen del documento.
                if (isset($respuestaApi["TIMBRE"])) {

                    //dd($respuestaApi["PDF"]);
                    $barcode = Barcode::create([
                        'document_id' => $objDocument->id,
                        'cliente'=>$objDocument->customer->fullName,
                        'numero_medidor'=>$objDocument->meter->numero_medidor,
                        'timbre'=>$respuestaApi["TIMBRE"],
                        // 'pdf'=>$respuestaApi["PDF"],
                        'folio'=>$respuestaApi["FOLIO"]
                    ]);

                    $objDocument->folio= $respuestaApi["FOLIO"];
                    $objDocument->fecha_resolucion= $respuestaApi["RESOLUCION"]["fecha"];
                    $objDocument->numero_resolucion= $respuestaApi["RESOLUCION"]["numero"];
                    $objDocument->save();


                    return ['estado'=>true,'descripcion'=>'El DTE fue ingresado pero con reparos con folio Nº '.$objDocument->folio];
                }
            }

		// Success : Emision DTE (API)
            if (isset($respuestaApi["TIMBRE"])){

                $barcode = Barcode::create([
                    'document_id' => $objDocument->id,
                    'cliente'=>$objDocument->customer->fullName,
                    'numero_medidor'=>$objDocument->meter->numero_medidor,
                    // 'pdf'=>$respuestaApi["PDF"],
                    'timbre'=>$respuestaApi["TIMBRE"],
                    'folio'=>$respuestaApi["FOLIO"]
                ]);

                $objDocument->folio= $respuestaApi["FOLIO"];
                $objDocument->fecha_resolucion= $respuestaApi["RESOLUCION"]["fecha"];
                $objDocument->numero_resolucion= $respuestaApi["RESOLUCION"]["numero"];
                $objDocument->save();

                return ['estado'=>true,'descripcion'=>'El DTE fue ingresado correctamente con folio Nº '.$objDocument->folio];
            }
    }

    public static function ingresoErrorRespuestaApi($respuestaApi,$objDocument) {

        	// Error: No hay respuestaApi desde la API
                if (is_null($respuestaApi))	{

                    $objResponseDte=ResponseDte::create([
                        'document_id'=>$objDocument->id,
                        'cliente'=>$objDocument->customer->fullName,
                        'numero_medidor'=>$objDocument->meter->numero_medidor,
                        'error_message'=>'No hay respuesta desde la API',
                        'error_field'=>'Sin conexion a internet o API sin respuesta',
                        'error_code'=>'W-01',
                        // 'mes_facturacion'=>$objDocument->reading->mes_cobro
                    ]);

                    return ['estado'=>false,'descripcion'=>'El DTE no fue ingresado. ERROR : '.$objResponseDte->error_message.' | '.$objResponseDte->error_field];
                }

            // Error: Emision DTE (API)
                if (isset($respuestaApi["error"])) {

                    $objResponseDte=ResponseDte::create([
                        'document_id'=>$objDocument->id,
                        'cliente'=>$objDocument->customer->fullName,
                        'numero_medidor'=>$objDocument->meter->numero_medidor,
                        'error_message'=>$respuestaApi["error"]["message"],
                        'error_code'=>$respuestaApi["error"]["code"],
                        'error_field'=>!(isset($respuestaApi["error"]["details"][0]["field"]))?null:$respuestaApi["error"]["details"][0]["field"],
                        'error_issue'=>!(isset($respuestaApi["error"]["details"][0]["issue"]))?null:$respuestaApi["error"]["details"][0]["issue"],
                        'error_issue'=>$respuestaApi["error"]["details"][0]["issue"],
                        // 'mes_facturacion'=>$objDocument->reading->mes_cobro
                    ]);

                    return ['estado'=>false,'descripcion'=>'El DTE no fue ingresado. ERROR : '.$objResponseDte->error_message.' code:'.$objResponseDte->error_code];
                }
            // Error: Emision DTE (API)
                if (isset($respuestaApi["message"])) {

                    $objResponseDte=ResponseDte::create([
                        'document_id'=>$objDocument->id,
                        'cliente'=>$objDocument->customer->fullName,
                        'numero_medidor'=>$objDocument->meter->numero_medidor,
                        'error_message'=>$respuestaApi["message"],
                        'error_code'=>$respuestaApi["code"],
                        'error_field'=>!(isset($respuestaApi["error"]["details"][0]["field"]))?null:$respuestaApi["error"]["details"][0]["field"],
                        'error_issue'=>!(isset($respuestaApi["error"]["details"][0]["issue"]))?null:$respuestaApi["error"]["details"][0]["issue"],
                        // 'error_field'=>$respuestaApi["error"]["details"][0]["field"],
                        // 'error_issue'=>$respuestaApi["error"]["details"][0]["issue"],
                        // 'mes_facturacion'=>$objDocument->reading->mes_cobro
                    ]);

                    return ['estado'=>false,'descripcion'=>'El DTE no fue ingresado. MESSAGE : '.$objResponseDte->error_message.' | '.$objResponseDte->error_code];
                }

    }

    public static  function listadoDocumentosProveedoresApi($pagina,$fecha,$apikey,$curlopt_url_document_received){
    	//public static  function listadoDocumentosProveedoresApi($pagina,$tipo_documento,$fecha){

		$curl = curl_init();
		curl_setopt_array($curl, array(
		CURLOPT_URL =>"https://api.haulmer.com/v2/dte/document/received",
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 0,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		// CURLOPT_POSTFIELDS =>'{"Page":"1","TipoDTE":{"eq":"33"},"FchEmis":{"gte":"2020-05-13"},"RUTEmisor":{"eq":"76430498"}}',
		// CURLOPT_POSTFIELDS =>'{"Page":"1","TipoDTE":{"eq":"33"},"FchEmis":{"eq":"2020-05-13"}}',
		// CURLOPT_POSTFIELDS =>'{"Page":"'.$pagina.'","TipoDTE":{"eq":"'.$tipo_documento.'"},"FchEmis":{"gte":"'.$fecha.'"}}',
		// CURLOPT_POSTFIELDS =>'{"Page":"'.$pagina.'","TipoDTE":{"eq":"'.$tipo_documento.'"}}',
		CURLOPT_POSTFIELDS =>'{"Page":"'.$pagina.'","FchEmis":{"gte":"'.$fecha.'"}}',
		CURLOPT_HTTPHEADER => array(
		$apikey,
		"Content-Type: application/json"
		),
		));

		//crear manejo errores

		$response = curl_exec($curl);
		$respuesta=json_decode($response);
		//dd($respuesta);

		if (isset($respuesta->statusCode)){
			$objResponseDte=ResponseDte::create([
				'status_code'=>$respuesta->statusCode,
				'error_message'=>$respuesta->message,
			]);
			curl_close($curl);
			return  false;
		}else{
			curl_close($curl);
			return  $respuesta;
		}
    }

    public static  function detalleDocumentoProveedorApi($rut,$tipo_documento,$folio,$formato,$curlopt_url_document_detail,$apikey){

		$curl = curl_init();
        $url="https://api.haulmer.com/v2/dte/document/".$rut."/".$tipo_documento."/".$folio."/".$formato;
		// $url=$curlopt_url_document_detail.$rut."/".$tipo_documento."/".$folio."/".$formato;
		//$url="https://api.haulmer.com/v2/dte/document/76411321-7/33/15835155/json";
		//dd($url);
		// $url="https://dev-api.haulmer.com/v2/dte/document/".$rut."/".$tipo_documento."/".$folio."/".$formato;
		//$url= "https://dev-api.haulmer.com/v2/dte/document/76423895-8/34/396/json";

		curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => array($apikey,),
		));

		$response = curl_exec($curl);
		$respuesta=json_decode($response);
		//dd($respuesta);
		curl_close($curl);
		return $respuesta;
    }

    // public function extractWarnings(array $warnings): array
    // {
    //     $messages = [];

    //     foreach ($warnings as $key => $value) {
    //         if (is_array($value)) {
    //             // Si es array, recursivamente extraer
    //             $nested = $this->extractWarnings($value);
    //             if (!empty($nested)) {
    //                 $messages = array_merge($messages, $nested);
    //             }
    //         } else {
    //             // Si es valor final (no array), lo agregamos
    //             $messages[] = $value;
    //         }
    //     }

    //     return $messages;
    // }

 }
