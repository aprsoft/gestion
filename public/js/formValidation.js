
  
$(function () {

    $('#rut').on('input', function () {

        const limpio = $(this).val().replace(/[^0-9kK]/g, '');
        const formateado = formatearRUT(limpio);

        $('#valid-icon').hide();
        $('#invalid-icon').hide();

        $(this).val(formateado);

        if (limpio.length >= 2) {
            if (validarRUT(formateado)) {
                $('#valid-icon').show();
                $(this).addClass('valid').removeClass('invalid');
            } else {
                $('#invalid-icon').show();
                $(this).addClass('invalid').removeClass('valid');
            }
        } else {
            $(this).removeClass('valid invalid');
        }  

    });

    $('#check_empresa').on('change',function() {

        $('#valid-icon').hide();
        $('#invalid-icon').hide();
        $('input').removeClass('valid invalid');
        $('#fila_datos :input').val(''); 

    if (this.checked) {
        $('#fila_apellido_paterno').hide();
        $('#fila_apellido_materno').hide();
        $('#label_razon_social').html('Razon Social');
        $('#label_rol').html('R.U.T');
        $('#label_telefono_fijo').html('Telefono Comercial');
        $('#fila_apellido_paterno :input').prop('disabled', true);
        $('#fila_apellido_materno :input').prop('disabled', true);                        
    }else {
        $('#fila_apellido_paterno').show();
        $('#fila_apellido_materno').show();
        $('#label_razon_social').html('Nombres');
        $('#label_rol').html('R.U.N');
        $('#label_telefono_fijo').html('Telefono Fijo');
        $('#fila_apellido_paterno :input').prop('disabled', false);
        $('#fila_apellido_materno :input').prop('disabled', false);              
    }


    }); 

    $('#rut').on('keyup input', function () {
        const rutValido = validarRUT($(this).val());

        // Encuentra el botón submit dentro del mismo formulario que el input
        $(this).closest('form').find('button[type="submit"]').prop('disabled', !rutValido);
    });

    $('.numero').on('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    $('input[type="text"]').on('input', function () {
        this.value = this.value.toUpperCase();
    });

    function formatearRUT(rut) {
        rut = rut.replace(/[^0-9kK]/g, '');

        if (rut.length <= 1) return rut;

        const cuerpo = rut.slice(0, -1);
        const dv = rut.slice(-1).toUpperCase();

        let cuerpoFormateado = '';
        for (let i = cuerpo.length - 1, j = 1; i >= 0; i--, j++) {
            cuerpoFormateado = cuerpo[i] + cuerpoFormateado;
            if (j % 3 === 0 && i !== 0) {
                cuerpoFormateado = '.' + cuerpoFormateado;
            }
        }

        return `${cuerpoFormateado}-${dv}`;
    }

    function validarRUT(rut) {
        rut = rut.replace(/\./g, '').replace(/-/g, '').toUpperCase();

        if (!/^[0-9]+[0-9K]$/.test(rut)) return false;

        const cuerpo = rut.slice(0, -1);
        const dv = rut.slice(-1);

        let suma = 0;
        let multiplo = 2;

        for (let i = cuerpo.length - 1; i >= 0; i--) {
            suma += parseInt(cuerpo[i]) * multiplo;
            multiplo = multiplo === 7 ? 2 : multiplo + 1;
        }

        const dvEsperado = 11 - (suma % 11);
        let dvCalculado = '';

        if (dvEsperado === 11) {
            dvCalculado = '0';
        } else if (dvEsperado === 10) {
            dvCalculado = 'K';
        } else {
            dvCalculado = dvEsperado.toString();
        }

        return dv === dvCalculado;
    }


});
