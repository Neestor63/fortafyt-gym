<section class="panel estrecho">
    <h1><?= e(t('registro')) ?></h1>
    <form method="post" action="/registro" class="apilado">
        <?= campo_csrf() ?>
        <label><?= e(t('nombre')) ?> <input name="nombre" maxlength="100" autocomplete="name" required></label>
        <label><?= e(t('email')) ?> <input type="email" name="email" autocomplete="email" required></label>
        <label><?= e(t('contrasena')) ?> <input type="password" name="contrasena" minlength="<?= $minimo ?>" autocomplete="new-password" required></label>
        <button class="boton"><?= e(t('crear_cuenta')) ?></button>
    </form>
    <p><?= e(t('con_cuenta')) ?> <a href="/login"><?= e(t('login')) ?></a></p>
</section>
