<?php
require_once '../modelo/Movimiento.php';
require_once '../modelo/Cuenta.php';
require_once '../modelo/Cliente.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recuperar datos del formulario
    $nombreCliente = $_POST['nombreCliente'];
    $dniCliente = $_POST['dniCliente'];
    $numeroCuenta = $_POST['numeroCuenta'];
    $saldoInicial = $_POST['saldoInicial'];
    $tipoMov1 = $_POST['tipoMov1'];
    $montoMov1 = $_POST['montoMov1'];
    $fechaMov1 = $_POST['fechaMov1'];
    $tipoMov2 = $_POST['tipoMov2'];
    $montoMov2 = $_POST['montoMov2'];
    $fechaMov2 = $_POST['fechaMov2'];

    
    $cuenta = new Cuenta($numeroCuenta, $saldoInicial);
    $mov1 = new Movimiento($tipoMov1, $montoMov1, $fechaMov1);
    $mov2 = new Movimiento($tipoMov2, $montoMov2, $fechaMov2);
    $cuenta->agregarMovimiento($mov1);
    $cuenta->agregarMovimiento($mov2);

    // Instanciar cliente
    $cliente = new Cliente($nombreCliente, $dniCliente, $cuenta);

    echo "<pre>" . $cliente->__toString() . "</pre>";
} else {
    echo "Acceso no autorizado.";
}
?>