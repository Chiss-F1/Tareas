<html>
    <head><title>Funciones Ej5</title></head>
<body>
    <?php
        $tipo = "con leche";
        function cafe(&$tipo){
            return "Preparando café " . $tipo;
        }
        echo cafe($tipo);
    ?>
</body>
</html>