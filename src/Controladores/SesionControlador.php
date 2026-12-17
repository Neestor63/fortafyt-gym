<?php
declare(strict_types=1);

namespace Fortafyt\Controladores;

use Fortafyt\Modelos\Usuarios;
use Fortafyt\Vista;

final class SesionControlador extends Controlador
{
    private const MIN_CONTRASENA = 8;

    public function formularioLogin(): void
    {
        Vista::mostrar('login', ['titulo' => t('login')]);
    }

    public function entrar(): void
    {
        $usuario = (new Usuarios($this->db))->buscarPorEmail($this->texto('email'));
        $contrasena = (string) ($_POST['contrasena'] ?? '');

        if ($usuario === null || !password_verify($contrasena, $usuario['contrasena'])) {
            $this->redirigir('/login', 'error_login', 'error');
        }

        session_regenerate_id(true); // evita la fijación de sesión
        $_SESSION['usuario'] = [
            'id' => $usuario['id'],
            'nombre' => $usuario['nombre'],
            'rol' => $usuario['rol'],
            'foto' => $usuario['foto'],
        ];
        $this->redirigir('/');
    }

    public function formularioRegistro(): void
    {
        Vista::mostrar('registro', ['titulo' => t('registro'), 'minimo' => self::MIN_CONTRASENA]);
    }

    public function registrar(): void
    {
        $nombre = $this->texto('nombre');
        $email = $this->texto('email');
        $contrasena = (string) ($_POST['contrasena'] ?? '');

        if ($nombre === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->redirigir('/registro', 'error_datos', 'error');
        }
        if (strlen($contrasena) < self::MIN_CONTRASENA) {
            $this->redirigir('/registro', 'error_contrasena', 'error');
        }

        $usuarios = new Usuarios($this->db);
        if ($usuarios->buscarPorEmail($email) !== null) {
            $this->redirigir('/registro', 'error_email', 'error');
        }

        $usuarios->crear($nombre, $email, $contrasena);
        $this->redirigir('/login', 'cuenta_creada');
    }

    public function salir(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
        $this->redirigir('/login');
    }

    public function cambiarIdioma(): void
    {
        $idioma = $this->texto('idioma');
        if (in_array($idioma, ['es', 'en'], true)) {
            setcookie('idioma', $idioma, ['expires' => time() + 30 * 86400, 'path' => '/', 'samesite' => 'Lax']);
        }
        $this->redirigir('/');
    }
}
