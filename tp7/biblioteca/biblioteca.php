<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/biblioteca.css">
    <title>Biblioteca</title>
</head>
<body>

<?php 
class Biblioteca{
    private string $nombre;
    private array $coleccionlibro = [];

    public function __construct(string $nombre)
    {
        $this->nombre =$nombre;
    }

    public function añadirLibro(Libro $libro){
        $this->coleccionlibro[]= $libro;
    }

    public function listarLibro(){
        echo "<div class='info-container'>";
        echo "Libros de la biblioteca : '{$this->nombre}':<br>";
        foreach($this->coleccionlibro as $libro){
            echo "-".$libro->getTitulo()."<br>";
        }
        echo "</div>";
    }


}


class Libro{
    private string $titulo;
    private string $autor;
    private int $añopub;
    private string $editorial;
    private string $reBibliografia;

    public function __construct(string $titulo,string $autor,int $añopub,string $editorial,string $reBibliografia)
    {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->añopub = $añopub;
        $this->editorial = $editorial;
        $this->reBibliografia = $reBibliografia;
    }

    public function Imprimir(){
        echo "<div class='info-container'>";
        echo "Titulo : ".$this->titulo."<br>";
        echo "Autor : ".$this->autor."<br>";
        echo "Año de Publicacion : ".$this->añopub."<br>";
        echo "Editorial : ".$this->editorial."<br>";
        echo "Rebibliografica : ".$this->reBibliografia."<br>";
        echo "</div>";

    }



    public function getTitulo(): string
    {
        return $this->titulo;
    }


    public function getAutor(): string
    {
        return $this->autor;
    }
}

?>
</body>
</html>