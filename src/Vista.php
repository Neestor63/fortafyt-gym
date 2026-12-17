<?php
declare(strict_types=1);

namespace Fortafyt;

final class Vista
{
    /** Pinta una vista dentro de la plantilla común. */
    public static function mostrar(string $vista, array $datos = []): void
    {
        $aviso = $_SESSION['aviso'] ?? null;
        unset($_SESSION['aviso']);

        extract($datos, EXTR_SKIP);
        ob_start();
        require RAIZ . "/vistas/$vista.php";
        $contenido = ob_get_clean();

        require RAIZ . '/vistas/plantilla.php';
    }
}
