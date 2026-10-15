<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Imprimiendo Comprobante</title>
</head>
<body>
    <iframe id="pdfFrame"
            src="{{ route('prints.payment.voucher', $payment->id) }}"
            style="width:0;height:0;border:0; visibility: hidden;"
            onload="printPDF()">
    </iframe>

    <script>
        function printPDF() {
            const frame = document.getElementById('pdfFrame');
            frame.contentWindow.focus();
            frame.contentWindow.print();

            // Opcional: redireccionar luego de imprimir
            setTimeout(() => {
                window.location.href = "{{ route('payments.index') }}";
            }, 5000); // espera 5 segundos
        }
    </script>
</body>
</html>
