<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/styles.css">
    <title>Ejercicio 2</title>
</head>
<body>
    
<?php 
class Estudiante {

    private string $nombre;
    private string $apellido;
    private int $año;

    public function __construct(string $nombre,string $apellido,int $año)
    {
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->año = $año;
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

    public function getApellido(): string
    {
        return $this->apellido;
    }

    public function setApellido(string $apellido): self
    {
        $this->apellido = $apellido;

        return $this;
    }

    public function getAño(): int
    {
        return $this->año;
    }

    public function setAño(int $año): self
    {
        $this->año = $año;

        return $this;
    }

    public function __toString():string
    {
          return "
          <p><strong>Nombre:</strong> {$this->nombre}</p>
          <p><strong>Apellido:</strong> {$this->apellido}</p>
          <p><strong>Año:</strong> {$this->año}</p>
          ";
          

    }


    /*lo que sucedio cuando comente  el metodo __toString fue que no se mostraron los datos del estudiante por pantalla y surgio un error, esto sucede porque este metodo magico en php  verifica si la clase lo tiene implementado, y si lo tiene usa este metodo para  convertir el objeto en una cadena de texto*/
}

?> 

</body>
</html>


