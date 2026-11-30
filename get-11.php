<html>
    <head><title>Get y Post - Ejercicio 11</title></head>
<body>
    <form method="get">
        <input name="producto" type="text"/>
        <input type="submit" value="enviar"/>
    </form>
    <form method="post">
        <input name="nombre" type="text"/>
        <input name="correo" type="text"/>
        <input name="ciudad" type="text"/>
        <input type="submit" value="enviar"/>
    </form>
    <?php
        $producto = $_GET['producto'];
        $nombre = $_POST['nombre'];
        $correo = $_POST['correo'];
        $ciudad = $_POST['ciudad'];

        if ($nombre != "") {
            $mensaje = "Nombre: $nombre <br> Correo: $correo <br> Ciudad: $ciudad";
            echo $mensaje;
        } else if ($producto != "") {
            $mensaje = "Producto buscado: $producto";
            echo $mensaje;
        }
    ?>
</body>
</html>