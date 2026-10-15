<?php

namespace App\Http\Controllers;

use App\Models\Detail;
use App\Models\Document;
use App\Http\Requests\DetailInsertRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Clases\_DetailDocument;
use DB;

class DetailController extends Controller { 


public function store(DetailInsertRequest $request) {

    DB::beginTransaction(); 
    try {

            $tax=valueServiceTax($request->service_id);

            if ($request->service_id == 10) {
                $valor=$request->valor*-1;   
            }
            else {
                $valor=$request->valor;    
            }



        $objDetail=Detail::create([
            'document_id'=>$request->document_id,
            'detailstate_id'=>1,
            'service_id'=>$request->service_id,
            'stretche_id'=>null,            
            'cantidad'=>$request->cantidad,                          
            'valor'=>$valor,
            'neto'=>$request->cantidad+$valor,
            'iva'=>null,
            'total'=>null,
            // 'user_id'=>Auth::user()->id,
            'detalle'=>Service::find($request->service_id)->name.' :'.$request->detalle ,                 
        ]);  
       

        



        $documento=Document::find($request->document_id);        
        //$saldoDocumento=Document::find($request->document_id)->sumaTotal()-Document::find($request->document_id)->abonos();
        //$condonacion=$saldoDocumento;
        $totalDetalles=array();
        foreach($documento->details as $detail){
           
            $totalDetalle=($detail->cantidad*$detail->valor)+($detail->cantidad*$detail->valor)*$detail->service->taxe->porcentaje/100;
             array_push($totalDetalles,$totalDetalle);
            

        }  
        if(array_sum($totalDetalles)==0){

            $documento->documentstate_id=6;
            $documento->save();
             DB::commit();
        flash('El documento fue CONDONADO, el descuento es del mismo monto que el total')->important();
        return redirect()->route('showDocument',$request->document_id);
            

        }
      
        $documento->save();
        DB::commit();
         flash('El nuevo detalle fue ingresado exitosamente')->important();
        return redirect()->route('showDocument',$request->document_id);
    }
    catch(exception $e) {
    DB::rollback();
    flash('No se pudo ingresar el nuevo detalle')->error();
    return redirect()->route('showDocument',$request->document_id);

    }
 

}
   
public function show(Detail $detail)
{
    //
}

public function edit(Detail $detail)
{
    //
}


public function update(Request $request, Detail $detail)
{
    //
}



public function destroy(Detail $detail)
{
    $detalles=Detail::where('document_id','=',$detail->document_id)->where('detailstate_id','=',1)->count();

    if ($detalles < 2)
    {
        flash('No se puede eliminar todos los detalles de un documento, utilice la opcion de eliminar del resumen')->error()->important();
         return redirect()->route('documentShow',['document'=>$detail->document_id]);
    }
    else
    {
        if($this->detalle->eliminarDetalle($detail))
        {
            flash('Detalle eliminado correctamente.')->important();    
            return redirect()->route('documentShow',['document'=>$detail->document_id]);
        }else
        {
            flash('Detalle no fue eliminado.')->error()->important();    
            return redirect()->route('documentShow',['document'=>$detail->document_id]);
        }
    }
}

}
