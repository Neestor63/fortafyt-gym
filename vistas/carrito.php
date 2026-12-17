<section class="panel medio">
    <h1><?= e(t('nav_carrito')) ?></h1>
    <?php if ($lineas === []): ?>
        <p><?= e(t('carrito_vacio')) ?></p>
        <a class="boton" href="/tienda"><?= e(t('ir_tienda')) ?></a>
    <?php else: ?>
        <div class="tabla"><table>
            <thead><tr><th><?= e(t('producto')) ?></th><th><?= e(t('cantidad')) ?></th><th class="numero"><?= e(t('precio')) ?></th></tr></thead>
            <tbody>
                <?php foreach ($lineas as $linea): ?>
                    <tr>
                        <td><?= e(t($linea['clave'])) ?></td>
                        <td>
                            <form method="post" action="/carrito/cantidad" class="cantidad">
                                <?= campo_csrf() ?>
                                <input type="hidden" name="id" value="<?= $linea['id'] ?>">
                                <button name="cantidad" value="<?= $linea['cantidad'] - 1 ?>" aria-label="<?= e(t('quitar_uno')) ?>">−</button>
                                <span><?= $linea['cantidad'] ?></span>
                                <button name="cantidad" value="<?= $linea['cantidad'] + 1 ?>" aria-label="<?= e(t('anadir_uno')) ?>" <?= $linea['cantidad'] >= Fortafyt\Carrito::MAXIMO ? 'disabled' : '' ?>>+</button>
                            </form>
                        </td>
                        <td class="numero"><?= precio($linea['precio'] * $linea['cantidad']) ?></td>
                    </tr>
                <?php endforeach ?>
            </tbody>
            <tfoot><tr><th colspan="2"><?= e(t('total')) ?></th><td class="numero total"><?= precio($total) ?></td></tr></tfoot>
        </table></div>
        <div class="acciones">
            <form method="post" action="/carrito/vaciar"><?= campo_csrf() ?><button class="enlace peligro"><?= e(t('vaciar')) ?></button></form>
            <form method="post" action="/carrito/comprar"><?= campo_csrf() ?><button class="boton"><?= e(t('comprar')) ?></button></form>
        </div>
    <?php endif ?>
</section>
