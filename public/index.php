<?php
declare(strict_types=1);

// Punto de entrada único: todas las peticiones pasan por aquí.

use Fortafyt\BaseDatos;
use Fortafyt\Controladores\AdminControlador;
use Fortafyt\Controladores\PerfilControlador;
use Fortafyt\Controladores\ReservaControlador;
use Fortafyt\Controladores\SesionControlador;
use Fortafyt\Controladores\TiendaControlador;
use Fortafyt\Enrutador;

require __DIR__ . '/../src/arranque.php';

ini_set('display_errors', '0');
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);

$rutas = [
    'GET /login' => [SesionControlador::class, 'formularioLogin', Enrutador::PUBLICA],
    'POST /login' => [SesionControlador::class, 'entrar', Enrutador::PUBLICA],
    'GET /registro' => [SesionControlador::class, 'formularioRegistro', Enrutador::PUBLICA],
    'POST /registro' => [SesionControlador::class, 'registrar', Enrutador::PUBLICA],
    'POST /idioma' => [SesionControlador::class, 'cambiarIdioma', Enrutador::PUBLICA],
    'POST /salir' => [SesionControlador::class, 'salir', Enrutador::SOCIO],

    'GET /' => [ReservaControlador::class, 'inicio', Enrutador::SOCIO],
    'POST /reservas' => [ReservaControlador::class, 'reservar', Enrutador::SOCIO],
    'POST /reservas/cancelar' => [ReservaControlador::class, 'cancelar', Enrutador::SOCIO],

    'GET /tienda' => [TiendaControlador::class, 'catalogo', Enrutador::SOCIO],
    'GET /carrito' => [TiendaControlador::class, 'verCarrito', Enrutador::SOCIO],
    'POST /carrito/anadir' => [TiendaControlador::class, 'anadir', Enrutador::SOCIO],
    'POST /carrito/cantidad' => [TiendaControlador::class, 'cambiarCantidad', Enrutador::SOCIO],
    'POST /carrito/vaciar' => [TiendaControlador::class, 'vaciar', Enrutador::SOCIO],
    'POST /carrito/comprar' => [TiendaControlador::class, 'comprar', Enrutador::SOCIO],

    'GET /perfil' => [PerfilControlador::class, 'ver', Enrutador::SOCIO],
    'POST /perfil/medidas' => [PerfilControlador::class, 'guardarMedidas', Enrutador::SOCIO],
    'POST /perfil/foto' => [PerfilControlador::class, 'subirFoto', Enrutador::SOCIO],

    'GET /admin' => [AdminControlador::class, 'panel', Enrutador::ADMIN],
    'POST /admin/salas' => [AdminControlador::class, 'crearSala', Enrutador::ADMIN],
    'POST /admin/salas/borrar' => [AdminControlador::class, 'borrarSala', Enrutador::ADMIN],
    'POST /admin/usuarios/borrar' => [AdminControlador::class, 'borrarUsuario', Enrutador::ADMIN],
];

$ruta = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

try {
    (new Enrutador($rutas, BaseDatos::conectar()))->despachar($_SERVER['REQUEST_METHOD'], $ruta);
} catch (Throwable $error) {
    error_log((string) $error);
    http_response_code(500);
    echo 'Ha ocurrido un error. Inténtalo de nuevo más tarde.';
}
