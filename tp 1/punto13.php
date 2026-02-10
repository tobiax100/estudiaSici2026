<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punto 13</title>
</head>
<body>
    <h1>Factorial</h1>
        <form  method="post">
            <label for="number2">ingrese el primer numero</label>
            <input type="number" id="numero1" name="numero"><br><br>
            <input type="submit" value="Calcular Factorial">
        </form>
</body>
</html>
<?php 
 $n1 = $_POST["numero"];

if($n1 < 0){
    echo "El numero debe ser positivo";
}else{
    $factorial = 1;
    for($i = 1 ;$i <= $n1;$i++){
        $factorial *=$i;
    }
    echo "el factorial del numero : ".$n1." es : ".$factorial;
}

?>