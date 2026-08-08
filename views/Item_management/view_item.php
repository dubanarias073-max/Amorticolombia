<?php
require_once '../../config/config.php';
require_once '../../models/ItemManagementModel.php';

// Conexión a la base de datos
$db = getDBConnection();

// Carga del modelo
$itemModel = new ItemManagementModel($db);

// Verifica si se pasó el ID
if (!isset($_GET['id'])) {
    die("❌ Error: No se especificó un ítem para ver.");
}

$id = intval($_GET['id']);
$item = $itemModel->getItemById($id);

if (!$item) {
    die("⚠️ Ítem no encontrado.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ver Ítem</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">Gestión de Ítems</a>
    </div>
</nav>

<div class="container mt-4">
    <h1 class="mb-4">Detalles del Ítem</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="card-title text-primary"><?= htmlspecialchars($item['nombre']) ?></h4>
            <p class="card-text"><strong>Descripción:</strong> <?= nl2br(htmlspecialchars($item['descripcion'])) ?></p>
            <p class="card-text"><strong>Precio:</strong> $<?= number_format($item['precio'], 2) ?></p>
        </div>
    </div>

    <div class="mt-4">
        <a href="index.php" class="btn btn-secondary">⬅ Volver</a>
        <a href="edit_item.php?id=<?= $item['id'] ?>" class="btn btn-warning">✏️ Editar</a>
        <a href="delete_item.php?id=<?= $item['id'] ?>" class="btn btn-danger"
           onclick="return confirm('¿Seguro que quieres eliminar este ítem?')">🗑 Borrar</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
