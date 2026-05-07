<?php include 'includes/header.php';
// Las clases abstractas son las que no se pueden instanciar, solamente se pueden heredar
abstract class Transporte
{
    public function __construct(protected int $ruedas, protected int $capacidad) {}

    public function getInfo(): string
    {
        return "El transporte tiene " . $this->ruedas . " ruedas y una capacidad de " . $this->capacidad . " personas ";
    }

    public function getRuedas(): int
    {
        return $this->ruedas;
    }
}

class Bicicleta extends Transporte
{
    public function getInfo(): string
    {
        return "El transporte tiene " . $this->ruedas . " ruedas y una capacidad de " . $this->capacidad . " personas y no gasta gasolina ";
    }
}

class Automovil extends Transporte
{
    public function __construct(protected int $ruedas, protected int $capacidad, protected string $transmicion) {}

    public function getTransmicion(): string
    {
        return $this->transmicion;
    }
}


echo "<hr>";

$bicicleta = new Bicicleta(2, 1);
echo $bicicleta->getInfo();
echo $bicicleta->getRuedas();

echo "<hr>";

$auto = new Automovil(4, 5, 'Manual');
echo $auto->getInfo();
echo $auto->getTransmicion();

include 'includes/footer.php';
