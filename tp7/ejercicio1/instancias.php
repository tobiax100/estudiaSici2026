<?php 

require_once('ejercicio1.php');

$nombreEmpresa =$_POST['empresa'];
$nombreCliente=$_POST['cliente'];
$edadCliente =$_POST['edad_cliente'];
$nombreEmpleado1 = $_POST['empleado1'];
$edadEmpleado1=$_POST['edad_empleado1'];
$puestoEmpleado1 =$_POST['puesto_empleado1'];
$nombreEmpleado2 = $_POST['empleado2'];
$edadEmpleado2 = $_POST['edad_empleado2'];
$puestoEmpleado2 =$_POST['puesto_empleado1'];


$empresa = new Empresa($nombreEmpresa);

    $cliente = new Cliente($nombreCliente,$edadCliente);

    $empleado = new Empleado($nombreEmpleado1,$edadEmpleado1,$puestoEmpleado1);
    $empleado2 = new Empleado($nombreEmpleado2,$edadEmpleado2,$puestoEmpleado2);
    
    $empresa->añadirCliente($cliente);
    $empresa->asignarEmpleado($empleado);
    $empresa->asignarEmpleado($empleado2);
    $empresa->mostrarDatos();

?>