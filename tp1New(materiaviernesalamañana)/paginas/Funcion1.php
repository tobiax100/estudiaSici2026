<?php 
require_once(__DIR__.'/../HelperSession.php');

HelperSession::verificaAutorizacion("Funcion1.php");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/funcion.css">
    <title>Pagina 1</title>
</head>
<body>

<div class="centro">
    <p> Funcion 1</p></div>
<a href="../ui/home.php">Volver a Menu</a>

</body>
</html>