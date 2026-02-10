<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/formulario.css">
    <title>Ejercicio 1</title>
</head>
<body>

<div class="container">
<form  method="post" action="recuperarDatos.php">

<label>Ingresa Nombre de la Biblioteca</label>
<input type="text" name="biblioteca" placeholder="Ingrese el Nombre">

<label>Ingrese los datos del Autor</label>
<input type="text" name="autor" placeholder="Ingrese el nombre">
<label>ingrese la nacionalidad</label>
<input type="text" name="nacionalidad" placeholder="ingrese la nacionalidad">
<label>Ingrese la Fecha de Nacimiento</label>
<input type="date" name="fechaNacimiento">

<label>Ingrese los datos del Segundo Autor</label>
<input type="text" name="autor2" placeholder="Ingrese el nombre">
<label>ingrese la nacionalidad</label>
<input type="text" name="nacionalidad2" placeholder="ingrese la nacionalidad">
<label>Ingrese la Fecha de Nacimiento</label>
<input type="date" name="fechaNacimiento2">

<label>Datos Socio</label>
<input type="text" name="socio" placeholder="ingrese un socio">
<input type="number" name="id_socio" placeholder="ingrese id del socio">

<label>Ingrese el primer Libro</label>
<input type="text" name="nombreLibro" placeholder="ingrese el nombre">
<input type="text" name="editorial" placeholder="ingrese la editorial">
<input type="number" name="añoLibro" placeholder="ingrese el año del libro">
<select name="libro_tipo" required>
    <option value="Novela">Novela</option>
    <option value="Cuento">Cuento</option>
    <option value="Historia de Terror">Ensayo</option>
    <option value="Poesia">Poesía</option>
    <option value="Comedia">Teatro</option>
    <option value="Otro">Otro</option>
</select>

<label>Ingrese el segundo Libro</label>
<input type="text" name="nombreLibro2" placeholder="ingrese el nombre">
<input type="text" name="editorial2" placeholder="ingrese la editorial">
<input type="number" name="añoLibro2" placeholder="ingrese el año del libro">
<select name="libro_tipo2" required>
    <option value="Novela">Novela</option>
    <option value="Cuento">Cuento</option>
    <option value="Historia de Terror">Ensayo</option>
    <option value="Poesia">Poesía</option>
    <option value="Comedia">Teatro</option>
    <option value="Otro">Otro</option>
</select>

<label>Datos de la copia:</label>
<input type="number"  name="copia_id"  placeholder="ingrese el id" required>
<label>Estado:</label>
    <select name="copia_estado" required>
        <option value="disponible">Disponible</option>
        <option value="prestado">Prestado</option>
</select>

<label>Datos de la segunda copia:</label>
<input type="number"  name="copia_id2"  placeholder="ingrese el id" required>
<label>Estado:</label>
    <select name="copia_estado2" required>
        <option value="disponible">Disponible</option>
        <option value="prestado">Prestado</option>
</select>

<h2>Datos del prestamo:</h2>
<label>Fecha del prestamo</label>
<select name="estadoPrestamo">
    <option value="devuelto">devuelto</option>
    <option value="activo"> activo</option>
    <option value="multa">con multa</option>
</select>
<input type="date" name="fecha_prestamo">
<input type="date" name="fecha_devolucion">
<input type="submit" value="Enviar">
</form>  
</div>




</body>
</html>