<?php
declare(strict_types=1);

namespace Fortafyt\Controladores;

use DateTimeImmutable;
use Fortafyt\Modelos\Reservas;
use Fortafyt\Modelos\Salas;
use Fortafyt\Vista;

final class ReservaControlador extends Controlador
{
    public function inicio(): void
    {
        Vista::mostrar('reservas', [
            'titulo' => t('nav_clases'),
            'salas' => (new Salas($this->db))->todas(),
            'reservas' => (new Reservas($this->db))->proximas($this->idUsuario()),
        ]);
    }

    public function reservar(): void
    {
        $momento = DateTimeImmutable::createFromFormat(
            '!Y-m-d H:i',
            $this->texto('fecha') . ' ' . $this->texto('hora')
        );
        $idSala = $this->entero('id_sala');

        if ($momento === false || !(new Salas($this->db))->existe($idSala)) {
            $this->redirigir('/', 'error_datos', 'error');
        }
        if ($momento <= new DateTimeImmutable()) {
            $this->redirigir('/', 'error_fecha', 'error');
        }

        $creada = (new Reservas($this->db))->crear($this->idUsuario(), $idSala, $momento);
        $this->redirigir('/', $creada ? 'reserva_ok' : 'error_reserva_repetida', $creada ? 'ok' : 'error');
    }

    public function cancelar(): void
    {
        (new Reservas($this->db))->cancelar($this->entero('id'), $this->idUsuario());
        $this->redirigir('/', 'reserva_cancelada');
    }
}
