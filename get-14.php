<html>
    <head><title>Get y Post - Ejercicio 14</title></head>
<body>
    <form method="get">
        <select id="nivel" name="nivel">
            <option value="Iniciacion">Iniciación</option>
            <option value="Intermedio">Intermedio</option>
            <option value="Avanzado">Avanzado</option>
        </select>
        <input type="submit" value="Seleccionar"/>
    </form>

    <form method="post">
        <input name="nombre" type="text"/>
        <input name="apellidos" type="text"/>
        <input name="curso" type="text"/>
        <input name="edad" type="text"/>
        <input name="horas" type="text"/>
        <input type="submit" value="enviar"/>
    </form>

    <?php
        $nivel = $_GET['nivel'];
        $nombre = $_POST['nombre'];
        $apellidos = $_POST['apellidos'];
        $curso = $_POST['curso'];
        $edad = $_POST['edad'];
        $horas = $_POST['horas'];

        if ($nombre != "") {
            if ($edad < 18) {
                $tipoAlumno = "Alumno menor de edad";
            } else if ($edad >= 18 && $edad <= 30) {
                $tipoAlumno = "Alumno joven";
            } else {
                $tipoAlumno = "Alumno adulto";
            }

            if ($horas < 3) {
                $dedicacion = "Baja";
                $recomendacion = "Te recomendamos comenzar por un curso de iniciación.";
            } else if ($horas >= 3 && $horas <= 6) {
                $dedicacion = "Media";
                $recomendacion = "Te recomendamos un curso de nivel intermedio.";
            } else {
                $dedicacion = "Alta";
                $recomendacion = "Puedes realizar un curso avanzado.";
            }

            echo "Nombre: $nombre $apellidos <br>";
            echo "Curso: $curso <br>";
            echo "Edad: $edad <br>";
            echo "Tipo de alumno: $tipoAlumno <br>";
            echo "Dedicación: $dedicacion <br><br>";
            echo "Recomendación: <br> $recomendacion";

        } else if ($nivel != "") {
            if ($nivel == "Iniciacion") {
                echo "Cursos de nivel iniciación <br> - HTML <br> - CSS <br> - Redes";
            } else if ($nivel == "Intermedio") {
                echo "Cursos de nivel intermedio <br> - PHP <br> - JavaScript <br> - Bases de datos";
            } else {
                echo "Cursos de nivel avanzado <br> - Java <br> - Linux <br> - Ciberseguridad";
            }
        }
    ?>
</body>
</html>