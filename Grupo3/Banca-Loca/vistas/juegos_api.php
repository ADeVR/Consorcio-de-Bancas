
<?php
$total = $total ?? 0;
$juegos = $juegos ?? [];
$error = $error ?? null;
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Juegos desde Python | Banca Loca</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Juegos desde Python</h2>
            <p class="text-muted mb-0">
                Consulta de juegos mediante la API FastAPI.
            </p>
        </div>

        <a href="sorteos_python.php" class="btn btn-outline-secondary">
            Volver a sorteos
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
                <h5>Total de juegos</h5>
                <h2 class="text-primary">
                    <?= (int) $total ?>
                </h2>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Listado de juegos</h5>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-striped table-hover align-middle">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Lotería</th>
                                <th>Sorteo</th>
                                <th>Modalidad</th>
                                <th>Cantidad</th>
                                <th>Rango</th>
                                <th>Monto mínimo</th>
                                <th>Monto máximo</th>
                                <th>Estado</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if (!empty($juegos)): ?>

                            <?php foreach ($juegos as $juego): ?>

                                <tr>
                                    <td>
                                        <?= (int) ($juego['id'] ?? 0) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($juego['nombre_loteria'] ?? '') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($juego['nombre_sorteo'] ?? '') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($juego['modalidad'] ?? '') ?>
                                    </td>

                                    <td>
                                        <?= (int) ($juego['cantidad_numeros'] ?? 0) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($juego['numero_minimo'] ?? '') ?>
                                        -
                                        <?= htmlspecialchars($juego['numero_maximo'] ?? '') ?>
                                    </td>

                                    <td>
                                        RD$ <?= number_format((float) ($juego['monto_minimo'] ?? 0), 2) ?>
                                    </td>

                                    <td>
                                        RD$ <?= number_format((float) ($juego['monto_maximo'] ?? 0), 2) ?>
                                    </td>

                                    <td>
                                        <?php if ((int) ($juego['activo'] ?? 0) === 1): ?>
                                            <span class="badge bg-success">Activo</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="9" class="text-center">
                                    No hay juegos registrados.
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
