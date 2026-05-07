<?php include 'includes/header.php';
// Las interfaces son van a permitir agrupar un conjunto de funciones pero no las va a implementar, solamente define la forma.
interface TransporteInterfaz
{
    public function getInfo(): string;
    public function getRuedas(): int;
}

class Transporte implements TransporteInterfaz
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

include 'includes/footer.php';
// En resumen es como nuestro plano como debe de ser la clase, que forma debe de tener, que funciones debe de tener, y que datos nos debe de retornar.