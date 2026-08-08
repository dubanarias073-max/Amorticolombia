<?php
require_once '../../config/config.php';
require_once '../../models/ItemManagementModel.php';
require_once '../../controllers/ItemManagementController.php';

$db = getDBConnection();
$itemModel = new ItemManagementModel($db);
$itemController = new ItemManagementController($itemModel);

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Intentar eliminar el ítem
    if ($itemModel->deleteItem($id)) {
        header("Location: index.php?msg=deleted");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Error al eliminar el ítem.</div>";
    }
} else {
    echo "<div class='alert alert-warning'>No se recibió un ID válido.</div>";
}
?>
