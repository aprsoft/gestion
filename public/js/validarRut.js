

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