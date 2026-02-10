<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/styles.css">
    <title>Document</title>
</head>
<body>

<?php 
class Empresa {
    private string $nombre;
    private array $empleados= [];
    private array $clientes= [];

    public function __construct(string $nombre)
    {
        $this->nombre = $nombre;
    }

    public function asignarEmpleado($empleado){
        $this->empleados[]= $empleado;
    }

    public function añadirCliente($cliente){
        $this->clientes[] = $cliente;
    }

    public function mostrarDatos(){

        echo "<div class='container-info'>";
        echo "<h1>Datos de la Empresa</h1>";
        echo "<h2>Nombre : {$this->nombre}</h2>";

        echo "<h2>Empleados : </h2>";
        foreach($this->empleados as $empleado){
            $empleado->mostrarDatos();
        }

        echo "<h2>Clientes</h2>";
        foreach($this->clientes as $cliente){
            $cliente->mostrarDatos();
        }
        echo "<a class='btn-volver' href='./index.php'>Volver</a>";
        echo "</div>";

    }

}




class Persona { 
    private string $nombre;
    private int $edad;

    public function __construct(string $nombre,int $edad)
    {
        $this->nombre =$nombre;
        $this->edad=$edad;
    }

    public function mostrarDatos(){
        echo "<h1>'{$this->nombre}'</h1>";
    }


    public function getNombre(): string
    {
        return $this->nombre;
    }

    
    public function setNombre(string $nombre): self
    {
        $this->nombre = $nombre;

        return $this;
    }

    
    public function getEdad(): int
    {
        return $this->edad;
    }

    
    public function setEdad(int $edad): self
    {
        $this->edad = $edad;

        return $this;
    }
}

class Empleado extends Persona{
    private string $puesto;

    public function __construct(string $nombre,int $edad,string $puesto)
    {
        parent::__construct($nombre,$edad);
        $this->puesto = $puesto;
        
    }

    public function mostrarDatos()
    {
        echo "<p>Empleado - Nombre : {$this->getNombre()},Edad : {$this->getEdad()},Puesto:{$this->puesto}</p>";
    }
}


class Cliente extends Persona {

    public function mostrarDatos()
    {
         echo "<p>Cliente - Nombre: {$this->getNombre()}, Edad: {$this->getEdad()}</p>";
    }
}


?>
  


</body>
</html>