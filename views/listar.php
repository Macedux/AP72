<div class="toolbar">
    <a href="index.php?action=crear" class="btn btn-primary">+ Añadir vehículo</a>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tipo</th>
                <th>Marca / Modelo</th>
                <th>Matrícula</th>
                <th>Precio día</th>
                <th>Características</th>
                <th>Calcular alquiler</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>

        <?php if (empty($vehiculos)): ?>
            <tr>
                <td colspan="8">
                    <div class="empty">
                        <p>No hay vehículos en la flota todavía.</p>
                        <a href="index.php?action=crear" class="btn btn-primary">Añadir el primero</a>
                    </div>
                </td>
            </tr>
        <?php else: ?>
            <?php foreach ($vehiculos as $v): ?>
            <tr>
                <td><?= $v->getId() ?></td>

                <td>
                    <?php if ($v instanceof Coche): ?>
                        <span class="badge badge-coche">Coche</span>
                    <?php elseif ($v instanceof Motocicleta): ?>
                        <span class="badge badge-moto">Moto</span>
                    <?php endif; ?>
                </td>

                <td>
                    <strong><?= $v->getMarca() ?></strong>
                    <span style="color:var(--text-muted)"> <?= $v->getModelo() ?></span>
                </td>

                <td><?= $v->getMatricula() ?></td>

                <td>
                    <span class="price"><?= $v->getPrecioDia() ?></span>
                </td>

                <td class="specs">
                    <?php if ($v instanceof Coche): ?>
                        <?= $v->getNumeroPuertas() ?> puertas · <?= $v->getTipoCombustible() ?>
                    <?php elseif ($v instanceof Motocicleta): ?>
                        <?= $v->getCilindrada() ?>cc · Casco: <?= $v->getIncluyeCasco() ? "Sí" : "No" ?>
                    <?php endif; ?>
                </td>

                <td>
                    <form method="POST" action="index.php?action=calcular" class="calc-row">
                        <input type="hidden" name="id" value="<?= $v->getId() ?>">
                        <input type="number" name="dias" min="1" value="<?= $_SESSION['calculos'][$v->getId()]['dias'] ?? 1 ?>" class="dias-input">
                        <span class="dias-label">días</span>
                        <button type="submit" class="btn btn-primary" style="padding: 6px 12px; font-size:12px;">Calcular</button>
                        <?php if (isset($_SESSION['calculos'][$v->getId()])): ?>
                            <span class="coste-result">
                                <?= number_format($_SESSION['calculos'][$v->getId()]['resultado'], 2) ?> €
                            </span>
                        <?php endif; ?>
                    </form>
                </td>

                <td>
                    <div class="actions">
                        <a href="index.php?action=editar&id=<?= $v->getId() ?>" class="btn btn-edit">Editar</a>
                        <a href="index.php?action=eliminar&id=<?= $v->getId() ?>" class="btn btn-danger"
                           onclick="return confirm('¿Eliminar este vehículo?')">Eliminar</a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>

        </tbody>
    </table>
</div>

