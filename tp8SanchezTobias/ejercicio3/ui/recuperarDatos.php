<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/datos.css">
    <title>Ejercicio 3 informacion</title>
</head>
<body>
    
<div class="contenedor-principal">
    <h1>Informacion de Estudiante y Profesor</h1>

<?php 

require_once '../modelo/Direccion.php';
require_once '../modelo/Telefono.php';
require_once '../modelo/Persona.php';
require_once '../modelo/Estudiante.php';
require_once '../modelo/Asignatura.php';
require_once '../modelo/Profesor.php';

//datos estu
$nombreEstudiante= $_POST['nombreEstudiante'];
$apellidoEstudiante=$_POST['apellidoEstudiante'];
$dniEstudiante =$_POST['dniEstudiante'];
$id_estudiante = $_POST['id_estudiante'];
$carrera = $_POST['carrera'];
//direccion estudiante

$calleEstudiante =$_POST['calleEstudiante'];
$numeroEstudiante=$_POST['numeroEstudiante'];
$ciudadEstudiante=$_POST['ciudadEstudiante'];
$cpEstudiante=$_POST['cpEstudiante'];
$paisEstudiante =$_POST['paisEstudiante'];

//tel estudiante
$tipoTelEstudiante =$_POST['tipoTelEstudiante'];
$codigoDeAreaEstudiante=$_POST['codigoDeAreaEstudiante'];
$numeroTelEstudiante =$_POST['numeroTelEstudiante'];

//datos del profesor
$profesor_nombre=$_POST['profesor_nombre'];
$profesor_apellido =$_POST['profesor_apellido'];
$profesor_dni =$_POST['profesor_dni'];
//direccion prof
$profesor_calle =$_POST['profesor_calle'];
$profesor_numero=$_POST['profesor_numero'];
$profesor_ciudad=$_POST['profesor_ciudad'];
$profesor_cp=$_POST['profesor_cp'];
$profesor_pais =$_POST['profesor_pais'];
//telefeno prof
$profesor_tipo=$_POST['profesor_tipo'];
$profesorCodigoArea=$_POST['profesor_codigo_area'];
$profesor_numeroTel=$_POST['profesor_numeroTel'];

//asignatura
$asignatura_nombre =$_POST['asignatura_nombre'];
$asignatura_descripcion=$_POST['asignatura_descripcion'];
$asignatura = new Asignatura($asignatura_nombre,$asignatura_descripcion);

$direccionEstudiante= new Direccion($calleEstudiante,$numeroEstudiante,$ciudadEstudiante,$cpEstudiante,$paisEstudiante);
$telefonoEstudiante = new Telefono($tipoTelEstudiante,$codigoDeAreaEstudiante,$numeroTelEstudiante);
$estudiante = new Estudiante($nombreEstudiante,$apellidoEstudiante,$dniEstudiante,$direccionEstudiante,$telefonoEstudiante,$id_estudiante,$carrera);


$direccionProfesor= new Direccion($profesor_calle,$profesor_numero,$profesor_ciudad,$profesor_cp,$profesor_pais);
$telefonoProfesor= new Telefono($profesor_tipo,$profesorCodigoArea,$profesor_numeroTel);
$profesor = new Profesor($profesor_nombre,$profesor_apellido,$profesor_dni,$direccionProfesor,$telefonoProfesor,$asignatura); 


?>


<section class="tarjeta tarjeta-estudiante">
        <h2>Información del Estudiante</h2>
        <?php $estudiante->mostrarDatos(); ?>
</section>

<section class="tarjeta tarjeta-profesor">
    <h2>Información del Profesor</h2>
        <?php $profesor->mostrarDatos(); ?>
</section>

<section class="tarjeta tarjeta-asignatura">
    <h2>Asignatura</h2>
        <?php $asignatura->mostrarDatos(); ?>
</section>
</div>


</body>
</html>

