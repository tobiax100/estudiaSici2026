<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punto 11</title>
</head>
<body>
    <h1>Producto</h1>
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
$n2= $_POST["numero2"];

$producto = 0;
if($n1 > 0 && $n2 > 0){
    for($i = 0; $i < $n2;$i++){ 
        $producto += $n1;
    }
    echo  "el producto de ".$n1 ." y ".$n2." mediante sumas sucesivas es = ".$producto;
}




?>