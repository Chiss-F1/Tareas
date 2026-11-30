<html>
    <head><title>Funciones Ej4</title></head>
<body>
    <?php
        $numero = 2;
        function incrementa(&$numero){
            $numero++;
        }
        incrementa($numero);
        echo $numero;
    ?>
</body>
</html>