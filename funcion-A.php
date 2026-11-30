<?php
// ===== NOTAS DE LA CLASE DE DAW =====
// --- Media de cada alumno ---
$ana1 = 7;
$ana2 = 5;
$ana3 = 9;
$mediaAna = ($ana1 + $ana2 + $ana3) / 3;
echo "Ana: " . $mediaAna . "<br>";
$luis1 = 4;
$luis2 = 6;
$luis3 = 5;
$mediaLuis = ($luis1 + $luis2 + $luis3) / 3;
echo "Luis: " . $mediaLuis . "<br>";
$marta1 = 3;
$marta2 = 4;
$marta3 = 2;
$mediaMarta = ($marta1 + $marta2 + $marta3) / 3;
echo "Marta: " . $mediaMarta . "<br>";
$pablo1 = 8;
$pablo2 = 8;
$pablo3 = 10;
$mediaPablo = ($pablo1 + $pablo2 + $pablo3) / 3;
echo "Pablo: " . $mediaPablo . "<br>";
echo "<hr>";
// --- Aprobado o suspenso (nota mínima: 5) ---
if ($mediaAna >= 5) {
    echo "Ana: aprobado<br>";
} else {
    echo "Ana: suspenso<br>";
}
if ($mediaLuis >= 5) {
    echo "Luis: aprobado<br>";
} else {
    echo "Luis: suspenso<br>";
}
if ($mediaMarta >= 5) {
    echo "Marta: aprobado<br>";
} else {
    echo "Marta: suspenso<br>";
}
if ($mediaPablo >= 5) {
    echo "Pablo: aprobado<br>";
} else {
    echo "Pablo: suspenso<br>";
}
// En la recuperación la nota mínima es 4
if ($mediaMarta >= 4) {
    echo "Marta (recuperación): aprobado<br>";
} else {
    echo "Marta (recuperación): suspenso<br>";
}
echo "<hr>";
// --- Contadores ---
$aprobados = 0;
$suspensos = 0;
$aprobados = $aprobados + 1; // Ana
$aprobados = $aprobados + 1; // Luis
$suspensos = $suspensos + 1; // Marta
$aprobados = $aprobados + 1; // Pablo
echo "Aprobados: " . $aprobados . " - Suspensos: " . $suspensos . "<br>";
echo "<hr>";
// --- Intercambiar dos notas ---
$notaX = 3;
$notaY = 9;
echo "Antes: " . $notaX . " y " . $notaY . "<br>";
$aux = $notaX;
$notaX = $notaY;
$notaY = $aux;
echo "Después: " . $notaX . " y " . $notaY . "<br>";
$notaP = 6;
$notaQ = 2;
echo "Antes: " . $notaP . " y " . $notaQ . "<br>";
$aux = $notaP;
$notaP = $notaQ;
$notaQ = $aux;
echo "Después: " . $notaP . " y " . $notaQ . "<br>";
function media($n1,$n2,$n3){
    $suma = $n1 + $n2 + $n3;
    $media = $suma/3;
    return $media;
}
function resultado($nombre, $media, $minimo = 5){
    
}