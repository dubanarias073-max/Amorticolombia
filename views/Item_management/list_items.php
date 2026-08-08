<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/ItemManagementModel.php';
require_once __DIR__ . '/../../controllers/ItemManagementController.php';

// Conexión a la base de datos
$db = getDBConnection();
$itemModel = new ItemManagementModel($db);
$itemController = new ItemManagementController($itemModel);

// Obtener todos los ítems
$items = $itemModel->getAllItems();

// Verificar mensaje de acción
$msg = $_GET['msg'] ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        img.item-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            display: block;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="/amorticolombia/views/admin/Dashboard.php">Mi Dashboard</a>
        </div>
    </nav>

    <div class="container mt-4">
        <h1 class="mb-4">Gestión de Productos</h1>

        <!-- Mensaje de acción -->
        <?php if ($msg === 'created'): ?>
            <div class="alert alert-success">✅ Producto creado exitosamente.</div>
        <?php elseif ($msg === 'updated'): ?>
            <div class="alert alert-info">🔄 Producto actualizado correctamente.</div>
        <?php elseif ($msg === 'deleted'): ?>
            <div class="alert alert-danger">🗑️ Producto eliminado correctamente.</div>
        <?php endif; ?>

        <a href="create_item.php" class="btn btn-primary mb-3">➕ Agregar Nuevo Producto</a>

        <table class="table table-striped table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Imagen</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>Cantidad</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($items)): ?>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['id']); ?></td>
                            <td><?php echo htmlspecialchars($item['nombre']); ?></td>
                            <td>
                                <?php if (!empty($item['imagen'])): ?>
                                    <?php 
                                        $ruta_imagen = "views/images/" . basename($item['imagen']);
                                    ?>
                                    <?php if(file_exists(__DIR__ . "/../../" . $ruta_imagen)): ?>
                                        <img src="<?php echo $ruta_imagen; ?>" alt="Imagen del producto" class="item-img">
                                    <?php endif; ?>
                                    <span><?php echo htmlspecialchars(basename($item['imagen'])); ?></span>
                                <?php else: ?>
                                    <span class="text-muted">Sin imagen</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($item['descripcion']); ?></td>
                            <td><?php echo '$' . number_format($item['precio'], 2, ',', '.'); ?></td>
                            <td><?php echo htmlspecialchars($item['stock']); ?></td>
                            <td>
                                <a href="view_item.php?id=<?php echo $item['id']; ?>" class="btn btn-info btn-sm">Ver</a>
                                <a href="edit_item.php?id=<?php echo $item['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="delete_item.php?id=<?php echo $item['id']; ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('¿Está seguro de que desea eliminar este producto?')">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="text-center">No hay productos registrados aún.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>



