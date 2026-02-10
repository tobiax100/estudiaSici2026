<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 

     require_once('punto1.php');

     /*lo que habia sucedido es que al crear el constructor con los parametros nombre y apellido y ejecutabamos el programa, aparecia error donde debia mostrar la fechaNacimiento, se soluciono poniendo el parametro fechaNacimiento en el constructor*/

     $telefono1 = new Telefono('mobil ','+54 ','1130476263');     
     $direccion1 = new Direccion('ecuador','1111','san miguel','ABC123');
     $cliente1 = new Cliente('tobias','sanchez',new DateTime('2007-03-28'),$telefono1,$direccion1);
     $cliente1->mostrarDatos();


     $asignatura = [
       new Asignatura('Matematicas'),
       new Asignatura('Lenguaje'),
       new Asignatura('programacion')
    ];
     $alumno = new Alumno('Leo','Messi',$asignatura);
     $docente = new Docente('Hernan','Loaisa');

     $docente->ponerNotas($alumno,[8.0,7.3,6.6]);
     $alumno->Imprimir();
     

     

    

     
    ?>
</body>
</html>