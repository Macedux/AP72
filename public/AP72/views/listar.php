<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Flota de Vehículos</title>
</head>

<body>

    <h1>Lista de Vehículos</h1>

    <a href="index.php?action=crear">Añadir vehículo</a>

    <br><br>

    <table border="1">

        <tr>
            <th>ID</th>
            <th>Tipo</th>
            <th>Marca</th>
            <th>Modelo</th>
            <th>Matrícula</th>
            <th>Precio Día</th>
            <th>Características</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($vehiculos as $v) { ?>

            <tr>

                <td><?= $v->getId() ?></td>

                <td>
                    <?php
                    if ($v instanceof Coche) {
                        echo "Coche";
                    } elseif ($v instanceof Motocicleta) {
                        echo "Motocicleta";
                    }
                    ?>
                </td>

                <td><?= $v->getMarca() ?></td>
                <td><?= $v->getModelo() ?></td>
                <td><?= $v->getMatricula() ?></td>
                <td><?= $v->getPrecioDia() ?></td>

                <td>
                    <?php
                    if ($v instanceof Coche) {
                        echo "Puertas: " . $v->getNumeroPuertas() .
                            " | Combustible: " . $v->getTipoCombustible();
                    }

                    if ($v instanceof Motocicleta) {
                        echo "Cilindrada: " . $v->getCilindrada() .
                            " | Casco: " . ($v->getIncluyeCasco() ? "Sí" : "No");
                    }
                    ?>
                </td>

                <td>
                    <a href="index.php?action=eliminar&id=<?= $v->getId() ?>">Eliminar</a>
                    <a href="index.php?action=editar&id=<?= $v->getId() ?>">Editar</a>
                </td>

            </tr>

        <?php } ?>

    </table>

</body>

</html>