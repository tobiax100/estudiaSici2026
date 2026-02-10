<?php
class Biblioteca {
    private $nombre;
    private $libros;

    public function __construct($nombre) {
        $this->nombre = $nombre;
        $this->libros = [];
    }

    public function getNombre() { return $this->nombre; }
    public function setNombre($nombre) { $this->nombre = $nombre; }
    public function getLibros() { return $this->libros; }

    public function agregarLibro($libro) {
        $this->libros[] = $libro;
    }

    public function listarDatos() {
        $output = "Biblioteca: {$this->nombre}\nLibros:\n";
        foreach ($this->libros as $libro) {
            $output .= "- " . $libro->__toString() . "\n";
        }
        return $output;
    }
}
?>