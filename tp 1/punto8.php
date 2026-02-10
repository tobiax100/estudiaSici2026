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
        <label for="frase">Ingrese una frase no mayor a 20 caracteres:</label>
        <input type="text" id="frase" name="frase"><br><br>
        <input type="submit" value="enviar Frase">
</body>
</html>

<?php 

$frase = $_POST["frase"];


if(strlen($frase) > 20){
    echo "La frase debe ser mas corta";
}else{
    $cantidadVocal =0;
    $vocales = ["a","e","i","o","u","A","E","I","O","U"];

    for($i = 0; $i <strlen($frase); $i++){
        if(in_array($frase[$i],$vocales)){
            $cantidadVocal++;
        };
    };
    echo "la cantidad de vocales son: ".$cantidadVocal ;
}
?>