<?php
declare(strict_types=1);

namespace Fortafyt;

final class Imc
{
    public function __construct(private float $peso, private float $altura)
    {
    }

    public function valor(): float
    {
        return round($this->peso / $this->altura ** 2, 1);
    }

    public function categoria(): string
    {
        return match (true) {
            $this->valor() < 18.5 => 'bajo',
            $this->valor() < 25 => 'saludable',
            $this->valor() < 30 => 'sobrepeso',
            default => 'obesidad',
        };
    }
}
