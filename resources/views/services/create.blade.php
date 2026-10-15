@extends('adminlte::page')
@section('title', 'Nuevo Servicio')

@section('content_header')
 <div class="container">
        <div class="row border-bottom border-success py-4">
            <div  class="col-xs-12 col-md-12">
            <h1 class="display-3 m-0 mb-2 p-0 text-secondary"><strong id="encabezado"><i class="fa-solid fa-plus px-2"></i> Servicio</strong></h1>
            </div>
        </div>
    </div>

@stop

@section('content')
@include('layouts._validation-errors')
<div class="container">
    <form action="{{route('services.store')}}" method="POST" role='form'>
        <div class="row align-items-center py-4">
            <div class="col-xs-12 col-md-4">
                {{csrf_field()}}
                <input type="hidden" name="tipo_servicio" value=2>
                <input type="hidden" name="estado_servicio" value=1>

                <div class="row form-group py-4">
                    <label for="servicio_label" class="">* Servicio</label>
                    <input id="nombre" name="name" autocomplete="off" autofocus type="text" class="form-control" onkeydown="upperCaseF(this)">
                </div>
                <div class="row form-group py-4">
                    <label for="id_cantidad">* Neto</label>
                    <input id="valor" autocomplete="off" name="valor" type="text" class="form-control">
                </div>
                <div class="row form-group py-4">
                    <div class="col-xs-12 col-md-4">
                        <a href="{{route('services.index')}}" class="btn btn-small btn-secondary">Cerrar</a>
                    </div>
                    <div class="col-xs-12 col-md-8">
                        <button type="submit" class="btn btn-small btn-success">Crear</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@stop

@section('js')
    <script type="text/javascript">

        function upperCaseF(a){
            setTimeout(function(){
            a.value = a.value.toUpperCase();
            }, 1);
        }
    </script>
@stop





















