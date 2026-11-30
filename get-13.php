<html>
    <head><title>Get y Post - Ejercicio 13</title></head>
<body>
    <form method="get">
        <select id="genero" name="genero">
            <option value="Accion">Acción</option>
            <option value="Comedia">Comedia</option>
            <option value="Ciencia ficcion">Ciencia ficción</option>
            <option value="Terror">Terror</option>
        </select>
        <input type="submit" value="Seleccionar"/>
    </form>

    <form method="post">
        <input name="nombre" type="text"/>
        <input name="pelicula" type="text"/>
        <input name="entradas" type="text"/>
        <select id="tipo" name="tipo">
            <option value="Normal">Normal</option>
            <option value="Estudiante">Estudiante</option>
            <option value="Jubilado">Jubilado</option>
        </select>
        <input type="submit" value="enviar"/>
    </form>

    <?php
        $genero = $_GET['genero'];
        $nombre = $_POST['nombre'];
        $pelicula = $_POST['pelicula'];
        $entradas = $_POST['entradas'];
        $tipo = $_POST['tipo'];

        if ($nombre != "") {
            if ($entradas <= 0) {
                echo "La cantidad de entradas no es válida";
            } else {
                $precioEntrada = 8;
                $precioBase = $precioEntrada * $entradas;

                if ($tipo == "Estudiante") {
                    $descuento = $precioBase * 0.25;
                } else if ($tipo == "Jubilado") {
                    $descuento = $precioBase * 0.40;
                } else {
                    $descuento = 0;
                }

                $precioTotal = $precioBase - $descuento;

                echo "Nombre: $nombre <br>";
                echo "Película: $pelicula <br>";
                echo "Precio de una entrada: $precioEntrada € <br>";
                echo "Entradas: $entradas <br>";
                echo "Tipo: $tipo <br>";
                echo "Descuento aplicado: $descuento € <br>";
                echo "Precio total: $precioTotal €";

                if ($entradas >= 5) {
                    echo "<br> Reserva para un grupo numeroso.";
                }
            }
        } else if ($genero != "") {
            $mensaje = "Consultando género: $genero <br>";
            echo $mensaje;

            if ($genero == "Accion") {
                echo "Películas disponibles: John Wick, Mad Max, Gladiator";
            } else if ($genero == "Comedia") {
                echo "Películas disponibles: Superbad, Scary Movie, Deadpool";
            } else if ($genero == "Ciencia ficcion") {
                echo "Películas disponibles: Interestelar, Matrix, Dune";
            } else {
                echo "Películas disponibles: Scream, Expediente Warren, It";
            }
        }
    ?>
</body>
</html>