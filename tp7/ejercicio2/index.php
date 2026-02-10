<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 2</title>
</head>
<body>
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/styles.css">
    <title>Empresa</title>
</head>
<body>
    <header></header>

    <div class="container">
    <h1>Ejercicio número 2</h1>
    <form method="post" action="ejercicio2.php">
        <h2>Datos de los Estudiantes</h2>
        <div class="input-box">
            <label for="estudiante1">Ingrese el nombre del Primer Estudiante:</label>
            <input type="text" name="estudiante1" placeholder="Ingrese Nombre" required>
        </div>
        <div class="input-box">
            <label for="apellidoestudiante1">Ingrese el apellido del Primer Estudiante:</label>
            <input type="text" name="apellidoEstudiante1" placeholder="Ingrese Apellido" required>
        </div>

        <div class="input-box">
            <label for="edad_estudiante1">Edad del Primer Estudiante:</label>
            <input type="number" name="edad_estudiante1" placeholder="Ingrese la edad" required>
        </div>
        

        <div class="input-box">
            <label for="estudiante2">Ingrese el nombre del Primer Estudiante:</label>
            <input type="text" name="estudiante2" placeholder="Ingrese Nombre" required>
        </div>
        <div class="input-box">
            <label for="apellidoestudiante2">Ingrese el apellido del Primer Estudiante:</label>
            <input type="text" name="apellidoEstudiante2" placeholder="Ingrese Apellido" required>
        </div>

        <div class="input-box">
            <label for="edad_estudiante2">Edad del Primer Estudiante:</label>
            <input type="number" name="edad_estudiante2" placeholder="Ingrese la edad" required>
        </div>

        <input class="btn-enviar" type="submit" value="Enviar">
    </form>
</div>
    <footer></footer> 
</body>
</html>