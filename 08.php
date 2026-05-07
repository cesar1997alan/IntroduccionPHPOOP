<?php include 'includes/header.php';
//Autoload
//Incluir las otras clases  

function mi_autoload($clase)
{
    $partes = explode('\\', $clase); //Usamos var_dump para conocer la posicion
    $nombreClase = end($partes);

    require __DIR__ . '/clases/' . $nombreClase . '.php'; //importante direccionar donde esta para realizar la busqueda.
}

spl_autoload_register('mi_autoload'); //Aun que es una función va entre comillas

$detalles = new App\Detalles();
$clientes = new App\Clientes();

echo "<pre>";
var_dump($detalles);
var_dump($clientes);
echo "</pre>";

include 'includes/footer.php';
