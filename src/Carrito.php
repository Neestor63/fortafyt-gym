<?php
declare(strict_types=1);

namespace Fortafyt;

/** Carrito guardado en la sesión: [id de producto => cantidad]. */
final class Carrito
{
    public const MAXIMO = 20;

    /** @return array<int, int> */
    public function cantidades(): array
    {
        return $_SESSION['carrito'] ?? [];
    }

    public function anadir(int $id): bool
    {
        $actual = $this->cantidades()[$id] ?? 0;
        if ($actual >= self::MAXIMO) {
            return false;
        }
        $_SESSION['carrito'][$id] = $actual + 1;

        return true;
    }

    public function cambiar(int $id, int $cantidad): void
    {
        if (!isset($this->cantidades()[$id])) {
            return;
        }
        if ($cantidad < 1) {
            unset($_SESSION['carrito'][$id]);
            return;
        }
        $_SESSION['carrito'][$id] = min($cantidad, self::MAXIMO);
    }

    public function vaciar(): void
    {
        $_SESSION['carrito'] = [];
    }

    public function unidades(): int
    {
        return array_sum($this->cantidades());
    }

    public static function total(array $lineas): float
    {
        return array_sum(array_map(
            static fn (array $linea): float => (float) $linea['precio'] * $linea['cantidad'],
            $lineas
        ));
    }
}
