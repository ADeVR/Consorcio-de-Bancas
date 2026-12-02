
<?php
$total = $total ?? 0;
$sorteos = $sorteos ?? [];
$error = $error ?? null;
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sorteos desde Python | Banca Loca</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Sorteos desde Python</h2>
            <p class="text-muted mb-0">
                Consulta de sorteos mediante la API FastAPI.
            </p>
        </div>

        <a href="loterias_python.php" class="btn btn-outline-secondary">
            Volver a loterías
        </a>
    </div>

    <?php if ($error !== null): ?>

        <div class="alert alert-danger">
            <strong>Error de conexión:</strong>
            <?= htmlspecialchars($error) ?>
        </div>

    <?php else: ?>

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5>Total de sorteos</h5>
                <h2 class="text-primary">
                    <?= (int) $total ?>
                </h2>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Listado de sorteos</h5>
            </div>

            <div class="card-body">
                <div class="table-responsive">

                    <table class="table table-striped table-hover align-middle">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Lotería</th>
                                <th>Hora</th>
                                <th>Estado</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if (!empty($sorteos)): ?>

                            <?php foreach ($sorteos as $sorteo): ?>

                                <tr>
                                    <td>
                                        <?= (int) ($sorteo['id'] ?? 0) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($sorteo['nombre'] ?? '') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($sorteo['loteria'] ?? $sorteo['nombre_loteria'] ?? '') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($sorteo['hora'] ?? '') ?>
                                    </td>

                                    <td>
                                        <?php if ((int) ($sorteo['activo'] ?? 0) === 1): ?>
                                            <span class="badge bg-success">Activo</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5" class="text-center">
                                    No hay sorteos registrados.
                                </td>
                            </tr>

                        <?php endif; ?>

                        </tbody>

                    </table>

                </div>
            </div>
        </div>

    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
