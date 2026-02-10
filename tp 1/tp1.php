<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Par e Impar</title>
</head>
<body>
    <h1>Selecciona dos numeros</h1>
        <form  method="post">
        <label for="num1">Ingrese Numero de Limite inferior:</label>
        <input type="number" id="num1" name="num1"><br><br>
        <label for="num2">Ingrese Numero de Limite superior:</label>
        <input type="number" id="num2" name="num2"><br><br>
        <input type="submit" value="Calcular">
</body>
</html>


<?php

$num1 = $_POST["num1"];
$num2 = $_POST["num2"];

if ($num1 >= $num2){
    echo "El limite superior debe ser mas grande que el inferior.";
}else {
    if ($num1 >= $num2) {
    echo "El limite inferior debe ser mas chico que el superior.";
} 
else {
    $i = $num1; 
    for ($i; $i <= $num2; $i++) {
        if ($i % 2 == 0) { 
            echo "<br>". $i ;
        }
    }
}
}

?>
