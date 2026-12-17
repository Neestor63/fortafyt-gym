<?php
declare(strict_types=1);

// Funciones cortas que se usan en las vistas.

/** Escapa texto antes de imprimirlo en HTML. */
function e(string|int|float|null $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

function idioma(): string
{
    $idioma = $_COOKIE['idioma'] ?? 'es';

    return in_array($idioma, ['es', 'en'], true) ? $idioma : 'es';
}

/** Devuelve un texto traducido, o la propia clave si no existe. */
function t(string $clave): string
{
    static $textos = null;
    $textos ??= json_decode(
        (string) file_get_contents(RAIZ . '/lang/' . idioma() . '.json'),
        true,
        flags: JSON_THROW_ON_ERROR
    );

    return $textos[$clave] ?? $clave;
}

function precio(float $importe): string
{
    return number_format($importe, 2, ',', '.') . ' €';
}

function token_csrf(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function campo_csrf(): string
{
    return '<input type="hidden" name="csrf" value="' . e(token_csrf()) . '">';
}
