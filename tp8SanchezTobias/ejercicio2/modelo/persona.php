<?php 

class Persona{

    private string $nombre;
    private string $apellido;
    private int $dni;
    private int $edad;
    private float $peso;
    private float $altura;


    public function __construct(string $nombre,string $apellido,int $edad,float $peso,float $altura)
    {
        $this->nombre=$nombre;
        $this->apellido=$apellido;
        $this->dni=$this->generarDNI();
        $this->edad=$edad;
        $this->peso=$peso;
        $this->altura=$altura;
    }


    public function calcularIMC(){
        return $this->peso / ($this->altura*$this->altura);
    }

    public function mayorEdad(){
        if($this->edad >= 18){
            return "es mayor de edad";
        }else{
            return "no es mayor de edad";
        }
    }

    public function mostrarDatos(){
        return "Nombre: {$this->nombre} - {$this->apellido}<br>
                DNI: {$this->dni}<br>
                Edad:{$this->edad}<br>
                Peso:{$this->peso}kg<br>
                Altura:{$this->altura}m<br>
                IMC: ".number_format($this->calcularIMC(),2) ."<br>
                Es mayor?:".$this->mayorEdad();
    }



    public function setNombre(string $nombre): self
    {
        $this->nombre = $nombre;

        return $this;
    }


    
    public function setApellido(string $apellido): self
    {
        $this->apellido = $apellido;

        return $this;
    }


    
    public function setEdad(int $edad): self
    {
        $this->edad = $edad;

        return $this;
    }


    public function setPeso(int $peso): self
    {
        $this->peso = $peso;

        return $this;
    }


   
    public function setAltura(int $altura): self
    {
        $this->altura = $altura;

        return $this;
    }

    private function generarDNI(){
        return rand(1,9999999);
    }
}



?>