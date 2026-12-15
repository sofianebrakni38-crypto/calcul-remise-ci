<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/Remise.php';

final class RemiseTest extends TestCase
{
    public function testCalculRemise(): void
    {
        $remise = new Remise();

        self::assertSame(10.0, $remise->calcul(100.0));
    }

    public function testCalculRemisePourCinquanteEuros(): void
    {
        $remise = new Remise();

        self::assertSame(5.0, $remise->calcul(50.0));
    }

    public function testCalculRemisePourZero(): void
    {
        $remise = new Remise();

        self::assertSame(0.0, $remise->calcul(0.0));
    }
}