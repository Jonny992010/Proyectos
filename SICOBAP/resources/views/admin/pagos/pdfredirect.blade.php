<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Descargando comprobante de pago...</title>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var link = document.createElement('a');
            link.href = "{{ route('generate.pdf', ['idpago' => $idpago]) }}";
            link.download = 'comprobante.pdf';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            setTimeout(function() {
                window.location.href = "{{ route('adeudos') }}";
            }, 2000); 
        });
    </script>
</head>
<body>
    <p>Por favor, espere mientras se descarga el comprobante de pago...</p>
</body>
</html>
