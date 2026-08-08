<?php
require_once '../../config/config.php';
require_once '../../models/ItemManagementModel.php';
require_once '../../controllers/ItemManagementController.php';

$db = getDBConnection();
$model = new ItemManagementModel($db);
$controller = new ItemManagementController($model);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];

    // Manejo de imagen
    $nombre_imagen = null;
    if (!empty($_FILES['imagen']['name'])) {
        $directorio = "../../views/images/"; // Carpeta donde se guardarán las imágenes

        if (!is_dir($directorio)) {
            mkdir($directorio, 0777, true);
        }

        // Usar nombre original de la imagen
        $nombre_imagen = basename($_FILES['imagen']['name']);
        $ruta_destino = $directorio . $nombre_imagen;

        // Evitar sobrescribir archivos
        $contador = 1;
        $nombre_sin_ext = pathinfo($nombre_imagen, PATHINFO_FILENAME);
        $extension = pathinfo($nombre_imagen, PATHINFO_EXTENSION);
        while(file_exists($ruta_destino)){
            $nombre_imagen = $nombre_sin_ext . "_".$contador.".".$extension;
            $ruta_destino = $directorio . $nombre_imagen;
            $contador++;
        }

        if (!move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta_destino)) {
            die("❌ Error al subir la imagen.");
        }
    }

    // Insertar en la base de datos
    $query = "INSERT INTO items (nombre, imagen, descripcion, precio, stock)
              VALUES (:nombre, :imagen, :descripcion, :precio, :stock)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':imagen', $nombre_imagen); // Guardamos solo el nombre de la imagen
    $stmt->bindParam(':descripcion', $descripcion);
    $stmt->bindParam(':precio', $precio);
    $stmt->bindParam(':stock', $stock);
    $stmt->execute();

    header("Location: list_items.php?msg=created");
    exit();
}
?>
