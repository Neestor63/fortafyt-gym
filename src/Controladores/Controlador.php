<?php
declare(strict_types=1);

namespace Fortafyt\Controladores;

use PDO;

abstract class Controlador
{
    public function __construct(protected PDO $db)
    {
    }

    /** Redirige tras un POST y deja un aviso para la siguiente página. */
    protected function redirigir(string $ruta, ?string $aviso = null, string $tipo = 'ok'): never
    {
        if ($aviso !== null) {
            $_SESSION['aviso'] = ['texto' => t($aviso), 'tipo' => $tipo];
        }
        header("Location: $ruta");
        exit;
    }

    protected function idUsuario(): int
    {
        return (int) $_SESSION['usuario']['id'];
    }

    protected function texto(string $campo): string
    {
        $valor = $_POST[$campo] ?? '';

        return is_string($valor) ? trim($valor) : '';
    }

    protected function entero(string $campo): int
    {
        return (int) filter_input(INPUT_POST, $campo, FILTER_VALIDATE_INT);
    }
}
