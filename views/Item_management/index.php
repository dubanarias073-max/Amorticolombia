<?php
require_once '../../config/config.php';
require_once '../../models/ItemManagementModel.php';
require_once '../../controllers/ItemManagementController.php';

// Conexión a la base de datos
$db = getDBConnection();

// Instancias del modelo y controlador
$itemModel = new ItemManagementModel($db);
$itemController = new ItemManagementController($itemModel);

// Obtener todos los ítems
$items = $itemModel->getAllItems();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Ítems</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Barra de navegación -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="/amorticolombia/views/admin/Dashboard.php">Mi Dashboard</a>
        </div>
    </nav>

    <!-- Contenedor principal -->
    <div class="container mt-4">

        <!-- Sección de Reporte -->
        <h2>Reportes</h2>
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Reporte de Ítems</h5>
                <p class="card-text">Generar un reporte PDF de todos los ítems registrados.</p>
                <a href="/amorticolombia/reports/generateItemsReport.php" class="btn btn-primary btn-sm">Generar Reporte de Ítems</a>
            </div>
        </div>

        <!-- Botón de crear nuevo ítem -->
        <a href="create_item.php" class="btn btn-success mb-3">Crear Nuevo Ítem</a>

        <!-- Tabla de ítems -->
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
                                    <img src="/amorticolombia/uploads/<?php echo htmlspecialchars($item['imagen']); ?>" alt="Imagen del ítem" width="80" height="80">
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
                                   onclick="return confirm('¿Está seguro de que desea eliminar este ítem?')">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center">No hay ítems registrados todavía.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Bootstrap JS y Iconos -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</body>
</html>
