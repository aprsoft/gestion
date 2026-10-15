@extends('adminlte::page')

@section('title','Micromedidores')

@section('content_header')
<div class="container">
    <div class="row border-bottom border-success py-3">
      <div class="col-xs-12 col-md-10">
        <h1 class="display-3 m-0 mb-2 p-0 text-secondary"><strong>Listado de Micromedidores</strong></h1>
      </div>
      <div class="col-xs-12 col-md-2">
        <div class="d-flex justify-content-end ">
        </div>
      </div>
    </div>
  </div>
@stop

@section('content')
    <div class="container py-4">
        <div class="table-responsive">
            <table class="table table-hover table-bordered" id="microMeters">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nº Medidor</th>
                        <th>Cliente</th>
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
            $('#microMeters').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                ajax:"{{route('meters.micrometers.index')}}",
                dataType:'json',
                type:"POST",
                lengthMenu: [[10, 20, 25,-1],[10, 20, 25,"TODOS"]],
                order:[0,"asc" ],
                columns: [
                    {data:'id',width: '10%',className: 'text-center',visible:false},
                    {data:'numero_medidor',width: '10%',className: 'text-center'},
                    {data:'cliente'},
                    {data:'estado_medidor',className: 'text-center'},
                    {data:'action', name: 'action', orderable: false, searchable: false,width: '20%',className: 'text-center'},
                ],
            });
        });
    </script>
@stop
