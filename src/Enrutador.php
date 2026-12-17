<?php
declare(strict_types=1);

namespace Fortafyt;

use PDO;

final class Enrutador
{
    public const PUBLICA = 'publica';
    public const SOCIO = 'socio';
    public const ADMIN = 'admin';

    /** @param array<string, array{class-string, string, string}> $rutas */
    public function __construct(private array $rutas, private PDO $db)
    {
    }

    public function despachar(string $metodo, string $ruta): void
    {
        $destino = $this->rutas["$metodo $ruta"] ?? null;
        if ($destino === null) {
            $this->error(404, 'error_404');
            return;
        }

        [$clase, $accion, $acceso] = $destino;

        if ($acceso !== self::PUBLICA && !isset($_SESSION['usuario'])) {
            header('Location: /login');
            return;
        }
        if ($acceso === self::ADMIN && $_SESSION['usuario']['rol'] !== 'admin') {
            $this->error(403, 'error_403');
            return;
        }
        if ($metodo === 'POST' && !$this->csrfValido()) {
            $this->error(419, 'error_csrf');
            return;
        }

        (new $clase($this->db))->$accion();
    }

    private function csrfValido(): bool
    {
        $enviado = $_POST['csrf'] ?? '';

        return is_string($enviado) && hash_equals(token_csrf(), $enviado);
    }

    private function error(int $codigo, string $clave): void
    {
        http_response_code($codigo);
        Vista::mostrar('error', ['titulo' => (string) $codigo, 'mensaje' => t($clave)]);
    }
}
