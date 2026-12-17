<?php
declare(strict_types=1);

namespace Fortafyt\Modelos;

use Fortafyt\Carrito;
use Throwable;

final class Pedidos extends Modelo
{
    /** Guarda el pedido y sus líneas en una transacción: o se graba todo, o nada. */
    public function crear(int $idUsuario, array $lineas): void
    {
        $this->db->beginTransaction();
        try {
            $this->ejecutar(
                'INSERT INTO pedidos (id_usuario, total) VALUES (?, ?)',
                [$idUsuario, Carrito::total($lineas)]
            );
            $idPedido = (int) $this->db->lastInsertId();

            foreach ($lineas as $linea) {
                $this->ejecutar(
                    'INSERT INTO lineas_pedido (id_pedido, id_producto, cantidad, precio) VALUES (?, ?, ?, ?)',
                    [$idPedido, $linea['id'], $linea['cantidad'], $linea['precio']]
                );
            }
            $this->db->commit();
        } catch (Throwable $error) {
            $this->db->rollBack();
            throw $error;
        }
    }
}
