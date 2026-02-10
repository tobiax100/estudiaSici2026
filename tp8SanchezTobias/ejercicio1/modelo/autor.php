<?php 

class Autor{

    private string $nombre;
    private string $nacionalidad;
    private DateTime $fechaNacimiento;


    public function __construct(string $nombre,string $nacionalidad,DateTime $fechaNacimiento)
    {
        $this->nombre =$nombre;
        $this->nacionalidad = $nacionalidad;
        $this->fechaNacimiento =$fechaNacimiento;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    
    public function getNacionalidad(): string
    {
        return $this->nacionalidad;
    }

    
    public function getFechaNacimiento(): DateTime
    {
        return $this->fechaNacimiento;
    }

    public function mostrarDatos(){
        echo "<h3>Nombre del autor: {$this->nombre}</h3>";
        echo "<p>Nacionalidad : {$this->nacionalidad}</p>";
        echo "<p><strong>Fecha de Nacimiento : {$this->fechaNacimiento->format('d-m-y')} </strong></p>";
    }

}


?>