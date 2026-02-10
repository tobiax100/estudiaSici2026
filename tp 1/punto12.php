<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punto 11</title>
</head>
<body>
    <h1>Cociente y Resto</h1>
        <form  method="post">
            <label for="number2">ingrese el primer numero</label>
            <input type="number" id="numero1" name="numero"><br><br>
            <label for="number2">ingrese el segundo numero</label>
            <input type="number" id="numero2" name="numero2"><br><br>
            <input type="submit" value="Enviar numero">
        </form>
</body>
</html>

<?php 

$n1 = $_POST["numero"];
$n2 = $_POST["numero2"];

$cociente = 0;
if($n1 > 0 && $n2 > 0){
    for($i = 0; $i < $n2;$i++){ 
        $cociente = intdiv($n1,$n2);
        $resto = $n1 % $n2;
    }
    echo  "el cociente de ".$n1 ." y ".$n2." mediante restas sucesivas es = ".$cociente."<br>";
    echo  "El resto de".$n1 ." y ".$n2." mediante restas sucesivas es = ".$resto;
}


?>