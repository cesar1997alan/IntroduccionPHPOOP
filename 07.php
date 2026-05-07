    <?php include 'includes/header.php';
    // En pollimorfismo cada objeto puede tener sus propios datos y sus propias formas
    interface TransporteInterfaz
    {
        public function getInfo(): string;
        public function getRuedas(): int;
    }

    // El polimorfismo es cuando diferentes clases implementan una misma interfaz
    class TransportePoli implements TransporteInterfaz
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

    class Automovil extends TransportePoli implements TransporteInterfaz

    {
        public function __construct(protected int $ruedas, protected int $capacidad, protected string $color) {}

        public function getInfo(): string

        {
            return "El transporte automovil tiene " . $this->ruedas . " ruedas y una capacidad de " . $this->capacidad . " personas y tiene el color " . $this->color;
        }

        public function getColor(): string
        {
            return "El color es" . $this->color;
        }
    }

    echo "<pre>";
    var_dump($transporte = new TransportePoli(4, 5));
    var_dump($auto = new Automovil(4, 5, 'Blanco'));
    echo "</pre>";

    echo $transporte->getInfo();
    echo "<br>";
    echo $auto->getInfo();
    echo "<br>";
    echo $auto->getColor();

    include 'includes/footer.php';
