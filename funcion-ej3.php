<html>
    <head><title>Funciones Ej3</title></head>
<body>
    <?php
        $suma = 0;
        $producto = 0;
        function operaciones($num1, $num2, &$suma, &$producto){
            $suma = $num1 + $num2;
            $producto = $num1 * $num2;
        }
        operaciones(4, 5, $suma, $producto);
        echo "Suma: ". $suma . "<br>" . "Producto: ". $producto;
    ?>
</body>
</html>