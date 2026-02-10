<?php 


class Biblioteca{
    private string $nombreBiblioteca;
    private array $prestamos =[];

    public function __construct(string $nombreBiblioteca)
    {
        $this->nombreBiblioteca= $nombreBiblioteca;
    }

   public function getNombreBiblioteca(): string
    {
        return $this->nombreBiblioteca;
    }

    public function agregarPrestamo($prestamo) {
        $this->prestamos[] = $prestamo;
    }
   
   

    public function mostrarDatos(){
    echo "<h2>Nombre : {$this->nombreBiblioteca}</h2>";
    echo "<h3>Prestamos Registrados: </h3>";
    foreach($this->prestamos as $prestamo){
            $prestamo->mostrarDatos();
     }
    }
    
}

?>