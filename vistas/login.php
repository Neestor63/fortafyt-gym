<section class="panel estrecho">
    <h1><?= e(t('login')) ?></h1>
    <form method="post" action="/login" class="apilado">
        <?= campo_csrf() ?>
        <label><?= e(t('email')) ?> <input type="email" name="email" autocomplete="email" required></label>
        <label><?= e(t('contrasena')) ?> <input type="password" name="contrasena" autocomplete="current-password" required></label>
        <button class="boton"><?= e(t('entrar')) ?></button>
    </form>
    <p><?= e(t('sin_cuenta')) ?> <a href="/registro"><?= e(t('registro')) ?></a></p>
</section>
