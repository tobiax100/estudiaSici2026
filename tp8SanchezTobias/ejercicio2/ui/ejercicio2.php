<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/formulario.css">
    <title>Ejercicio 2</title>
</head>
<body>

<h1>Datos de la Persona</h1>
<form action="recuperarDatos.php" method="post">
    <label>Nombre:</label>
    <input type="text" name="nombre" placeholder="ingresa su nombre">
    <label>Apellido:</label>
    <input type="text" name="apellido" placeholder="ingresa su apellido">
    <label>Edad:</label>
    <input type="number" name="edad" placeholder="ingrese su edad">
    <label>Peso:</label>
    <input type="number" name="peso" step="0.1" placeholder="ingrese su peso">
    <label>Altura:</label>
    <input type="number" name="altura" step="0.1" min="0.5" max="2.5" placeholder="ingrese su altura">
    <input type="submit" value="Enviar"></input>

</form>
    
</body>
</html>