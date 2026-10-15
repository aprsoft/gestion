
$(document).ready(function() {

    es_empresa();

    $('#fila_contenido :input').prop('disabled',true)

    $('#check_editar2').on('change',function(){
        if (this.checked)      {
        $('#btn_submit').show();
        $('#btn_submit').prop('disabled', false);
        $('#btn_imprimir').hide();
        $('#btn_imprimir').prop('disabled', true);
        $('#fila_contenido :input').prop('disabled', false);
        $('#h1_editar_contrato').html('Editar Contrato');
        
        $('#fila_apellido_paterno_apellido_materno :input').prop('disabled',function(){
          return $('#es_empresa').val()==1?false:true;
        })

        // $("input").attr("readonly", "readonly");
        // $('#rol_label').html('RUT');
        // $('#rol_input').attr('placeholder','RUT')
        // $('#nombres_label').html('Razon Social');
        // $('#nombres_input').attr('placeholder', 'Razon Social')
        // $('#direccion_label').html('Direccion Comercial');
        // $('#customercondition_id').val(2);
        // $('#fila_giro').show();
        // $('#fila_apellido_paterno_materno').hide();
        }
        else
        {
        $('#btn_submit').hide();
        $('#btn_submit').prop('disabled', true);
        $('#btn_imprimir').show();
        $('#btn_imprimir').prop('disabled', false);
        $('#fila_contenido :input').prop('disabled', true);
        $('#h1_editar_contrato').html('Mostrar Contrato');

        // $('#customercondition_id').val(1);
        // $('#rol_label').html('RUN');
        // $('#rol_input').attr('placeholder','RUN')
        // $('#nombres_label').html('Nombres');
        // $('#nombres_input' ).attr('placeholder','Nombres');
        // $('#direccion_label').html('Direccion Cliente');
        // $('#fila_giro').hide();
        // $('#fila_apellido_paterno_materno').show();

        }
    });

    $('#frm_edit_contract').submit(function(e){

        e.preventDefault();
        Swal.fire({
        title: 'Desea confirmar la actualizacion del contrato?',
        // text: "Esta operacion no puede ser reversada",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Si, Actualizar',
        cancelButtonText:'Cancelar',
        allowEnterKey:false

        }).then((result) => {
            if (result.value){

               UpdateContract();
            }
        });
    });

    $("#direccion_cliente_input").keyup(function(){
        var value = $(this).val();
        $("#direccion_medidor_input").val(value);
    });

    $("#email_cliente_input").keyup(function(){
        var value = $(this).val();
        $("#email_medidor_input").val(value);
    });

});

function es_empresa(){
    if ($('#es_empresa').val()==2) {
        console.log($('#es_empresa').val());
        $('#fila_apellido_paterno_apellido_materno').hide();
        $('#fila_apellido_paterno_apellido_materno :input').prop('disabled',true)
        $('#apellido_paterno_input').prop('disabled',true)
        $('#fila_giro').show();
        $('#rut_label').html('RUT');
        $('#nombres_label').html('Razon Social');
        $('#direccion_cliente_label').html('Direccion Comercial');
        $('#email_cliente_label').html('@mail Comercial');
    }else{

        $('#fila_apellido_paterno_apellido_materno').show();
        $('#fila_giro :input').prop('disabled',true)
        $('#fila_giro').hide();
        // $('#rut_label').html('RUN');
        // $('#nombres_label').html('Nombres');
    }
}

function UpdateContract(){

    $('#btn_submit').prop('disabled',true);
    var customer_meter_id=$('#customer_meter_id').val();
    console.log(customer_meter_id);

    $.ajax({
        data: $('#frm_edit_contract').serialize(),
        url: "/contratos/"+customer_meter_id,
        type: "POST",
        dataType: 'json',
        success:function(data){
          
            window.location.href = "/contratos/1";
            },
        error:function (request){

            $('#btn_submit').prop('disabled',false);
            response = $.parseJSON(request.responseText);
            console.log(response);
            var resultado='';
            $.each(response.errors, function (index,value){
                resultado = resultado.concat('<li>'+value+'</li>');
            });
            var text='<ul>'+resultado+'<ul>'
            Swal.fire({
                icon: "error",
                // title: "Error",
                // text: "Something went wrong!",
                footer:text
                });
            }
    });
}
