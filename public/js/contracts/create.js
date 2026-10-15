$(function() {

    $('#frm_store_contract').submit(function(e) {
      console.log('store');
        $estado_medidor=$('#estado_medidor_select option:selected').text();
        e.preventDefault();
        Swal.fire({
        title: 'Desea confirmar el ingreso del nuevo contrato?',
        text: 'Esta contrato sera ingresado como '+ $estado_medidor,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Si, Ingresar',
        cancelButtonText:'Cancelar',
        allowEnterKey:false
        }).then((result) => {
        if (result.value) {
          $('#btn_submit').prop('disabled',true);
           console.log('store');
             //this.submit();
            $.ajax({
              data: $('#frm_store_contract').serialize(),
            //   url: "{{route('contracts.store')}}",
            url: "/contratos/registrar",
                type: "POST",
                dataType: 'json',
                success: function(data) {

                console.log(data);
                window.location.href = "/contratos/1";
                },

                error: function (request) {
                console.log(request);
                $('#btn_submit').prop('disabled',false);
                response = $.parseJSON(request.responseText);
                var resultado='';
                $.each(response.errors, function (index,value) {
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
      })
    });

    $('#check_empresa').on('change',function() {

      if (this.checked) {
        $('#rut_label').html('RUT');
        $('#rut_input').attr('placeholder','RUT')
        $('#nombres_label').html('Razon Social');
        $('#nombres_input').prop('placeholder', 'Razon Social')
        // $('#nombres_input').prop('required',true);
        // $('#apellido_paterno_input').prop('required',false);
        // $('#apellido_materno_input').prop('required',false);
        $('#fila_apellido_paterno_apellido_materno').hide();
        $('#fila_apellido_paterno_apellido_materno :input').prop('disabled', true);
        $('#cliente_nuevo :input').val('');
        $('#fila_giro').show();
        $('#giro_input').prop('disabled', false);
        $('#direccion_cliente_input').prop('placeholder','Direccion Comercial');
        $('#direccion_label').html('Direccion Comercial');
        $('#customercondition_id_input').val(2);
      }
      else {
        $('#rut_label').html('RUN');
        $('#rut_input').attr('placeholder','RUN')
        $('#nombres_label').html('Nombres');
        $('#nombres_input' ).attr('placeholder','Nombres');
        // $('#apellido_paterno_input').prop('required',true);
        // $('#apellido_materno_input').prop('required',true);
        $('#direccion_label').html('Direccion Cliente');
        $('#fila_apellido_paterno_apellido_materno').show();
        $('#fila_apellido_paterno_apellido_materno :input').prop('disabled', false);
        $('#fila_giro').hide();
        $('#giro_input').prop('disabled', true);
        $('#direccion_cliente_input').prop('placeholder','Direccion Cliente');
        $('#cliente_nuevo :input').val('');
        $('#customercondition_id_input').val(1);
        // $('#nombres_input').prop('required',true);
        $('#customercondition_id').val(1);

      }
    });

    $('#check_cliente_nuevo').on('change',function() {
      if (this.checked) {
          console.log('check_cliente_vigente');
          $('#cliente_nuevo').show();
          $('#cliente_vigente').hide();
          $('#fila_check_empresa').show();
          // $('#fila_giro_comercial').hide();
          $('#cliente_nuevo :input').prop('disabled', false);
          $('#select_customer_id').prop('disabled', true);
      }
      else {
      console.log('uncheck_cliente_vigente');
          $('#cliente_nuevo').hide();
          $('#cliente_vigente').show();
          $('#fila_check_empresa').hide();
          $('#cliente_nuevo :input').prop('disabled', true);
          $('#select_customer_id').prop('disabled', false);


      }
    });

    $('#check_medidor_nuevo').on('change',function() {
        if (this.checked) {
            console.log('check_validacion_medidor_vigente_input');
            $('#medidor_nuevo').show();
            $('#medidor_vigente').hide();
            $('#medidor_nuevo :input').prop('disabled', false);
            $('#select_meter_id').prop('disabled', true);
            $('#numero_medidor').prop('disabled', false);
        }
        else {
            console.log('uncheck_validacion_medidor_vigente_input');
            $('#medidor_nuevo').hide();
            $('#medidor_vigente').show();
            $('#medidor_nuevo :input').prop('disabled', true);
            $('#select_meter_id').prop('disabled', false);
            $('#numero_medidor').prop('disabled', true);
        }
    });

    $('.select2').select2({
      placeholder: 'Seleccione un medidor'
    });

    $("#direccion_cliente_input").keyup(function() {
      var value = $(this).val();
      $("#direccion_medidor_input").val(value);
    });

});




