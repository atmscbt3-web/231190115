<?php include 'logica.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Multa de Biblioteca</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">

    <style>
        .info-box {
            max-width: 600px;
            margin: 0 auto;
        }

        .form-box {
            max-width: 500px;    /* ancho más elegante */
            margin: 0 auto;      /* centrado horizontal */
        }
    </style>
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card p-4 shadow info-box mb-4 text-center">
        <h4 class="mb-3">¿Cómo funciona el sistema de multas?</h4>

        <p class="mb-1"><strong>Multa base:</strong> $5 por cada libro atrasado.</p>
        <p class="mb-1"><strong>Recargo:</strong> $2 por cada día de retraso por libro.</p>
        <p class="mb-1"><strong>Descuento del 20%:</strong> Si se devuelven todos los libros el mismo día (0 días de retraso).</p>

        <p class="text-muted">Ingresa tus datos abajo para calcular el monto total.</p>
    </div>
    <div class="card p-4 shadow form-box">
        <h3 class="mb-3 text-center">Cálculo de multa</h3>

        <form method="POST" action="">
            <div class="mb-3">
                <label>Cantidad de libros atrasados</label>
                <input type="number" name="libros" class="form-control" required min="1">
            </div>

            <div class="mb-3">
                <label>Días de retraso</label>
                <input type="number" name="dias" class="form-control" required min="0">
            </div>

            <button type="submit" class="btn btn-primary w-100">Calcular</button>
        </form>

        <?php if ($error): ?>
            <div class="alert alert-danger mt-3 text-center">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if ($mensaje): ?>
            <div class="alert alert-success mt-3 text-center">
                <?php echo $mensaje; ?>
                <?php if ($extra): ?>
                    <br><small><?php echo $extra; ?></small>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </div>

</div>

<script src="js/bootstrap.min.js"></script>
</body>
</html>


