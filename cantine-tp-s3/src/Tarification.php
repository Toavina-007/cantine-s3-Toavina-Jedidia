<?php

declare(strict_types=1);

namespace App;

final class Tarification
{
    public static function calculerMontant(int $prixCouvert, int $couverts, int $jours, int $ecart): int
    {
        $repas = $couverts * $jours;
        $montant = $repas * $prixCouvert;

        if ($ecart >= 2 && $ecart <= 4) {
            $montant += intdiv($montant * 10, 100);
        }

        if ($repas >= 100) {
            $montant -= intdiv($montant * 10, 100);
        }

        return intdiv($montant + 99, 100) * 100;
    }
}
