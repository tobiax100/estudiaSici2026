<?php
require_once '../modelo/Camion.php';
require_once '../modelo/Auto.php';
require_once '../modelo/Moto.php';
require_once '../modelo/EstacionPeaje.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombreEstacion = $_POST['nombreEstacion'];
    $matriculaCamion = $_POST['matriculaCamion'];
    $ejesCamion = $_POST['ejesCamion'];
    $matriculaAuto = $_POST['matriculaAuto'];
    $puertasAuto = $_POST['puertasAuto'];
    $matriculaMoto = $_POST['matriculaMoto'];
    $cilindradaMoto = $_POST['cilindradaMoto'];

    
    $estacion = new EstacionPeaje($nombreEstacion);
    $camion = new Camion($matriculaCamion, $ejesCamion);
    $auto = new Auto($matriculaAuto, $puertasAuto);
    $moto = new Moto($matriculaMoto, $cilindradaMoto);

    
    $estacion->registrarPaso($camion);
    $estacion->registrarPaso($auto);
    $estacion->registrarPaso($moto);

    // Mostrar datos
    echo "<pre>" . $estacion->__toString() . "</pre>";
} else {
    echo "Acceso no autorizado.";
}
?>