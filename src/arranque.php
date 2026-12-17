<?php
declare(strict_types=1);

// Arranque común: carga de clases, sesión y zona horaria.

const RAIZ = __DIR__ . '/..';

date_default_timezone_set('Atlantic/Canary');

spl_autoload_register(static function (string $clase): void {
    $prefijo = 'Fortafyt\\';
    if (!str_starts_with($clase, $prefijo)) {
        return;
    }
    $archivo = __DIR__ . '/' . str_replace('\\', '/', substr($clase, strlen($prefijo))) . '.php';
    if (is_file($archivo)) {
        require $archivo;
    }
});

require __DIR__ . '/ayudas.php';
