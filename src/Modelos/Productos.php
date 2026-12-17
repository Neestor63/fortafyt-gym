<?php
declare(strict_types=1);

namespace Fortafyt\Modelos;

final class Productos extends Modelo
{
    public function todos(): array
    {
        return $this->ejecutar('SELECT id, clave, precio FROM productos ORDER BY id')->fetchAll();
    }

    /** @param int[] $ids */
    public function porIds(array $ids): array
    {
        if ($ids === []) {
            return [];
        }
        $huecos = implode(', ', array_fill(0, count($ids), '?'));

        return $this->ejecutar("SELECT id, clave, precio FROM productos WHERE id IN ($huecos) ORDER BY id", $ids)
            ->fetchAll();
    }
}
