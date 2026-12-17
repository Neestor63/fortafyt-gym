<?php
declare(strict_types=1);

namespace Fortafyt\Controladores;

use Fortafyt\Modelos\Salas;
use Fortafyt\Modelos\Usuarios;
use Fortafyt\Vista;

final class AdminControlador extends Controlador
{
    public function panel(): void
    {
        Vista::mostrar('admin', [
            'titulo' => t('nav_admin'),
            'salas' => (new Salas($this->db))->todas(),
            'usuarios' => (new Usuarios($this->db))->todos(),
        ]);
    }

    public function crearSala(): void
    {
        $nombre = $this->texto('nombre');
        if ($nombre === '' || mb_strlen($nombre) > 50) {
            $this->redirigir('/admin', 'error_datos', 'error');
        }
        (new Salas($this->db))->crear($nombre);
        $this->redirigir('/admin', 'sala_creada');
    }

    public function borrarSala(): void
    {
        (new Salas($this->db))->borrar($this->entero('id'));
        $this->redirigir('/admin', 'sala_borrada');
    }

    public function borrarUsuario(): void
    {
        $id = $this->entero('id');
        if ($id === $this->idUsuario()) {
            $this->redirigir('/admin', 'error_autoborrado', 'error');
        }
        (new Usuarios($this->db))->borrar($id);
        $this->redirigir('/admin', 'usuario_borrado');
    }
}
