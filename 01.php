<?php

declare(strict_types=1);
include 'includes/header.php';

// Definir una clase 
class Producto
{
    // Definir atributos o propiedades de este tipo de dato, en poo no las llamamos variables les desimos atributos o propiedades
    // public $nombre;
    // public $precio;
    // public $disponibilidad; esta sintaxis ya no se usa

    public function __construct(public string $nombre, public int $precio, public bool $disponibilidad) {} // las funciones dentro de una clase la llamos metodos o las podemos llamar funciones

    public function mostrarProducto()
    { // cuerpo del metodo
        echo "El producto es :" . $this->nombre . " el precio es de: " . $this->precio;
    }
}
// Intanciar nuestra clase 
$producto = new Producto('Laptop', 17500, true); // siempre usamos new para crear una nueva instancia de alguna clase 
$producto->mostrarProducto();


echo "<pre>";
var_dump($producto);
echo "</pre>";


$producto2 = new Producto('Monitor', 11500, true); // siempre usamos new para crear una nueva instancia de alguna clase 
$producto2->mostrarProducto();

echo "<pre>";
var_dump($producto2);
echo "</pre>";
include 'includes/footer.php';


// Un constructor es una función que se va a mandar llamar automaticamente una vez creado una nueva instancia y para definir un constructor usamos public
