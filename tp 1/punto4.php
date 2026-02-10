<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punto 4</title>
</head>
<body>
    <h1>Selecciona dos numeros</h1>
        <form  method="post">
        <label for="num1">Ingrese Numero de Limite inferior:</label>
        <input type="number" id="num1" name="num1"><br><br>
        <input type="submit" value="Calcular">
</body>
</html>


<?php

$num1 = $_POST["num1"];

$contador = 0;
for($i = 0; $i <= 100;$i++){
    if($i % $num1 == 0){
        $contador ++;
        
    }
};
echo "la cantidad de numeros entre 0 y 100 de ".$num1." es de: ".$contador;

?>
