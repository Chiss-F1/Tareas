<html>
    <head><title>Funciones Ej2</title></head>
<body>
    <?php
        $iva = 21;
        function precioConIva($precio, $iva){
            return $precio + ($precio * ($iva / 100));
        }
        echo precioConIva(100, $iva);
    ?>
</body>
</html>