<?php
require_once '../modelo/Ingrediente.php';
require_once '../modelo/Pizza.php';
require_once '../modelo/Pedido.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  
    $numeroPedido = $_POST['numeroPedido'];
    $nombrePizza1 = $_POST['nombrePizza1'];
    $ingrediente1Pizza1 = $_POST['ingrediente1Pizza1'];
    $precioIng1Pizza1 = $_POST['precioIng1Pizza1'];
    $ingrediente2Pizza1 = $_POST['ingrediente2Pizza1'];
    $precioIng2Pizza1 = $_POST['precioIng2Pizza1'];
    $nombrePizza2 = $_POST['nombrePizza2'];
    $ingrediente1Pizza2 = $_POST['ingrediente1Pizza2'];
    $precioIng1Pizza2 = $_POST['precioIng1Pizza2'];
    $ingrediente2Pizza2 = $_POST['ingrediente2Pizza2'];
    $precioIng2Pizza2 = $_POST['precioIng2Pizza2'];
    $nombrePizza3 = $_POST['nombrePizza3'];
    $ingrediente1Pizza3 = $_POST['ingrediente1Pizza3'];
    $precioIng1Pizza3 = $_POST['precioIng1Pizza3'];
    $ingrediente2Pizza3 = $_POST['ingrediente2Pizza3'];
    $precioIng2Pizza3 = $_POST['precioIng2Pizza3'];


    $pedido = new Pedido($numeroPedido);

    $pizza1 = new Pizza($nombrePizza1);
    $ing1P1 = new Ingrediente($ingrediente1Pizza1, $precioIng1Pizza1);
    $ing2P1 = new Ingrediente($ingrediente2Pizza1, $precioIng2Pizza1);
    $pizza1->agregarIngrediente($ing1P1);
    $pizza1->agregarIngrediente($ing2P1);
    $pedido->agregarPizza($pizza1);


    $pizza2 = new Pizza($nombrePizza2);
    $ing1P2 = new Ingrediente($ingrediente1Pizza2, $precioIng1Pizza2);
    $ing2P2 = new Ingrediente($ingrediente2Pizza2, $precioIng2Pizza2);
    $pizza2->agregarIngrediente($ing1P2);
    $pizza2->agregarIngrediente($ing2P2);
    $pedido->agregarPizza($pizza2);


    $pizza3 = new Pizza($nombrePizza3);
    $ing1P3 = new Ingrediente($ingrediente1Pizza3, $precioIng1Pizza3);
    $ing2P3 = new Ingrediente($ingrediente2Pizza3, $precioIng2Pizza3);
    $pizza3->agregarIngrediente($ing1P3);
    $pizza3->agregarIngrediente($ing2P3);
    $pedido->agregarPizza($pizza3);

    
    echo "<pre>" . $pedido->__toString() . "</pre>";
} else {
    echo "Acceso no autorizado.";
}
?>