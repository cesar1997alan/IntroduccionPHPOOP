<?php include 'includes/header.php';

/** conexión con PDO */
// Es buena práctica agregar el charset para evitar problemas con acentos o la 'ñ'
$db = new PDO('mysql:host=localhost; dbname=yolcalli_crud; charset=utf8', 'root', 'root');

/** nos avisa de cualquier error de SQL inmediato */
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

/** definición y Preparación */
$query = "SELECT titulo FROM propiedades";
$stmt = $db->prepare($query);

/** 3. Ejecución */
$stmt->execute();

/** obtener resultados */
// se usa fetchAll para traer todas los datos de la bd de una vez
$resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);

/** mostrar resultados */
// Como $resultado es un arreglo de arreglos, ahora el foreach tiene sentido
foreach ($resultado as $propiedad):
    echo $propiedad['titulo'] . "<br>";
endforeach;

include 'includes/footer.php';
