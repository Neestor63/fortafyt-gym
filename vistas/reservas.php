<section class="panel">
    <h1><?= e(t('reservar')) ?></h1>
    <form method="post" action="/reservas" class="en-fila">
        <?= campo_csrf() ?>
        <label><?= e(t('actividad')) ?>
            <select name="id_sala" required>
                <option value=""><?= e(t('elige_actividad')) ?></option>
                <?php foreach ($salas as $sala): ?>
                    <option value="<?= $sala['id'] ?>"><?= e($sala['nombre']) ?></option>
                <?php endforeach ?>
            </select>
        </label>
        <label><?= e(t('fecha')) ?> <input type="date" name="fecha" min="<?= date('Y-m-d') ?>" required></label>
        <label><?= e(t('hora')) ?> <input type="time" name="hora" required></label>
        <button class="boton"><?= e(t('confirmar')) ?></button>
    </form>
</section>

<section class="panel">
    <h2><?= e(t('proximas')) ?></h2>
    <?php if ($reservas === []): ?>
        <p><?= e(t('sin_reservas')) ?></p>
    <?php else: ?>
        <div class="tabla"><table>
            <thead><tr><th><?= e(t('actividad')) ?></th><th><?= e(t('fecha')) ?></th><th><?= e(t('hora')) ?></th><th></th></tr></thead>
            <tbody>
                <?php foreach ($reservas as $reserva): $momento = strtotime($reserva['momento']) ?>
                    <tr>
                        <td><?= e($reserva['sala']) ?></td>
                        <td><?= date('d/m/Y', $momento) ?></td>
                        <td><?= date('H:i', $momento) ?></td>
                        <td>
                            <form method="post" action="/reservas/cancelar" data-confirmar="<?= e(t('confirmar_cancelar')) ?>">
                                <?= campo_csrf() ?>
                                <button class="enlace peligro" name="id" value="<?= $reserva['id'] ?>"><?= e(t('cancelar')) ?></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table></div>
    <?php endif ?>
</section>
