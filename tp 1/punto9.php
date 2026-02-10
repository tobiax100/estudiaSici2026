<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punto 10</title>
</head>
<body>
    <h1>FIBONACCI</h1>
        <form  method="post">
            <label for="fibonacci">ingrese un numero entero positivo</label>
            <input type="number" id="numero1" name="numero"><br><br>
            <input type="submit" value="Enviar numero">
        </form>
</body>
</html>
<?php 

$numero = $_POST["numero"];

function fibonacci($numero) {
    if ($numero < 2) {
        return $numero;
    } else {
        return fibonacci($numero - 1) + fibonacci($numero - 2);
    }
}
    for ($i = 0; $i <= $numero; $i++) {
        echo fibonacci($i) . " - ";
    }

?>