<?php 

require_once('figuraGeometrica.php');

$triangulox=$_POST['triangulo_x'];
$trianguloy=$_POST['triangulo_y'];
$base=$_POST['base'];
$altura=$_POST['altura'];

$rectangulox=$_POST['rectangulo_x'];
$rectanguloy=$_POST['rectangulo_y'];
$rectanguloAncho=$_POST['ancho'];
$rectanguloAlto=$_POST['alto'];

$circulox =$_POST['circulo_x'];
$circuloy=$_POST['circulo_y'];
$radio=$_POST['radio'];


$circulo = new Circulo($circulox,$circuloy,$radio);
$circulo->dibujar();

$triangulo = new Triangulo($triangulox,$trianguloy,$base,$altura);
$triangulo->dibujar();
echo "<div class='dibujo'> superficie de Triangulo :".$triangulo->getSuperficie()."</div>";


$rectangulo = new Rectangulo($rectangulox,$rectanguloy,$rectanguloAncho,$rectanguloAlto);
$rectangulo->dibujar();


//la superclase de rectangulo es figuraGeometrica
//figuraGeometrica no tiene superClase, es la superClase
?>