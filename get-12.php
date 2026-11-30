<html>
    <head><title>Get y Post - Ejercicio 12</title></head>
<body>
    <form method="get">
        <input name="nombreBuscar" type="text"/>
        <input type="submit" value="enviar"/>
    </form>
    <form method="post">
        <input name="nombre" type="text"/>
        <input name="apellidos" type="text"/>
        <input name="edad" type="text"/>
        <input name="correo" type="text"/>
        <input type="submit" value="enviar"/>
    </form>
    <?php
        $nombreBuscar = $_GET['nombreBuscar'];
        $nombre = $_POST['nombre'];
        $apellidos = $_POST['apellidos'];
        $edad = $_POST['edad'];
        $correo = $_POST['correo'];

        if ($nombre != "") {
            $mensaje = "Nombre: $nombre <br> Apellidos: $apellidos <br> Edad: $edad <br> Correo: $correo <br>";
            echo $mensaje;

            if ($edad < 18){
                echo "Menor de edad";
            } else if ($edad >= 18 && $edad <= 64){
                echo "Adulto";
            } else {
                echo "Senior";
            }
        } else if ($nombreBuscar != "") {
            $mensaje = "Buscando usuario: $nombreBuscar";
            echo $mensaje;
        }
    ?>
</body>
</html>