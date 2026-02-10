<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punto 5</title>
</head>
<body>
    <h1>Selecciona dos numeros</h1>
        <form  method="post">
        <label for="num1">Ingrese Numero para ver la tabla de multiplicar</label>
        <input type="number" id="num1" name="num1"><br><br>
        <input type="submit" value="Calcular">
</body>
</html>


<?php

$num1 = $_POST["num1"];


for($i = 1; $i <= 10 ;$i++){
    $resultado = $num1 * $i;
    echo $num1." x " .$i ." = ".$resultado ."<br>";
};


?>
