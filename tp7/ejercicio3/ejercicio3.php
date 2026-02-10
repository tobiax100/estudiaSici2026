<?php 

require_once('cuenta.php');

$balance =$_POST['balance'];
$cantCuentas=$_POST['cantCuentas'];
$userId=$_POST['userId'];
$extracciones=$_POST['extracciones'];

$balance2=$_POST['balance2'];
$cantCuentas2=$_POST['cantCuentas2'];
$userId2=$_POST['userId2'];
$extracciones2=$_POST['extracciones2'];;

$balance3=$_POST['balance3'];
$cantCuentas3=$_POST['cantCuentas3'];
$userId3=$_POST['userId3'];
$descubierto=$_POST['descubierto'];

$balance4=$_POST['balance4'];
$cantCuentas4=$_POST['cantCuentas4'];
$userId4=$_POST['userId4'];
$extracciones4=$_POST['extracciones4'];

$cuenta1 = new CajaAhorro($balance,$cantCuentas,$userId,$extracciones);
$cuenta2 = new CajaAhorro($balance2,$cantCuentas2,$userId2,$extracciones2);;
$cuenta2 = $cuenta1;
/* sobre cuenta2 ahora se pueden hacer 5 extracciones, porque  ahora ambas variables estan en la misma ubicacion de memoria*/
echo "<div class='info-box'>";
echo "<p><strong>Cuenta 1 extracciones máximas permitidas:</strong> " . $cuenta1->getCantidadExtracciones() . "</p>";
echo "<p><strong>Cuenta 2 extracciones máximas permitidas:</strong> " . $cuenta2->getCantidadExtracciones() . "</p>";
echo "</div>";

$cuenta3 = new CuentaCorriente($balance3,$cantCuentas3,$userId3,$descubierto);
//aca se ejecuto el metodo sobreescrito de la clase hija(o sea el metodo extraer en cuenta corriente)
$cuenta3->extraer(300);
echo "<div class='cuenta-box'>{$cuenta3}</div>";
//aca se ejecuto el metodo sobreescrito de la clase hija(metodo extraer de CajaAhorro)
$cuenta4 = new CajaAhorro($balance4,$cantCuentas4,$userId4,$extracciones4);
$cuenta4->extraer(200);
echo "<div class='cuenta-box'>{$cuenta4}</div>";


?>