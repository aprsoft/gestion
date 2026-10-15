<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\MeterController;
use App\Http\Controllers\ReadingController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\PrintController;
use App\Http\Controllers\BenefitController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\PaidController;
use App\Http\Controllers\SupplierController;

// Route::get('/', function () {
//     return redirect()->route('customers.index');
// });

Auth::routes();

Route::group(['middleware'=>'auth'],function(){

    //-------------------- Inicio --------------------//
         Route::get('/', [App\Http\Controllers\InicioController::class, 'index'])->name('inicio');

    //-------------------- Contracts --------------------//
     
         Route::prefix('/contratos')->controller(ContractController::class)->group(function() {
            Route::get('/crear','create')->name('contracts.create');
            Route::get('/{estado}','index')->name('contracts.index');           
            Route::post('/registrar','store')->name('contracts.store');
            Route::get('/{customerMeter}/editar','edit')->name('contracts.edit');
            Route::put('/{customerMeter}/actualizar','update')->name('contracts.update');
            Route::get('/{customerMeter}/delete','delete')->name('contracts.delete');

            Route::get('/{meter_id}/isCurrentContract','isCurrentContract')->name('contracts.isCurrentContract');
            Route::post('/delete-create/{meter_id}','deleteCreateMV')->name('contracts.delete.create.cvmv');

        });

    //-------------------- Customers --------------------//

        Route::controller(CustomerController::class)->group(function() {
            Route::get('/clientes','index')->name('customers.index');
            Route::get('/clientes/pago','indexCustomersPayment')->name('customers.payment.index');

        });

    //-------------------- Suppliers --------------------//

        Route::prefix('proveedores')->controller(SupplierController::class)->group(function() {
            Route::get('/crear','create')->name('suppliers.create');
            Route::get('/','index')->name('suppliers.index');
            Route::get('/{supplier}','show')->name('suppliers.show');            
            Route::post('/registrar','store')->name('suppliers.store');
            Route::get('/editar/{supplier}','edit')->name('suppliers.edit');
            Route::get('/actualizar/{supplier}','update')->name('suppliers.update');

        });

    //-------------------- Meters --------------------//

        Route::controller(MeterController::class)->group(function() {
            Route::get('/micromedidores','indexMicrometers')->name('meters.micrometers.index');
            Route::get('/macromedidores','indexMacrometers')->name('meters.macrometers.index');
            Route::get('/micromedidores/corte/suministro','indexSupplyCut')->name('meters.cut.index');
            Route::get('/micromedidores/morosos','indexDefaulters')->name('meters.micrometers.defaulters.index');
            Route::put('/micromedidores/actualizar/{meter}/email','updateEmail')->name('meters.email.update');
            Route::get('/micromedidores/pago','indexMicrometersPayment')->name('meters.payment.index');

        });

    //-------------------- Readings ---------------------//

        Route::controller(ReadingController::class)->group(function(){
            Route::get('/lecturas/micromedidor/{meter}','indexReadingsMicrometer')->name('readings.micrometer.index');
            Route::get('/lecturas/macromedidor/{meter}','indexReadingsMacrometer')->name('readings.macrometer.index');
            Route::get('/lecturas/macromedidor/crear','create')->name('readings.create');
            // Route::get('lecturas/micromedidor','create')->name('insertReading');
            Route::get('/lecturas/lectura/anterior/{meter_id}','getLecturaAnterior')->name('lectura_anterior');
            Route::get('/lecturas/{meter_id}/reinicio','reInicio')->name('readings.reboot');

        });

    //-------------------- Documents --------------------//

        Route::controller(DocumentController::class)->group(function() {
            //--index--//
            Route::get('/documentos/{year}/año','index')->name('documents.index');
            Route::get('/documentos/cliente/{customer}','indexDocumentsCustomer')->name('documents.customer.index');
            Route::get('/documentos/contrato/{customerMeter}','indexDocumentsContract')->name('documents.contract.index');
            Route::get('/documentos/micromedidor/{meter}','indexDocumentsMicrometer')->name('documents.micrometer.index');
            Route::get('/documentos/pagos/{customer}/cliente','indexDocumentsPaymentCustomer')->name('documents.payment.customer.index');
            Route::get('/documentos/pagos/{meter}/medidor','indexDocumentsPaymentMicrometer')->name('documents.payment.meter.index');
            Route::get('/documentos/impagos/{meter_id}/medidor','unpaidDocumentContract')->name('unpaid.Document.Contract');



            //--show--//
            Route::get('/documentos/{document}','show')->name('documents.show');

            //--edit--//
            Route::get('/documentos/{document}/editar','edit')->name('documents.edit');

            //--update--//
            Route::put('/documentos/{document}/actualizar','update')->name('documents.update');

            //--create--//
            Route::get('/documentos/crear','create')->name('documents.create');
            Route::get('/documentos/consumo/crear','createDocumentConsumption')->name('documents.consumption.create');
            Route::get('/documentos/c/{customer}/cliente','createDocumentService')->name('documents.customer.create');

            //--store--//
            Route::post('/documentos/registrar','storeDocumentConsumption')->name('documents.consumption.store');
            Route::post('/documentos/4registrar/2','store')->name('documents.store');
            Route::get('/documentos/{document}/nota-credito','notaCredito')->name('documents.nc.store');
            Route::post('/documentos/customer/registrar','storeDocumentService')->name('documents.services.store');

        });

    //-------------------- Services ---------------------//

        Route::controller(ServiceController::class)->group(function() {
            Route::get('/servicios','index')->name('services.index');
            Route::get('/servicios/crear/','create')->name('services.create');
            // Route::put('/servicios/{service}','show')->name('services.show');
            Route::post('/servicios/registrar','store')->name('services.store');
            Route::get('/servicios/{service}/editar','edit')->name('services.edit');
            Route::put('/servicios/valor/actualizar','updateValor')->name('services.price.update');
            Route::put('/servicios/{service}/actualizar','update')->name('services.update');


            Route::get('/servicios/{service}/eliminar','destroy')->name('services.destroy');
            Route::get('/servicios/documento','indexServicesCreateDocument')->name('services.create.document.index');
        });

    //-------------------- Payment ----------------------//
        Route::controller(PaymentController::class)->group(function() {
                // Index
                Route::get('/pagos/documentos','index')->name('payments.index');
                // Route::get('/pagos/{payment}/mostrar','show')->name('payments.show');
                Route::post('/pagos/registrar','store')->name('payments.store');
                Route::get('/2pagos/{payment}/anular','delete')->name('payments.delete');
        });

    //-------------------- Paids ----------------------//
        Route::controller(PaidController::class)->group(function() {
            // Index
            Route::get('/pagados','index')->name('paids.index');
            Route::get('/pagados/{payment}/fecha','indexDay')->name('paids.day.index');
            Route::get('/pagados/{payment}/mostrar','show')->name('paids.show');
        });

    //-------------------- Mail -------------------------//

        Route::controller(MailController::class)->group(function(){
            Route::get('emails/{document}/documento','mailDocument')->name('emails.document.send');
            Route::get('emails/{payment}/comprobante','mailPayment')->name('emails.payment.send');
        });

    //-------------------- Print ------------------------//

        Route::controller(PrintController::class)->group(function(){
            Route::get('impresiones/{document}/documento','documentTax')->name('prints.document.tax');
            Route::get('impresiones/{payment}/comprobante','voucherPayment')->name('prints.payment.voucher');
            Route::get('impresiones/{payment}/comprobante/normal','documentPayment')->name('prints.payment.document');
            Route::get('impresiones/{customerMeter}/certificado-dotacion','certificadoDotacion')->name('prints.dotacion');
			Route::get('impresiones/{customerMeter}/certificado-antiguedad','certificadoAntiguedad')->name('prints.antiguedad');
            // Route::get('/prints/payment/auto/{id}','autoPrint_voucher')->name('prints.payment.autoPrint');            

        });

        // Route::get('imprimir/documentos','PrintController@prints')->name('prints');
        // Route::get('imprimir/{CustomerMeter}/certificado-dotacion','PrintController@certificadoDotacion')->name('dotacion');
        // Route::get('imprimir/{CustomerMeter}/certificado-antiguedad','PrintController@certificadoAntiguedad')->name('antiguedad');
        // Route::get('imprimir/{payment}/comprobante-pago','PrintController@showPrintPayment')->name('showPrintPayment');
        // Route::get('imprimir/{payment}/comprobante-pago-normal','PrintController@showPrintPaymentNormal')->name('showPrintPaymentNormal');

    //-------------------- benefits ---------------------//

        Route::controller(BenefitController::class)->group(function(){
            Route::get('/subsidios','index')->name('benefits.index');
            Route::get('/subsidios/crear','create')->name('benefits.create');
            Route::post('/subsidios/registrar','store')->name('benefits.store');
            Route::get('/subsidios/{benefit}/borrar','delete')->name('benefits.delete');
        });

    //-------------------- Reports --------------------//

        Route::controller(ReportController::class)->group(function(){
        	Route::get('/informe/{fecha}/caja','cashReport')->name('cashReport');
        });
});

// Auth::routes();

// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
