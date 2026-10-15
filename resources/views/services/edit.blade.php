@extends('adminlte::page')
@section('title', 'Nuevo Servicio')

@section('content_header')
<div class="container">
    <div class="row py-4 border-bottom border-success">Servicio</div>
</div>

@stop
@section('content')
@include('layouts._validation-errors')
<div class="container">
    <div class="row align-items-center">
        <div class="col-xs-12 col-md-5">
            <form action="{{route('services.update',$service->id)}}" method="POST" role='form'>
                {{method_field('PUT')}}
                {{csrf_field()}}
                <input type="hidden" name="tipo_servicio" value=2>
                <input type="hidden" name="estado_servicio" value=1>

                <div class="form-group">
                    <div class="form-check form-switch">
                        <input id="check_editar_servicio" name="check_editar_servicio" class="form-check-input bg-success"  type="checkbox" role="switch" id="flexSwitchCheckDefault">
                        <label class="form-check-label" for="flexSwitchCheckDefault">Editar Servicio</label>
                    </div>
                </div>
                <div id="fila_servicio" class="py-4">
                    <div class="row">
                        <label for="servicio_label" class="">* Servicio</label>
                        <input disabled id="nombre" name="name" autofocus type="text" class="form-control" onkeydown="upperCaseF(this)" value="{{$service->name}}">
                    </div>
                    <div class="row py-4">
                        <label for="id_cantidad">* Neto</label>
                        <input disabled id="valor" name="valor" type="text" class="form-control" value="{{$service->valor}}">
                    </div>
                </div>
                <div class=" row modal-footer">
                    <a href="{{route('services.index')}}" class="btn btn btn-secondary">Cerrar</a>
                    <a id="btn_imprimir" type="submit" class="btn btn-success">Imprimir</a>
                    <button id="btn_submit" type="submit" class="btn btn-danger" style="display:none">Actualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@stop

@section('js')
    <script type="text/javascript">

$('#check_editar_servicio').on('change',function(){
    if (this.checked){
        $('#fila_servicio :input').prop('disabled', false);
        $('#fila_servicio :input').prop('disabled', false);
        $('#btn_imprimir').hide();
        $('#btn_imprimir').prop('disabled',true);
        $('#btn_submit').prop('disabled',false);
        $('#btn_submit').show();
    }else{
        $('#fila_servicio :input').prop('disabled',true);
        $('#btn_imprimir').show();
        $('#btn_submit').hide();
        $('#btn_submit').prop('disabled',true);
        $('#btn_imprimir').prop('disabled',false);


    }

});
        function upperCaseF(a){
            setTimeout(function(){
            a.value = a.value.toUpperCase();
            }, 1);
        }
    </script>
@stop





















