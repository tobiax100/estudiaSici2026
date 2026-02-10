<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/datos.css">
    <title>Informacion de la persona</title>
</head>

<body>
    <div class="contenedor">
        <?php
        require_once '../modelo/Persona.php';
        
        $nombre = $_POST['nombre'];
        $apellido = $_POST['apellido'];
        $edad = $_POST['edad'];
        $peso = $_POST['peso'];
        $altura = $_POST['altura'];

        $persona = new Persona($nombre, $apellido, $edad, $peso, $altura);
        
        echo "<h1>Información de la Persona</h1>";
        echo "<div class='card-persona'>";
        echo $persona->mostrarDatos();
        echo "</div>";
        ?>
    </div>
</body>
</html>
