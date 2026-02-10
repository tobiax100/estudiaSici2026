<?php
require_once '../modelo/Libro.php';
require_once '../modelo/Biblioteca.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 
    $nombreBiblioteca = $_POST['nombreBiblioteca'];
    $tituloLibro1 = $_POST['tituloLibro1'];
    $autorLibro1 = $_POST['autorLibro1'];
    $isbnLibro1 = $_POST['isbnLibro1'];
    $generoLibro1 = $_POST['generoLibro1'];
    $tituloLibro2 = $_POST['tituloLibro2'];
    $autorLibro2 = $_POST['autorLibro2'];
    $isbnLibro2 = $_POST['isbnLibro2'];
    $generoLibro2 = $_POST['generoLibro2'];
    $tituloLibro3 = $_POST['tituloLibro3'];
    $autorLibro3 = $_POST['autorLibro3'];
    $isbnLibro3 = $_POST['isbnLibro3'];
    $generoLibro3 = $_POST['generoLibro3'];


    $biblioteca = new Biblioteca($nombreBiblioteca);
    $libro1 = new Libro($tituloLibro1, $autorLibro1, $isbnLibro1, $generoLibro1);
    $libro2 = new Libro($tituloLibro2, $autorLibro2, $isbnLibro2, $generoLibro2);
    $libro3 = new Libro($tituloLibro3, $autorLibro3, $isbnLibro3, $generoLibro3);

    
    $biblioteca->agregarLibro($libro1);
    $biblioteca->agregarLibro($libro2);
    $biblioteca->agregarLibro($libro3);

    echo "<pre>" . $biblioteca->listarDatos() . "</pre>";
} else {
    echo "Acceso no autorizado.";
}
?>