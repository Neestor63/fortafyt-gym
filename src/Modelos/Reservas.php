<?php
declare(strict_types=1);

namespace Fortafyt\Modelos;

use DateTimeImmutable;

final class Reservas extends Modelo
{
    public function proximas(int $idUsuario): array
    {
        return $this->ejecutar(
            'SELECT r.id, r.momento, s.nombre AS sala
               FROM reservas r
               JOIN salas s ON s.id = r.id_sala
              WHERE r.id_usuario = ? AND r.momento >= ?
              ORDER BY r.momento',
            [$idUsuario, date('Y-m-d H:i:s')]
        )->fetchAll();
    }

    /** Devuelve false si el socio ya tenía esa misma reserva. */
    public function crear(int $idUsuario, int $idSala, DateTimeImmutable $momento): bool
    {
        $consulta = $this->ejecutar(
            'INSERT IGNORE INTO reservas (id_usuario, id_sala, momento) VALUES (?, ?, ?)',
            [$idUsuario, $idSala, $momento->format('Y-m-d H:i:s')]
        );

        return $consulta->rowCount() === 1;
    }

    /** Solo borra la reserva si pertenece al socio. */
    public function cancelar(int $id, int $idUsuario): void
    {
        $this->ejecutar('DELETE FROM reservas WHERE id = ? AND id_usuario = ?', [$id, $idUsuario]);
    }
}
