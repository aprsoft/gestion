


 @extends('adminlte::page')

 @section('title', 'Crear Subsidio')

@section('content_header')
    <div class="container p-4 border-bottom border-success">
        <h1>Nuevo Subsidio</h1>
    </div>
@stop

@section('content')

<form action="{{route('benefits.store')}}" method="POST" role='form'>
    {{ method_field('POST') }}
    {{ csrf_field()}}

    @include('layouts._validation-errors')
    @include('flash::message')

    <div class="container p-4">
        <div class="row">
            <div class="col-xs-12 col-md-3">
                <div class="form-group">
                    <label for="">Tipo de Subsidio</label>
                    <select class="form-control" id="benefit_selector" name="condicion_subsidio">
                        <option value=1>Monto</option>
                        {{-- <option value=2>Mts 3</option> --}}
                        <option value=3>Total - Incluido/C.Fijo</option>
                    </select>
                </div>
            </div>
            <div class="col-xs-12 col-md-3">
                <div class="form-group">
                    <label for="">Origen Subsidio</label>
                    <select class="form-control" id="type_select" name="tipo_subsidio">
                        <option value="1" selected>INTERNO</option>
                        {{-- <option value="2">MUNICIPAL</option>
                        <option value="3">CONVENIO</option>
                        <option value="4">COMUNAL</option>
                        <option value="4">OTROS</option> --}}
                    </select>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12 col-md-3">
                <div class="form-group">
                    <label for="">Medidor</label>
                    <select class="form-control select2" id="meter_select" name="meter_id">
                        @foreach($meters as $meter)
                            <option value={{$meter->id}}>
                            {{$meter->numero_medidor}}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-xs-12 col-md-3">
                <div class="form-group">
                    <label for="">Fecha</label>
                    <input  type="date"  name="fecha" class="form-control " required value="<?php echo date("Y-m-d");?>">
                </div>
            </div>
        </div>
        <div id="fila_check_monto_meses" class="row py-3">
            <div class="col-xs-12 col-md-3">
                {{-- <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="" id="flexCheckMontoMetros">
                    <label class="form-check-label" for="flexCheckDefault"><b>Total</b></label>
                  </div> --}}
                  <div class="form-check form-switch">
                    <input id="flexCheckMontoMetros" name="CheckMontoMetros" class="form-check-input bg-success"  type="checkbox" role="switch" >
                    <label class="form-check-label" for="flexSwitchCheckDefault"><b>Total</b></label>
                </div>
            </div>
            <div class="col-xs-12 col-md-3">
                <div class="form-check form-switch">
                    <input checked id="flexCheckMeses" name="CheckMeses" class="form-check-input bg-success"  type="checkbox" role="switch" >
                    <label class="form-check-label" for="flexSwitchCheckDefault"><b>Indefinido</b></label>
                </div>
            </div>
        </div>
        <div id="fila_input_monto_meses"class="row">
            <div class="col-xs-12 col-md-3">
                <div class="form-group">
                    <label id="label_monto_metros">* Monto</label>
                    <input id="input_monto_metros" maxlength="10" autocomplete="off"  id="monto" type="text" onkeydown="upperCaseF(this)" name="monto" class="form-control input_numero" value={{old('monto')}}>
                </div>
            </div>
            <div class="col-xs-12 col-md-3">
                <div id="fila_meses" class="form-group">
                    <label id="label_meses">* Meses</label>
                    <input id="input_meses" readonly  maxlength="4" autocomplete="off" type="text" onkeydown="upperCaseF(this)"  name="meses" class="form-control input_numero" required value="INDEFINIDO">
                </div>
            </div>
        </div>
        <div id="fila_botones"class="row">
            <div class="col-xs-12 col-md-6">
                <a href="{{route('benefits.index')}}" class="btn btn-secondary">Cerrar</a>
                <button type="submit" class="btn btn-success">Guardar</button>
            </div>
        </div>
    </div>
</form>
@stop

@section('js')
    <script>
        $(function() {

            $('#benefit_selector').on('change',function() {
                if ($('#benefit_selector option:selected').text()=='Mts 3') {
                    $('#label_monto_metros').html('* Metros Cubicos');
                    $('#input_monto_metros').val('');
                    $('#flexCheckMontoMetros').prop('checked',false);
                    $('#flexCheckMontoMetros').prop('disabled',false);
                    $('#input_monto_metros').prop('readonly',false);
                    // $('#input_monto_metros').prop('name','metros')

                }else if (($('#benefit_selector option:selected').val() == 3)) {
                    $('#input_monto_metros').prop('readonly',true);
                    $('#input_monto_metros').val('TOTAL');
                    $('#flexCheckMontoMetros').prop('checked',true);
                    $('#flexCheckMontoMetros').prop('disabled',true);
                    $('#input_monto_metros').prop('readonly',true);
                }
                else if ($("#benefit_selector option:selected" ).text()=='Monto') {
                    $('#label_monto_metros').html('* Monto')
                    $('#input_monto_metros').val('');
                    $('#flexCheckMontoMetros').prop('checked',false);
                    $('#input_monto_metros').prop('readonly',false);
                    $('#flexCheckMontoMetros').prop('disabled',false);
                }
            });

            $('#flexCheckMontoMetros').on('change',function() {
                if (this.checked) {
                    $('#input_monto_metros').prop('readonly',true);
                    $('#input_monto_metros').val('TOTAL');
                }else {
                    $('#input_monto_metros').prop('readonly',false);
                    $('#input_monto_metros').val('');
                }
            });

            $('#flexCheckMeses').on('change',function() {
                if (this.checked) {
                    $('#input_meses').prop('readonly',true);
                    $('#input_meses').val('INDEFINIDO');
                    // $('#fila_meses').hide();
                }else {
                    // $('#fila_meses').show();
                    $('#input_meses').prop('readonly',false);
                    $('#input_meses').val('');
                }
            });

            $('.input_numero').keypress(function(tecla) {
                if(tecla.charCode < 48 || tecla.charCode > 57) return false;
            });

            $('.select2').select2({
             placeholder: 'Seleccione un medidor'
            });

        });
    </script>
@stop





















