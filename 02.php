<?php

declare(strict_types=1);
include 'includes/header.php';

//Encapsulación 

// Modificadores de acceso 
//public se puede acceder y modificar desde cualquier lugar (clase y objeto)
//protected se puede acceder y modificar unicamente en la clase
//private solo mienbros de la misma clase puede acceder a el 

// Definir una clase 
class Producto
{

    public function __construct(protected string $nombre, public int $precio, public bool $disponibilidad) {}
    public function mostrarProducto(): void
    { // cuerpo del metodo
        echo "El producto es :" . $this->nombre . " el precio es de: " . $this->precio;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre)
    {
        $this->nombre = $nombre;
    }
}
// Intanciar nuestra clase 
$producto = new Producto('Laptop', 17500, true);
//$producto->mostrarProducto();

echo $producto->getNombre();

$producto->setNombre('Nuevo producto');

echo "<pre>";
var_dump($producto);
echo "</pre>";


$producto2 = new Producto('Monitor', 11500, true);
//$producto2->mostrarProducto();
echo $producto2->getNombre();
// echo "<pre>";
// var_dump($producto2);
// echo "</pre>";

include 'includes/footer.php';
