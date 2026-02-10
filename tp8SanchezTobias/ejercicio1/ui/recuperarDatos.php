<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos de Biblioteca</title>
    <link rel="stylesheet" href="../css/datos.css">
</head>
<body>
    <div class="contenedor-principal">
        <h1>Sistema de Biblioteca</h1>
        
        <?php
        require_once('../modelo/biblioteca.php');
        //el punto 1-A
        $nameBiblioteca = $_POST['biblioteca'];
        $biblioteca1 = new Biblioteca($nameBiblioteca);
        ?>

        <section class="seccion-datos">
            <h2>Biblioteca</h2>
            <div class="tarjeta">
                <?php $biblioteca1->mostrarDatos(); ?>
            </div>
        </section>

        <?php
        //ek punto 1-B
        require_once('../modelo/autor.php');
        $nameAutor =$_POST['autor'];
        $nacionalidad=$_POST['nacionalidad'];
        $fechaNacimiento = $_POST['fechaNacimiento'];

        $nameAutor2 =$_POST['autor2'];
        $nacionalidad2=$_POST['nacionalidad2'];
        $fechaNacimiento2 = $_POST['fechaNacimiento2'];
        $autor = new Autor($nameAutor,$nacionalidad,new DateTime($fechaNacimiento));
        $autor2 =new Autor($nameAutor2,$nacionalidad2,new DateTime($fechaNacimiento2));
        ?>

        <section class="seccion-datos">
            <h2>Autores</h2>
            <div class="tarjeta">
                <?php $autor->mostrarDatos(); ?>
            </div>
            <div class="tarjeta">
                <?php $autor2->mostrarDatos(); ?>
            </div>
        </section>

        <?php
        require_once('../modelo/libro.php');
        $añoPub =$_POST['añoLibro'];
        $nombreLibro=$_POST['nombreLibro'];
        $editorial=$_POST['editorial'];
        $libroTipo=['libro_tipo'];

        $añoPub2 =$_POST['añoLibro2'];
        $nombreLibro2=$_POST['nombreLibro2'];
        $editorial2=$_POST['editorial2'];
        $libroTipo2=['libro_tipo2'];

        $libro1 = new Libro($añoPub, $editorial,$nombreLibro, 'l', $autor);
        $libro2 = new Libro($añoPub2,$editorial2,$nombreLibro2,'l', $autor2);
        ?>

        <section class="seccion-datos">
            <h2>Libros</h2>
            <div class="tarjeta">
                <?php $libro1->mostrarDatos(); ?>
            </div>
            <div class="tarjeta">
                <?php $libro2->mostrarDatos(); ?>
            </div>
        </section>

        <?php
        require_once('../modelo/copia.php');
        $estado =$_POST['copia_estado'];
        $idCopia =$_POST['copia_id'];

        $estado2 =$_POST['copia_estado2'];
        $idCopia2 =$_POST['copia_id2'];

        $copia1 = new Copia($estado, $idCopia, $libro1);
        $copia2 = new Copia($estado2, $idCopia2, $libro2);
        ?>

        <section class="seccion-datos">
            <h2>Copias</h2>
            <div class="tarjeta">
                <?php $copia1->mostrarDatos(); ?>
            </div>
            <div class="tarjeta">
                <?php $copia2->mostrarDatos(); ?>
            </div>
        </section>

        <?php
        require_once('../modelo/socio.php');
        $nombreSocio = $_POST['socio'];
        $id_socio = $_POST['id_socio'];
        $socio1 = new Socio($nombreSocio,$id_socio);
        ?>

        <section class="seccion-datos">
            <h2>Socios</h2>
            <div class="tarjeta">
                <?php $socio1->mostrarDatos(); ?>
            </div>
        </section>

        <?php
        require_once('../modelo/prestamo.php');
        require_once('../modelo/multa.php');

        $estadoPrestamo =$_POST['estadoPrestamo'];
        $fechaPrestamo=$_POST['fecha_prestamo'];
        $fechaDevolucion=$_POST['fecha_devolucion'];

        $prestamo = new Prestamo($estadoPrestamo,new DateTime($fechaPrestamo) ,new DateTime($fechaDevolucion) , $socio1, $copia1);
        $prestamo->registrarMulta(5,new DateTime('03/07/27'));
        ?>

        <section class="seccion-datos">
            <h2>Préstamos</h2>
            <div class="tarjeta">
                <?php $prestamo->mostrarDatos(); ?>
            </div>
        </section>

        <?php     
        $biblioteca1->agregarPrestamo($prestamo);
        ?>

        <section class="seccion-datos">
            <h2>Resumen Biblioteca</h2>
            <div class="tarjeta">
                <?php $biblioteca1->mostrarDatos(); ?>
            </div>
        </section>
    </div>
</body>
</html>