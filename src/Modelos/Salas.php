<?php
declare(strict_types=1);

namespace Fortafyt\Modelos;

final class Salas extends Modelo
{
    public function todas(): array
    {
        return $this->ejecutar('SELECT id, nombre FROM salas ORDER BY nombre')->fetchAll();
    }

    public function existe(int $id): bool
    {
        return (bool) $this->ejecutar('SELECT 1 FROM salas WHERE id = ?', [$id])->fetchColumn();
    }

    public function crear(string $nombre): void
    {
        $this->ejecutar('INSERT INTO salas (nombre) VALUES (?)', [$nombre]);
    }

    public function borrar(int $id): void
    {
        $this->ejecutar('DELETE FROM salas WHERE id = ?', [$id]);
    }
}
