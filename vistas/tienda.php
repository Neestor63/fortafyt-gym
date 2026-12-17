<h1><?= e(t('productos')) ?></h1>
<div class="catalogo">
    <?php foreach ($productos as $producto): ?>
        <article class="producto">
            <img src="/assets/img/productos/<?= e($producto['clave']) ?>.jpg" alt="" width="1024" height="1024" loading="lazy">
            <div>
                <h2><?= e(t($producto['clave'])) ?></h2>
                <p><?= e(t($producto['clave'] . '_desc')) ?></p>
                <form method="post" action="/carrito/anadir">
                    <?= campo_csrf() ?>
                    <strong><?= precio((float) $producto['precio']) ?></strong>
                    <button class="boton" name="id" value="<?= $producto['id'] ?>"><?= e(t('anadir')) ?></button>
                </form>
            </div>
        </article>
    <?php endforeach ?>
</div>
