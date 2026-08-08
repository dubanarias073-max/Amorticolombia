<?php
require_once '../../config/config.php';
require_once '../../models/ItemManagementModel.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = getDBConnection();
    $model = new ItemManagementModel($db);

    $id = $_POST['id'] ?? null;
    $nombre = $_POST['nombre'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $precio = $_POST['precio'] ?? 0;
    $stock = $_POST['stock'] ?? 0;

    if ($id && $nombre && $descripcion) {
        $ok = $model->updateItem($id, $nombre, $descripcion, $precio, $stock);

        if ($ok) {
            header('Location: list_items.php?msg=updated');
            exit;
        } else {
            echo "❌ Error: No se pudo actualizar el ítem.";
        }
    } else {
        echo "❌ Faltan campos obligatorios.";
    }
} else {
    echo "❌ Acceso no válido.";
}
