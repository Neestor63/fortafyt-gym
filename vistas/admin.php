<section class="panel">
    <h1><?= e(t('salas')) ?></h1>
    <form method="post" action="/admin/salas" class="en-fila">
        <?= campo_csrf() ?>
        <label><?= e(t('nombre')) ?> <input name="nombre" maxlength="50" required></label>
        <button class="boton"><?= e(t('crear_sala')) ?></button>
    </form>
    <div class="tabla"><table>
        <tbody>
            <?php foreach ($salas as $sala): ?>
                <tr>
                    <td><?= e($sala['nombre']) ?></td>
                    <td class="numero">
                        <form method="post" action="/admin/salas/borrar" data-confirmar="<?= e(t('confirmar_borrar')) ?>">
                            <?= campo_csrf() ?>
                            <button class="enlace peligro" name="id" value="<?= $sala['id'] ?>"><?= e(t('borrar')) ?></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table></div>
</section>

<section class="panel">
    <h2><?= e(t('usuarios')) ?></h2>
    <div class="tabla"><table>
        <thead><tr><th><?= e(t('nombre')) ?></th><th><?= e(t('email')) ?></th><th><?= e(t('rol')) ?></th><th></th></tr></thead>
        <tbody>
            <?php foreach ($usuarios as $usuario): ?>
                <tr>
                    <td><?= e($usuario['nombre']) ?></td>
                    <td><?= e($usuario['email']) ?></td>
                    <td><?= e($usuario['rol']) ?></td>
                    <td class="numero">
                        <?php if ((int) $usuario['id'] !== (int) $_SESSION['usuario']['id']): ?>
                            <form method="post" action="/admin/usuarios/borrar" data-confirmar="<?= e(t('confirmar_borrar')) ?>">
                                <?= campo_csrf() ?>
                                <button class="enlace peligro" name="id" value="<?= $usuario['id'] ?>"><?= e(t('borrar')) ?></button>
                            </form>
                        <?php endif ?>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table></div>
</section>
