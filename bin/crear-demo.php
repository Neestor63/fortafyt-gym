<?php
declare(strict_types=1);

// Crea dos cuentas de prueba para desarrollo. No usar en producción.

use Fortafyt\BaseDatos;
use Fortafyt\Modelos\Usuarios;

require __DIR__ . '/../src/arranque.php';

$usuarios = new Usuarios(BaseDatos::conectar());
foreach ([['Admin', 'admin@example.com', 'admin'], ['Socio', 'socio@example.com', 'socio']] as [$nombre, $email, $rol]) {
    if ($usuarios->buscarPorEmail($email) === null) {
        $usuarios->crear($nombre, $email, 'demo-fortafyt', $rol);
        echo "Creado: $email\n";
    }
}
