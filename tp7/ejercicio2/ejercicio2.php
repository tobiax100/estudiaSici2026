<?php 

require_once('estudiante.php');

$nombreEstudiante1 =$_POST['estudiante1'];
$apellidoEstudiante1 =$_POST['apellidoEstudiante1'];
$edadEstudiante1=$_POST['edad_estudiante1'];
$nombreEstudiante2 =$_POST['estudiante2'];
$apellidoEstudiante2 =$_POST['apellidoEstudiante2'];
$edadEstudiante2=$_POST['edad_estudiante2'];


$estudiante = new Estudiante($nombreEstudiante1,$apellidoEstudiante1,$edadEstudiante1);
$estudiante2 = new Estudiante($nombreEstudiante2,$apellidoEstudiante2,$edadEstudiante2);

echo "<div class='contenedor'>";
echo "<div class='estudiante'>";
echo "<strong>Información del estudiante:</strong>";
echo $estudiante;
echo "</div>";

echo "<div class='espacio'></div>";

echo "<strong> informacion del estudiante2 :  </strong>";
echo "<div class='estudiante'>";
echo $estudiante2;



 
if($estudiante === $estudiante2){
    echo "<strong>los estudiantesson iguales</strong>";
}else{
    echo "<strong>los estudiantes no son iguales</strong>";
}
echo "</div>";
echo "</div>";
/* lo que se puede observar por pantalla es que muestr "no son igules, esto sucede porque estan en distintas ubicacion de memoria"*/

?>