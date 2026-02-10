<?php 
require_once(__DIR__ . '/../Entidades/Usuario.php');
require_once("AbstractMapper.php");


class UsuarioDAL extends AbstractMapper{

    public function AuthUsuario(string $UserName,string $contrasena):?Usuario{

        $consulta = $consulta = "SELECT u.*, p.id as perfil_id, p.nombre as perfil_nombre,
                            GROUP_CONCAT(f.pagina) as paginas_permitidas
                     FROM usuarios u 
                     INNER JOIN perfiles p ON u.perfil_id = p.id 
                     LEFT JOIN perfil_funcion pf ON p.id = pf.perfil_id
                     LEFT JOIN funciones f ON pf.funcion_id = f.id
                     WHERE u.usuario = '$UserName' 
                     GROUP BY u.id, p.id
                     LIMIT 1";
        $this->setConsulta($consulta);

        $usuario = $this->Find();

        if($usuario instanceof Usuario && $contrasena === $usuario->getPassword()) {
            return $usuario;
        }
        
        return null; 

    }


    public function doLoad($columna):Usuario
    {


        $UserName = (string) $columna['usuario'];
        $contrasena=(int)$columna['password'];

        $usuario = new Usuario(
            $UserName,
            $contrasena
        );

        


        $perfil = new Perfil($columna['perfil_id'],$columna['perfil_nombre']);

        if(!empty($columna['paginas_permitidas'])){
            $paginas = explode(',',$columna['paginas_permitidas']);
            $perfil->setPaginasPermitidas($paginas);
        }
        $usuario->setPerfil($perfil);

        return $usuario;
    }
        

}







?>