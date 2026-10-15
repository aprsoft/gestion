<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Artisan;
use App\Jobs\CreatePdfsMasive;
use DB;


class PdfController extends Controller {

  	public function creaPdfs() {

  	$sql='select documents.id from documents inner join readings on readings.id=documents.reading_id
where documents.documentstate_id=1 and documents.documentstatu_id=2 "';

	 $query=DB::select($sql,array(1,20)); 


  	
		$job= new CreatePdfsMasive($query);		
		dispatch($job);
		// Artisan::call('queue:work --timeout=500');
		return redirect()->route('validations'); 
  		
    }
}


//--------------------------------- ANTIGUAS---------------------------//

// <?php

// namespace App\Http\Controllers;

// use Illuminate\Http\Request;
// // use App\Clases\Jobs\createPdfs;
// use App\Clases\_Pdf;

// class PdfController extends Controller {

//   	public function crear() { 

// 	    // $job= new \App\Jobs\createPdfs();
// 		// dispatch($job)->onConnection('sync');
// 		// dispatch_now($job);

// 	  	$objPdf=new _Pdf;
// 	  	if($objPdf->crear()){

// 	  		flash('exito')->important();
// 	  		return redirect()->route('inicio');
// 	  	}else{

// 			flash('exito')->important()->error();
// 			return redirect()->route('inicio'); 	
  	 
//   		}
//     }
// }

