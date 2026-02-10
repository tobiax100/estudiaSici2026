<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/ejercicio4.css">
    <title>ejercicio 4</title>
</head>
<body>
 <?php
class FiguraGeometrica {
    private int $puntoX;
    private int $puntoY;



    public function __construct(int $x, int $y) {
        $this->puntoX = $x;
        $this->puntoY = $y;
    }

    public function dibujar(): void {
        echo "Dibujando FiguraGeometrica";
    }


    public function getSuperficie(): int {
        return 0; 
    }
}


class Triangulo extends FiguraGeometrica {
    private int $base;
    private int $altura;



    public function __construct(int $x, int $y, int $base, int $altura) {
        parent::__construct($x, $y);
        $this->base = $base;
        $this->altura = $altura;
    }



    public function dibujar(): void {
        echo "<div class='dibujo triangulo'>
        Dibujando Triangulo
        </div>";
    }



    public function getSuperficie(): int {
        return ($this->base * $this->altura) / 2;
    }
}



class Rectangulo extends FiguraGeometrica {
    private int $ancho;
    private int $alto;

    public function __construct(int $x, int $y, int $ancho, int $alto) {
        parent::__construct($x, $y);
        $this->ancho = $ancho;
        $this->alto = $alto;
    }

    public function dibujar(): void {
        echo "<div class='dibujo rectangulo'>
        Dibujando rectangulo
        </div>";
    }

    public function getSuperficie(): int {
        return $this->ancho * $this->alto;
    }
}


class Circulo extends FiguraGeometrica {
    private int $radio;

    public function __construct(int $x, int $y, int $radio) {
        parent::__construct($x, $y);
        $this->radio = $radio;
    }

    public function dibujar(): void {
        echo "<div class='dibujo circulo'>
        Dibujando circulo
        </div>";
    }

    public function getSuperficie(): int {
        return pi() * pow($this->radio, 2);
    }
}
?>   
</body>
</html>


