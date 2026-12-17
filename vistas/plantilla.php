<?php
$sesion = $_SESSION['usuario'] ?? null;
$oscuro = ($_COOKIE['modo'] ?? 'claro') === 'oscuro';
$rutaActual = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$menu = ['/' => 'nav_clases', '/tienda' => 'nav_tienda', '/carrito' => 'nav_carrito', '/perfil' => 'nav_perfil'];
if (($sesion['rol'] ?? '') === 'admin') {
    $menu['/admin'] = 'nav_admin';
}
?>
<!DOCTYPE html>
<html lang="<?= idioma() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> · Fortafyt</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;800&display=swap">
    <link rel="stylesheet" href="/assets/css/estilos.css">
    <script src="/assets/js/app.js" defer></script>
</head>
<body class="<?= $oscuro ? 'oscuro' : '' ?>">
    <header class="cabecera">
        <a class="logo" href="/">FORTAFYT</a>
        <?php if ($sesion !== null): ?>
            <nav class="menu" aria-label="<?= e(t('menu')) ?>">
                <?php foreach ($menu as $ruta => $clave): ?>
                    <a href="<?= $ruta ?>" <?= $ruta === $rutaActual ? 'aria-current="page"' : '' ?>>
                        <?= e(t($clave)) ?>
                        <?php if ($ruta === '/carrito' && ($unidades = (new Fortafyt\Carrito())->unidades()) > 0): ?>
                            <span class="contador"><?= $unidades ?></span>
                        <?php endif ?>
                    </a>
                <?php endforeach ?>
            </nav>
        <?php endif ?>
        <div class="opciones">
            <form method="post" action="/idioma">
                <?= campo_csrf() ?>
                <button class="enlace" name="idioma" value="<?= idioma() === 'es' ? 'en' : 'es' ?>">
                    <?= idioma() === 'es' ? 'English' : 'Español' ?>
                </button>
            </form>
            <button class="enlace" type="button" data-cambiar-tema><?= e(t('tema')) ?></button>
            <?php if ($sesion !== null): ?>
                <form method="post" action="/salir">
                    <?= campo_csrf() ?>
                    <button class="enlace"><?= e(t('salir')) ?></button>
                </form>
            <?php endif ?>
        </div>
    </header>

    <main>
        <?php if ($aviso !== null): ?>
            <p class="aviso aviso-<?= e($aviso['tipo']) ?>" role="status"><?= e($aviso['texto']) ?></p>
        <?php endif ?>
        <?= $contenido ?>
    </main>
</body>
</html>
