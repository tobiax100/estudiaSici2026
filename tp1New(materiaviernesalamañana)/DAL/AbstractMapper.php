<?php
abstract class AbstractMapper
{
    private $usuario = "root";
    private $contrasena = "messi";
    private $servidor = "localhost:3306";
    private $basededatos = "tp1perfil";

    private $conexion;
    protected $consulta;

    public function setConsulta($consulta): void
    {
        $this->consulta = $consulta;
    }

    public function Conect(): bool
    {
        $conexion = mysqli_connect($this->servidor, $this->usuario, $this->contrasena);
        if (!$conexion) {
            return false;
        }
        
        mysqli_set_charset($conexion, 'utf8');
        mysqli_select_db($conexion, $this->basededatos);
        
        $resultado = mysqli_query($conexion, $this->consulta);
        $exito = (bool)$resultado;
        
        mysqli_close($conexion);
        return $exito;
    }

    public function Find(): mixed
    {
        $conexion = mysqli_connect($this->servidor, $this->usuario, $this->contrasena);
        if (!$conexion) {
            return null;
        }
        
        mysqli_set_charset($conexion, 'utf8');
        mysqli_select_db($conexion, $this->basededatos);
        
        $resultado = mysqli_query($conexion, $this->consulta);
        $objeto = null;
        
        if ($resultado && mysqli_num_rows($resultado) > 0) {
            while ($columna = mysqli_fetch_array($resultado)) {
                $objeto = $this->doLoad($columna);
            }
        }
        
        mysqli_close($conexion);
        return $objeto;
    }

    abstract protected function doLoad($columna);
}