<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/ejercicio3.css">
    <title>Ejercicio 3</title>
</head>
<body>
<?php 
class Cuenta {
    private float $balance;
    private int $cantidadCuentas;
    private string $id;

    public function __construct(float $balance,int $cantidadCuentas,string $id)
    {
        $this->balance = $balance;
        $this->cantidadCuentas = $cantidadCuentas;
        $this->id = $id;    
    }

    public function getBalance(): float
    {
        return $this->balance;
    }

   
    public function setBalance(float $balance): self
    {
        $this->balance = $balance;

        return $this;
    }
    public function depositar(float $monto):void{
        if($monto > 0){
            $this->balance += $monto;
        }
    }

    public function extraer(float $monto) : bool {
        if($monto <= $this->getBalance()){
            $this->setBalance($this->getBalance() - $monto);
            return true;
        }
        return false;
    }

    public function __toString()
    {
        return "<div class='cuenta'>
                <p><strong>ID:</strong> {$this->id}</p>
                <p><strong>Balance:</strong> {$this->balance}</p>
                <p><strong>Cantidad de cuentas:</strong> {$this->cantidadCuentas}</p>
            </div>";
    }

    
    
}

class CuentaCorriente extends Cuenta{
    private float $descubierto;

    public function __construct(float $balance, int $cantidadCuentas,string $id,float $descubierto)
    {
        parent::__construct($balance,$cantidadCuentas,$id);
        $this->descubierto =$descubierto;   
    }

    public function getDescubierto(): float
    {
        return $this->descubierto;
    }

    
    public function setDescubierto(float $descubierto): self
    {
        $this->descubierto = $descubierto;

        return $this;
    }

    public function extraer(float $monto): bool
    {
        if($monto <= $this->getBalance() + $this->descubierto){
            $this->setBalance($this->getBalance()- $monto);
            return true;
        }
        return false;
    }

    public function __toString():string
    {
        return parent::__toString() .
           "<p><strong>Descubierto:</strong> {$this->descubierto}</p>
            </div>";
    }

}


class CajaAhorro extends Cuenta{
    private int $cantidadExtracciones = 0;
    
    public function __construct(float $balance,int $cantidadCuentas,string $id,int $cantidadExtracciones){
        parent::__construct($balance,$cantidadCuentas,$id);
        $this->cantidadExtracciones = $cantidadExtracciones;
    }

    public function getCantidadExtracciones(): int
    {
        return $this->cantidadExtracciones;
    }

    public function setCantidadExtracciones(int $cantidadExtracciones): self
    {
        $this->cantidadExtracciones = $cantidadExtracciones;

        return $this;
    }

    public function extraer(float $monto): bool
    {
        if($monto <= $this->getBalance() && $this->getCantidadExtracciones() < 8){
            $this->setBalance($this->getBalance() - $monto);
            $this->cantidadExtracciones++;
            return true;
        }
        return false;
    }

    public function __toString():string
    {
        return parent::__toString() .
           "<p><strong>Cantidad de extracciones:</strong> {$this->cantidadExtracciones}</p>
            </div>";
    }
    
}


?>    
</body>
</html>

