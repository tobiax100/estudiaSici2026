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
        <label for="num1">Ingrese el primer numero:</label>
        <input type="number" id="num1" name="num1"><br><br>
        <label for="num2">Ingrese el segundo numero:</label>
        <input type="number" id="num2" name="num2"><br><br>
        <input type="submit" value="Calcular">
</body>
</html>


<?php

$num1 = $_POST["num1"];
$num2 = $_POST["num2"];

if($num1 >= $num2){
    echo "el primer numero es mayor o igual que el segundo, ingrese otro numero";
}else{
    $contador= 0;
    $pares = 0;

    for($i = $num1; $i <= $num2;$i++){
    echo $i."<br>";
    $cantidad++;

    if($i %2 == 0){
        $pares++;
    }
    
    
 }
}
echo "la cantidad de numeros entre".$num1 ." y ".$num2."es = ".$cantidad."<br>";
echo "la cantidad de pares son : " .$pares

?>
