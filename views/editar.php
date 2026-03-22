<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Editar Vehículo</title>
</head>

<body>

    <h1>Editar Vehículo</h1>

    <form method="POST" action="index.php?action=editar">

        <input type="hidden" name="id" value="<?= $vehiculo->getId() ?>">

        <label>Marca:</label>
        <input type="text" name="marca" value="<?= $vehiculo->getMarca() ?>" required>

        <br><br>

        <label>Modelo:</label>
        <input type="text" name="modelo" value="<?= $vehiculo->getModelo() ?>" required>

        <br><br>

        <label>Matrícula:</label>
        <input type="text" name="matricula" value="<?= $vehiculo->getMatricula() ?>" required>

        <br><br>

        <label>Precio por día:</label>
        <input type="number" step="0.01" name="precioDia" value="<?= $vehiculo->getPrecioDia() ?>" required>

        <br><br>

        <?php if ($vehiculo instanceof Coche) { ?>

            <h3>Datos del coche</h3>

            <label>Número de puertas:</label>
            <input type="number" name="numeroPuertas" value="<?= $vehiculo->getNumeroPuertas() ?>">

            <br><br>

            <label>Tipo de combustible:</label>
            <input type="text" name="tipoCombustible" value="<?= $vehiculo->getTipoCombustible() ?>">

        <?php } ?>

        <?php if ($vehiculo instanceof Motocicleta) { ?>

            <h3>Datos de la motocicleta</h3>

            <label>Cilindrada:</label>
            <input type="number" name="cilindrada" value="<?= $vehiculo->getCilindrada() ?>">

            <br><br>

            <label>Incluye casco:</label>
            <input type="checkbox" name="incluyeCasco" value="1" <?= $vehiculo->getIncluyeCasco() ? "checked" : "" ?>>

        <?php } ?>

        <br><br>

        <button type="submit" class="btn btn-primary">Actualizar</button>

    </form>

    <br>

    <a href="index.php" class="btn btn-edit">← Volver</a>

</body>

</html>