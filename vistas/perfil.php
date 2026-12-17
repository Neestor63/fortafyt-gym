<div class="dos-columnas">
    <section class="panel centrado">
        <h1><?= e(t('pase')) ?></h1>
        <p><?= e(t('pase_desc')) ?></p>
        <img class="qr" width="220" height="220" alt="<?= e(t('pase')) ?>"
             src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&amp;data=<?= e($usuario['codigo_acceso']) ?>">
    </section>

    <section class="panel">
        <h2><?= e(t('imc')) ?></h2>
        <form method="post" action="/perfil/medidas" class="apilado">
            <?= campo_csrf() ?>
            <label><?= e(t('peso')) ?> <input type="number" name="peso" step="0.1" min="20" max="300" value="<?= e($usuario['peso']) ?>" required></label>
            <label><?= e(t('altura')) ?> <input type="number" name="altura" step="0.01" min="1" max="2.5" value="<?= e($usuario['altura']) ?>" required></label>
            <button class="boton"><?= e(t('guardar')) ?></button>
        </form>
        <?php if ($imc !== null): ?>
            <p class="imc imc-<?= $imc->categoria() ?>"><strong><?= $imc->valor() ?></strong> <?= e(t('imc_' . $imc->categoria())) ?></p>
        <?php endif ?>
    </section>

    <section class="panel">
        <h2><?= e(t('foto')) ?></h2>
        <?php if ($usuario['foto'] !== null): ?>
            <img class="avatar" src="/uploads/<?= e($usuario['foto']) ?>" alt="<?= e($usuario['nombre']) ?>">
        <?php endif ?>
        <form method="post" action="/perfil/foto" enctype="multipart/form-data" class="apilado">
            <?= campo_csrf() ?>
            <label><?= e(t('foto_ayuda')) ?> <input type="file" name="foto" accept="image/jpeg,image/png,image/webp" required></label>
            <button class="boton"><?= e(t('subir')) ?></button>
        </form>
    </section>
</div>
