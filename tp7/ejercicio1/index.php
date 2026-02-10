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
    <h1>Ejercicio numero 1</h1>
    <form method="post" action="instancias.php">
        <div class="input-box">
            <label for="empresa">Ingrese Nombre de la empresa:</label>
            <input type="text" name="empresa" placeholder="Ejemplo: Starbucks" required>
        </div>

        <h2>Datos del Cliente</h2>
        <div class="input-box">
            <label for="cliente">Ingrese Nombre del Cliente:</label>
            <input type="text" name="cliente" placeholder="Ingrese un Cliente" required>
        </div>
        <div class="input-box">
            <label for="edad_cliente">Edad del Cliente:</label>
            <input type="number" name="edad_cliente" placeholder="Ingrese la edad" required>
        </div>


        <h2>Datos de los Empleados</h2>
        <div class="input-box">
            <label for="empleado1">Ingrese Nombre del Primer Empleado:</label>
            <input type="text" name="empleado1" placeholder="Ingrese primer Empleado" required>
        </div>
        <div class="input-box">
            <label for="edad_empleado1">Edad del Primer Empleado:</label>
            <input type="number" name="edad_empleado1" placeholder="Ingrese la edad" required>
        </div>
        <div class="input-box">
            <label for="puesto_empleado1">Puesto del Primer Empleado:</label>
            <input type="text" name="puesto_empleado1" placeholder="Ejemplo: cajero" required>
        </div>

        <div class="input-box">
            <label for="empleado2">Ingrese Nombre del Segundo Empleado:</label>
            <input type="text" name="empleado2" placeholder="Ingrese segundo Empleado" required>
        </div>
        <div class="input-box">
            <label for="edad_empleado2">Edad del Segundo Empleado:</label>
            <input type="number" name="edad_empleado2" placeholder="Ingrese la edad" required>
        </div>
        <div class="input-box">
            <label for="puesto_empleado2">Puesto del Segundo Empleado:</label>
            <input type="text" name="puesto_empleado2" placeholder="Ejemplo: Atencionn al cliente" required>
        </div>

        <input class="btn-enviar" type="submit" value="Enviar">
    </form>
</div>
    <footer></footer> 
</body>
</html>