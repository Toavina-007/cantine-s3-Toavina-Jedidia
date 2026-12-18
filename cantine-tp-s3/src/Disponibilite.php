<?php

declare(strict_types=1);

namespace App;

use PDO;

final class Disponibilite
{
    public const CAPACITE_PAR_JOUR = 120;

    public static function controlerR3(string $dateJour, string $dateDebut): ?string
    {
        $jour = Validation::lireDate($dateJour);
        $debut = Validation::lireDate($dateDebut);

        if ($jour === null || $debut === null) {
            return 'R3 : la date du jour et la date de début doivent être au format AAAA-MM-JJ.';
        }

        $ecart = (int) $jour->diff($debut)->format('%r%a');
        if ($ecart < 2) {
            return 'R3 : le premier jour doit tomber au moins 2 jours après la date du jour.';
        }

        return null;
    }

    public static function controlerR4(PDO $pdo, string $dateDebut, string $dateFin, int $couverts): ?string
    {
        $jour = Validation::lireDate($dateDebut);
        $fin = Validation::lireDate($dateFin);

        if ($jour === null || $fin === null) {
            return 'R4 : les dates doivent être au format AAAA-MM-JJ.';
        }

        while ($jour <= $fin) {
            $texte = $jour->format('Y-m-d');
            $reserves = self::couvertsReserves($pdo, $texte);

            if ($reserves + $couverts > self::CAPACITE_PAR_JOUR) {
                $restants = max(0, self::CAPACITE_PAR_JOUR - $reserves);

                return "R4 : le $texte, il reste $restants couverts disponibles sur " . self::CAPACITE_PAR_JOUR . " ($reserves déjà réservés).";
            }

            $jour->modify('+1 day');
        }

        return null;
    }

    public static function couvertsReserves(PDO $pdo, string $jour): int
    {
        $stmt = $pdo->prepare(
            'SELECT COALESCE(SUM(couverts), 0) FROM reservations
             WHERE statut = \'confirmee\' AND date_debut <= :jour AND date_fin >= :jour'
        );
        $stmt->execute([':jour' => $jour]);

        return (int) $stmt->fetchColumn();
    }
}
