<?php
declare(strict_types=1);

namespace Fortafyt\Controladores;

use Fortafyt\Carrito;
use Fortafyt\Modelos\Pedidos;
use Fortafyt\Modelos\Productos;
use Fortafyt\Vista;

final class TiendaControlador extends Controlador
{
    public function catalogo(): void
    {
        Vista::mostrar('tienda', [
            'titulo' => t('nav_tienda'),
            'productos' => (new Productos($this->db))->todos(),
        ]);
    }

    public function verCarrito(): void
    {
        $lineas = $this->lineas();
        Vista::mostrar('carrito', [
            'titulo' => t('nav_carrito'),
            'lineas' => $lineas,
            'total' => Carrito::total($lineas),
        ]);
    }

    public function anadir(): void
    {
        $id = $this->entero('id');
        if ((new Productos($this->db))->porIds([$id]) === []) {
            $this->redirigir('/tienda', 'error_datos', 'error');
        }
        $anadido = (new Carrito())->anadir($id);
        $this->redirigir('/tienda', $anadido ? 'producto_anadido' : 'limite_producto', $anadido ? 'ok' : 'error');
    }

    public function cambiarCantidad(): void
    {
        (new Carrito())->cambiar($this->entero('id'), $this->entero('cantidad'));
        $this->redirigir('/carrito');
    }

    public function vaciar(): void
    {
        (new Carrito())->vaciar();
        $this->redirigir('/carrito');
    }

    public function comprar(): void
    {
        $lineas = $this->lineas();
        if ($lineas === []) {
            $this->redirigir('/carrito');
        }
        (new Pedidos($this->db))->crear($this->idUsuario(), $lineas);
        (new Carrito())->vaciar();
        $this->redirigir('/carrito', 'compra_ok');
    }

    /** Une las cantidades de la sesión con los precios de la base de datos. */
    private function lineas(): array
    {
        $cantidades = (new Carrito())->cantidades();

        return array_map(
            static fn (array $producto): array => $producto + ['cantidad' => $cantidades[$producto['id']]],
            (new Productos($this->db))->porIds(array_keys($cantidades))
        );
    }
}
