<?php

declare(strict_types=1);
include 'includes/header.php';

//Metodos estaticos 

// utilizan la palabra reservada self y no requieren instanciarse 
// Definir una clase 
class Producto
{
    public $imagen;
    public static $imagenPlaceholder = "imagen.jpg";

    public function __construct(protected string $nombre, public int $precio, public bool $disponibilidad, string $imagen)
    {
        if ($imagen) {
            self::$imagenPlaceholder = $imagen;
        }
    }
    public static function obtenerImagenProducto()
    {
        return self::$imagenPlaceholder;
    }

    public static function obtenerProducto()
    {
        return "Obteniendo datos del producto";
    }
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
$producto = new Producto('Laptop', 17500, true, '');
//$producto->mostrarProducto();

echo $producto->obtenerImagenProducto();

echo $producto->getNombre();

$producto->setNombre('Nuevo producto');

echo "<pre>";
var_dump($producto);
echo "</pre>";


$producto2 = new Producto('Monitor', 11500, true, 'curvo oled');
//$producto2->mostrarProducto();
echo $producto2->getNombre();

echo $producto->obtenerImagenProducto();
// echo "<pre>";
// var_dump($producto2);
// echo "</pre>";

include 'includes/footer.php';
