<?php
declare(strict_types=1);

namespace Fortafyt\Controladores;

use finfo;
use Fortafyt\Imc;
use Fortafyt\Modelos\Usuarios;
use Fortafyt\Vista;

final class PerfilControlador extends Controlador
{
    private const MAX_FOTO = 5 * 1024 * 1024;
    private const TIPOS_FOTO = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    public function ver(): void
    {
        $usuario = (new Usuarios($this->db))->buscar($this->idUsuario());
        $imc = $usuario['peso'] !== null
            ? new Imc((float) $usuario['peso'], (float) $usuario['altura'])
            : null;

        Vista::mostrar('perfil', ['titulo' => t('nav_perfil'), 'usuario' => $usuario, 'imc' => $imc]);
    }

    public function guardarMedidas(): void
    {
        $peso = (float) $this->texto('peso');
        $altura = (float) $this->texto('altura');

        if ($peso < 20 || $peso > 300 || $altura < 1 || $altura > 2.5) {
            $this->redirigir('/perfil', 'error_medidas', 'error');
        }
        (new Usuarios($this->db))->guardarMedidas($this->idUsuario(), $peso, $altura);
        $this->redirigir('/perfil', 'medidas_ok');
    }

    public function subirFoto(): void
    {
        $foto = $_FILES['foto'] ?? null;
        if ($foto === null || $foto['error'] !== UPLOAD_ERR_OK || $foto['size'] > self::MAX_FOTO) {
            $this->redirigir('/perfil', 'error_foto', 'error');
        }

        // Se comprueba el contenido real del archivo, no la extensión que envía el navegador.
        $extension = self::TIPOS_FOTO[(new finfo(FILEINFO_MIME_TYPE))->file($foto['tmp_name'])] ?? null;
        if ($extension === null) {
            $this->redirigir('/perfil', 'error_foto', 'error');
        }

        $nombre = bin2hex(random_bytes(16)) . ".$extension";
        if (!move_uploaded_file($foto['tmp_name'], RAIZ . "/public/uploads/$nombre")) {
            $this->redirigir('/perfil', 'error_foto', 'error');
        }

        $anterior = $_SESSION['usuario']['foto'];
        if ($anterior !== null && is_file(RAIZ . "/public/uploads/$anterior")) {
            unlink(RAIZ . "/public/uploads/$anterior");
        }
        (new Usuarios($this->db))->guardarFoto($this->idUsuario(), $nombre);
        $_SESSION['usuario']['foto'] = $nombre;
        $this->redirigir('/perfil', 'foto_ok');
    }
}
