@extends('adminlte::page')

@section('title','Micromedidores')

@section('content_header')  
    <div class="container-fluid">
        <div class="row py-4 d-block d-md-flex align-items-center">
            <div class="col-xs-12 col-md-6">
                <h1 class="display-3 m-0 mb-2 p-0"><strong>Macromedidores</strong></h1>      
            </div>    
        </div>        
    </div>
@stop

@section('content')
    <div class="container-fluid">
        <div class="table-responsive">
            <table class="table table-hover table-bordered" id="meters">
                <thead>                                   
                    <tr>             
                        <th>Nº Macromedidor</th>                    
                        <th>Estado Medidor</th>  
                        <th>Acciones</th>                       
                    </tr>
                </thead>
            </table> 
        </div> 
    </div>
@stop

@section('js')
    <script>
        $(document).ready(function() {
            $('#macrometers').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                ajax:"{{route('meters.micrometers.index')}}",
                dataType:'json',
                type:"POST",
                lengthMenu: [[10, 20, 25,-1],[10, 20, 25,"TODOS"]],
                order:[1,"asc" ],
                columns: [
                    {data:'numero_medidor'},                  
                    {data:'estado_medidor'},           
                    {data:'action', name: 'action', orderable: false, searchable: false},
                ],
            });
        });           
    </script>
@stop                  