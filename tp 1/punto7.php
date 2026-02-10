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
        <label for="frase">ingrese el radio:</label>
        <input type="number" id="radio" name="radio"><br><br>
        <input type="submit" value="calcular">
</body>
</html>
<?php

echo "Ingrese el radio del círculo: ";
$radio = $_POST['radio']; 


$longitud = 2 * 3.14 * $radio;

//pow para calcular la potencia de radio y asi tengo ela area
$area = 3.14 * pow($radio, 2);

echo "La longitud de la circunferencia es: " . $longitud . "<br>";
echo "El área del círculo es: " . $area;
?>