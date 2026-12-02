
<?php
$total = $total ?? 0;
$loterias = $loterias ?? [];
$error = $error ?? null;
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Loterías | Banca Loca</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../estilosglobal.css">
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Loterías desde Python</h2>
            <p class="text-muted mb-0">
                Consulta de loterías mediante la API FastAPI.
            </p>
        </div>

        <a href="http://localhost/banca_loca/python_dashboard.php"
   class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left"></i>
    Volver al dashboard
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
                <h5 class="card-title">Total de loterías</h5>
                <h2 class="text-primary">
                    <?= (int) $total ?>
                </h2>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Listado de loterías</h5>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-striped table-hover align-middle">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Estado</th>
                                <th>Fecha de creación</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if (!empty($loterias)): ?>

                            <?php foreach ($loterias as $loteria): ?>

                                <tr>
                                    <td>
                                        <?= (int) $loteria['id'] ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($loteria['nombre'] ?? '') ?>
                                    </td>

                                    <td>
                                        <?php if ((int) ($loteria['activo'] ?? 0) === 1): ?>
                                            <span class="badge bg-success">
                                                Activa
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">
                                                Inactiva
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($loteria['fecha_creacion'] ?? '') ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="4" class="text-center">
                                    No hay loterías registradas.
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
