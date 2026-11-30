<?php
$meses = ["enero", "febrero", "marzo", "abril", "mayo", "junio",
          "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre"];

echo $meses[0] . "<br>";                  // primero: enero
echo $meses[6] . "<br>";                  // séptimo: julio
echo $meses[count($meses) - 1] . "<br>";  // último: diciembre

// 1. Índice a índice
$colores1[0] = "rojo";
$colores1[1] = "verde";
$colores1[2] = "azul";

// 2. Con [] vacío (PHP usa el siguiente índice libre)
$colores2 = [];
$colores2[] = "rojo";   // índice 0
$colores2[] = "verde";  // índice 1
$colores2[] = "azul";   // índice 2

// 3. Con la función array()
$colores3 = array("rojo", "verde", "azul");

// 4. Con corchetes (forma recomendada)
$colores4 = ["rojo", "verde", "azul"];

echo "<pre>";
var_dump($colores1);
var_dump($colores2);
var_dump($colores3);
var_dump($colores4);
echo "</pre>";

$alumno = [
    "nombre"    => "Ane",
    "apellidos" => "Etxeberria",
    "edad"      => 20,
    "ciclo"     => "DAW",
    "curso"     => "2.º"
];

// Forma 1: concatenando con el punto
echo $alumno["nombre"] . " " . $alumno["apellidos"] . " tiene " . $alumno["edad"] .
     " años y estudia " . $alumno["curso"] . " de " . $alumno["ciclo"] . "<br>";

// Forma 2: con llaves {} dentro de las comillas dobles
echo "{$alumno['nombre']} {$alumno['apellidos']} tiene {$alumno['edad']} años y estudia {$alumno['curso']} de {$alumno['ciclo']}<br>";

$productos = [
    "pan"    => 0.90,
    "leche"  => 1.15,
    "huevos" => 2.30,
    "arroz"  => 1.40,
    "cafe"   => 3.50
];

echo "<pre>";
echo "1) Array inicial (5 productos):\n";
print_r($productos);

// Añadir un sexto producto: clave nueva => valor
$productos["aceite"] = 4.25;
echo "\n2) Después de añadir aceite:\n";
print_r($productos);

// Cambiar el precio de uno que ya existe: misma clave, valor nuevo
$productos["leche"] = 1.25;
echo "\n3) Después de subir la leche a 1.25:\n";
print_r($productos);

// Borrar uno con unset()
unset($productos["arroz"]);
echo "\n4) Después de borrar arroz:\n";
print_r($productos);
echo "</pre>";

$buscar = "pan";

// Forma 1: array_key_exists()
if (array_key_exists($buscar, $productos)) {
    echo "El $buscar cuesta " . number_format($productos[$buscar], 2, ",", ".") . " €<br>";
} else {
    echo "No tenemos $buscar<br>";
}

// Forma 2: operador ?? (valor por defecto si la clave no existe)
echo $productos[$buscar] ?? "No tenemos $buscar";
echo "<br>";