<?php
require_once '../../config/config.php';
require_once '../../models/ItemManagementModel.php';
require_once '../../controllers/ItemManagementController.php';

$db = getDBConnection();
$itemModel = new ItemManagementModel($db);
$itemController = new ItemManagementController($itemModel);

if (!isset($_GET['id'])) {
    die("Error: ID no proporcionado.");
}

$id = $_GET['id'];
$item = $itemModel->getItemById($id);

if (!$item) {
    die("Error: No se encontró el ítem con ID $id.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Ítem</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="/amorticolombia/views/admin/Dashboard.php">Mi Dashboard</a>
        </div>
    </nav>

    <div class="container mt-4">
        <h1 class="mb-4">Editar Ítem</h1>

        <form action="process_edit_item.php" method="POST">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($item['id']); ?>">

            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre del Ítem</label>
                <input type="text" class="form-control" id="nombre" name="nombre" 
                       value="<?php echo htmlspecialchars($item['nombre']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required><?php echo htmlspecialchars($item['descripcion']); ?></textarea>
            </div>

            <div class="mb-3">
                <label for="precio" class="form-label">Precio</label>
                <input type="number" step="0.01" class="form-control" id="precio" name="precio" 
                       value="<?php echo htmlspecialchars($item['precio']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="stock" class="form-label">Stock</label>
                <input type="number" class="form-control" id="stock" name="stock" 
                       value="<?php echo htmlspecialchars($item['stock']); ?>" required>
            </div>

            <button type="submit" class="btn btn-primary">Actualizar Ítem</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<form action="process_edit_item.php" method="POST">
    <input type="hidden" name="id" value="<?= htmlspecialchars($item['id']) ?>">

    <label>Nombre:</label>
    <input type="text" name="nombre" value="<?= htmlspecialchars($item['nombre']) ?>" required>

    <label>Descripción:</label>
    <textarea name="descripcion" required><?= htmlspecialchars($item['descripcion']) ?></textarea>

    <label>Precio:</label>
    <input type="number" step="0.01" name="precio" value="<?= htmlspecialchars($item['precio']) ?>">

    <label>Stock:</label>
    <input type="number" name="stock" value="<?= htmlspecialchars($item['stock']) ?>">

    <button type="submit">Actualizar Item</button>
</form>

