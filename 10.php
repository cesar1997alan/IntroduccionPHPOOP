<?php include 'includes/header.php';

/** * Conexion a la base de datos
 * Creamos una nueva instancia de la clase mysqli.
 * Argumentos: Host, Usuario, Password, Nombre de la BD.
 */
$db = new mysqli('localhost', 'root', 'root', 'yolcalli_crud');

/**
 *  Definir el query
 * Escribimos la sentencia SQL tal cual la probamos en el Workbench.
 * Seleccionamos la columna 'titulo' de la tabla 'propiedades'.
 */
$query = "SELECT titulo FROM propiedades";

/**
 * prepare
 * Esta es la parte de seguridad. Le enviamos el query al servidor de la BD
 * para que lo "prepare". Si tuviera variables (?), aquí se asegurarían 
 * para evitar inyecciones SQL.
 */
$stmt = $db->prepare($query);

/**
 * ejecución EXECUTE
 * Le decimos a la base de datos que corra el query que ya preparamos.
 */
$stmt->execute();

/**
 * vinculacion de resultados BIND RESULT
 * Aquí le decimos: "El resultado de la columna 'titulo' guárdalo 
 * automáticamente en la variable PHP $titulo".
 */
$stmt->bind_result($titulo);

/**
 * obtencion de datos FETCH
 * 'fetch' jala los datos del servidor a tu script.
 * Usamos un 'while' porque si hay varias propiedades, queremos que 
 * recorra una por una hasta que ya no haya más.
 */
echo "<h3>Listado de Propiedades:</h3>";
echo "<ul>";
while ($stmt->fetch()) {
    // En cada vuelta del ciclo, $titulo cambia al valor de la siguiente fila
    echo "<li>" . $titulo . "</li>";
}
echo "</ul>";

/**
 * cierre y limpieza
 * cerramos la sentencia para liberar memoria del servidor, 
 * algo vital en sistemas de alto rendimiento.
 */
$stmt->close();

include 'includes/footer.php';
