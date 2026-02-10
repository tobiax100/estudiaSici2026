<?php   

class Cliente {
    private string $nombre;
    private string $apellido;
    private DateTime $fechaNacimiento;
    private Telefono $telefono;
    private Direccion $direccion;

    public function __construct(string $nombre,string $apellido,DateTime $fechaNacimiento,Telefono $telefono,Direccion $direccion)
    {
        $this-> nombre = $nombre;
        $this-> apellido = $apellido;
        $this-> fechaNacimiento = $fechaNacimiento;
        $this-> telefono = $telefono;
        $this-> direccion = $direccion;

    }

    public function getNombre():string{
        return $this->nombre;
    }

    public function getApellido():string{
        return $this->apellido;
    }

    public function getFechaNacimiento():string{
        return $this->fechaNacimiento->format('d-m-y');
    }

    public function setNombre(string $nombre): self
        {
            $this->nombre = $nombre;

            return $this;
        }
        
    public function setApellido($apellido): self
        {
                $this->apellido = $apellido;

                return $this;
        }
    public function setFechaNacimiento(DateTime $fechaNacimiento): self
        {
            $this->fechaNacimiento = $fechaNacimiento;

            return $this;
        }

    public function calcularEdad(): int {
        $hoy = new DateTime();
        $edad = $hoy->diff($this->fechaNacimiento)->y;
        return $edad;
    }



    public function mostrarDatos():void
    {
        echo "Nombre : ". $this-> nombre."<br>";
        echo "Apellido : ".$this->apellido."<br>";
        echo "Fecha de Nacimiento : ". $this->fechaNacimiento->format('d-m-y')."<br>";
        echo "Edad ".$this->calcularEdad()."años"."<br>";
        echo $this->telefono->Mostar();
        echo $this->direccion->Mostar();
    }

    
}



class Telefono {
    public string $tipo;
    public string $prefijo;
    public string $numero;


    public function __construct(string $tipo,string $prefijo,string $numero)
    {
        $this->tipo = $tipo;
        $this->prefijo=$prefijo;
        $this->numero=$numero;   
    }
    public function Mostar(){
        echo "Tipo : ".$this->tipo;
        echo "Prefijo : ".$this->prefijo;
        echo "Numero : ".$this->numero;
    }
}

class Direccion{
    public string $calle;
    public string $numero;
    public string $localidad;
    public string $cp;

    public function __construct(string $calle,string $numero,string $localidad,string $cp)
    {
        $this->calle =$calle;
        $this->numero =$numero;
        $this->localidad =$localidad;
        $this->cp =$cp;
    }

    public function Mostar(){
        echo "Calle : ".$this->calle."<br>";
        echo "Numero : ".$this->numero."<br>";
        echo "Localidad : ".$this->localidad."<br>";
        echo "Codigo Postal : ".$this->cp."<br>";
    }
}

//punto 7

class Docente{
    private string $nombre;
    private string $apellido;
    
    public function __construct(string $nombre,string $apellido)
    {
        $this->nombre =$nombre;
        $this->apellido=$apellido;
    }

    public function ponerNotas(Alumno $alumno, array $notas): void {
        foreach ($alumno->getAsignaturas() as $index => $asignatura) {
            $asignatura->setCalificacion($notas[$index] ?? 0);
        }
    }

    public function calcularPromedio(Alumno $alumno): float {
        return $alumno->calcularPromedio();

    }


}

class Alumno{
    private string $nombre;
    private string $apellido;
    private array $asignaturas =[];

    public function __construct(string $nombre,string $apellido,array $asignaturas)
    {
        $this->nombre=$nombre;
        $this->apellido =$apellido;
        $this->asignaturas = $asignaturas;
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

    public function getAsignaturas(): array
    {
        return $this->asignaturas;
    }

    public function setAsignaturas(array $asignaturas): self
    {
        $this->asignaturas = $asignaturas;

        return $this;
    }

    public function calcularPromedio(): float {
        //obtengo las notas, sumo todas las calificaciones extraidas y las divide entre la cantidad de asignaturas
        return empty($this->asignaturas) ? 0 : array_sum(array_map(fn($a) => $a->getCalificacion(), $this->asignaturas)) / count($this->asignaturas);
    }

    public function Imprimir():void
    {

        echo "Nombre : ".$this->nombre."<br>";
        echo "Apellido : ".$this->apellido."<br>";
        echo "Promedio : ".$this->calcularPromedio()."<br>";

    }
}


class Asignatura{
    private string $nombre;
    private float $calificacion;

    public function __construct(string $nombre)
    {
        $this->nombre = $nombre;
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


    public function getCalificacion(): float
    {
        return $this->calificacion;
    }

    public function setCalificacion(float $calificacion): void {
        $this->calificacion = $calificacion;
    }
}


?>