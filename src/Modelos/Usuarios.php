<?php
declare(strict_types=1);

namespace Fortafyt\Modelos;

final class Usuarios extends Modelo
{
    public function crear(string $nombre, string $email, string $contrasena, string $rol = 'socio'): void
    {
        $this->ejecutar(
            'INSERT INTO usuarios (nombre, email, contrasena, rol, codigo_acceso) VALUES (?, ?, ?, ?, ?)',
            [$nombre, $email, password_hash($contrasena, PASSWORD_DEFAULT), $rol, bin2hex(random_bytes(16))]
        );
    }

    public function buscar(int $id): ?array
    {
        return $this->ejecutar('SELECT * FROM usuarios WHERE id = ?', [$id])->fetch() ?: null;
    }

    public function buscarPorEmail(string $email): ?array
    {
        return $this->ejecutar('SELECT * FROM usuarios WHERE email = ?', [$email])->fetch() ?: null;
    }

    public function todos(): array
    {
        return $this->ejecutar('SELECT id, nombre, email, rol FROM usuarios ORDER BY nombre')->fetchAll();
    }

    public function guardarMedidas(int $id, float $peso, float $altura): void
    {
        $this->ejecutar('UPDATE usuarios SET peso = ?, altura = ? WHERE id = ?', [$peso, $altura, $id]);
    }

    public function guardarFoto(int $id, string $archivo): void
    {
        $this->ejecutar('UPDATE usuarios SET foto = ? WHERE id = ?', [$archivo, $id]);
    }

    public function borrar(int $id): void
    {
        $this->ejecutar('DELETE FROM usuarios WHERE id = ?', [$id]);
    }
}
