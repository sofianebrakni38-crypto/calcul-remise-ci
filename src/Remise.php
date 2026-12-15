
<?php

class Remise
{
    public float $remise = 0.0;

    public function calcul(float $montant): float
    {
        $this->remise = $montant * 0.10;

        return $this->remise;
    }
}
