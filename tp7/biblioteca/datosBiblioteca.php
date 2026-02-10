<?php 

$biblioteca =$_POST['biblioteca'];

$titulo=$_POST['titulo'];
$autor=$_POST['autor'];
$añoPub=$_POST['añoPub'];
$editorial=$_POST['editorial'];
$reBibliografia=$_POST['reBibliografia'];

$titulo2=$_POST['titulo2'];
$autor2=$_POST['autor2'];
$añoPub2=$_POST['añoPub2'];
$editorial2=$_POST['editorial2'];
$reBibliografia2=$_POST['reBibliografia2'];





require_once('biblioteca.php');
$libro = new Libro($titulo,$autor,$añoPub,$editorial,$reBibliografia);
     $libro->Imprimir();
     $libro1 = new Libro($titulo2,$autor2,$añoPub2,$editorial2,$reBibliografia2);
     $libro1->Imprimir();
     $biblioteca = new Biblioteca($biblioteca);
     $biblioteca->añadirLibro($libro);
     $biblioteca->añadirLibro($libro1);
     $biblioteca->listarLibro();

?>