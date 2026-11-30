<html>
    <head><title>Funciones Ej6</title></head>
<body>
    <?php
        $descuento = 5;
        function aplicarDescuento($precio){
            global $descuento;
            return $precio + ($precio * ($descuento / 100));
        }
        function aplicarDescuentoParam($precio, $descuento){
            return $precio + ($precio * ($descuento / 100));
        }
        echo aplicarDescuento(100);
        echo "<br>";
        echo aplicarDescuentoParam(100, 5);
        // Prefiero el segundo metodo, ya que me resulta mucho mas cómodo meter los dos parametros
        // antes que modificar un parametro global, ademas que si el codigo es muy amplio puede que la variable
        // no la encuentres tan facilmente entre todas las lineas de codigo.
    ?>
</body>
</html>