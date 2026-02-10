<?php
require_once '../modelo/Producto.php';
require_once '../modelo/Cliente.php';
require_once '../modelo/ItemFactura.php';
require_once '../modelo/Factura.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recuperar datos del formulario
    $numeroFactura = $_POST['numeroFactura'];
    $fechaFactura = $_POST['fechaFactura'];
    $nombreCliente = $_POST['nombreCliente'];
    $dniCliente = $_POST['dniCliente'];
    $emailCliente = $_POST['emailCliente'];
    $nombreProd1 = $_POST['nombreProd1'];
    $precioProd1 = $_POST['precioProd1'];
    $cantidadItem1 = $_POST['cantidadItem1'];
    $nombreProd2 = $_POST['nombreProd2'];
    $precioProd2 = $_POST['precioProd2'];
    $cantidadItem2 = $_POST['cantidadItem2'];
    $nombreProd3 = $_POST['nombreProd3'];
    $precioProd3 = $_POST['precioProd3'];
    $cantidadItem3 = $_POST['cantidadItem3'];

    $cliente = new Cliente($nombreCliente, $dniCliente, $emailCliente);

    $factura = new Factura($numeroFactura, $fechaFactura, $cliente);

 
    $prod1 = new Producto($nombreProd1, $precioProd1);
    $item1 = new ItemFactura($prod1, $cantidadItem1);
    $factura->agregarItem($item1);

    $prod2 = new Producto($nombreProd2, $precioProd2);
    $item2 = new ItemFactura($prod2, $cantidadItem2);
    $factura->agregarItem($item2);

    $prod3 = new Producto($nombreProd3, $precioProd3);
    $item3 = new ItemFactura($prod3, $cantidadItem3);
    $factura->agregarItem($item3);

  
    echo "<pre>" . $factura->__toString() . "</pre>";
} else {
    echo "Acceso no autorizado.";
}
?>