<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punto 10</title>
</head>
<body>
    <h1>Palabra capicua </h1>
        <form  method="post">
        <label for="frase">ingrese una palabra</label>
        <input type="text" id="palabra" name="palabra"><br><br>
        <input type="submit" value="enviar Frase">
</body>
</html>
<?php

$palabra = $_POST["palabra"];
function esCapicua($palabra) {
    $i = 0;
    $j = strlen($palabra) - 1;

    while ($i < $j) {
        if ($palabra[$i]!== $palabra[$j]) {
            return false;
        }
        $i++;
        $j--;
    }
    return true;
}

if (esCapicua($palabra)) {
    echo "La palabra: ".$palabra." es capicúa.";
} else {
    echo "La palabra: ".$palabra." no es capicúa.";
}
?>