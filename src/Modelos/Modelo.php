<?php
declare(strict_types=1);

namespace Fortafyt\Modelos;

use PDO;
use PDOStatement;

abstract class Modelo
{
    public function __construct(protected PDO $db)
    {
    }

    /** Todas las consultas pasan por aquí, siempre preparadas. */
    protected function ejecutar(string $sql, array $parametros = []): PDOStatement
    {
        $consulta = $this->db->prepare($sql);
        $consulta->execute($parametros);

        return $consulta;
    }
}
