<?php

declare(strict_types=1);

namespace App;

use PDO;

final class Annulation
{
    public static function annuler(PDO $pdo, string $id, string $dateJour): array
    {
        $reservation = false;
        if (preg_match('/^[0-9]{1,9}$/D', $id) === 1) {
            $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
            $stmt->execute([':id' => (int) $id]);
            $reservation = $stmt->fetch();
        }

        if ($reservation === false) {
            return self::refus("R8 : la réservation n° $id n'existe pas.");
        }

        if ($reservation['statut'] === 'annulee') {
            return self::refus("R8 : la réservation n° $id est déjà annulée.");
        }

        $jour = Validation::lireDate($dateJour);
        if ($jour === null) {
            return self::refus('R8 : la date du jour doit être au format AAAA-MM-JJ.');
        }

        $debut = Validation::lireDate($reservation['date_debut']);
        $ecart = (int) $jour->diff($debut)->format('%r%a');

        if ($ecart < 0) {
            return self::refus("R8 : la réservation n° $id a déjà commencé, elle ne peut plus être annulée.");
        }

        $pourcentage = self::pourcentage($ecart);
        $remboursement = intdiv((int) $reservation['montant'] * $pourcentage, 100);

        $stmt = $pdo->prepare(
            'UPDATE reservations
             SET statut = \'annulee\', date_annulation = :date_annulation, remboursement = :remboursement
             WHERE id = :id'
        );
        $stmt->execute([
            ':date_annulation' => $dateJour,
            ':remboursement' => $remboursement,
            ':id' => (int) $id,
        ]);

        return [
            'type' => 'succes',
            'message' => "Réservation n° $id annulée. Remboursement : "
                . number_format($remboursement, 0, '', ' ') . " Ar ($pourcentage %).",
        ];
    }

    public static function pourcentage(int $ecart): int
    {
        if ($ecart >= 7) {
            return 100;
        }

        if ($ecart >= 3) {
            return 50;
        }

        return 0;
    }

    private static function refus(string $message): array
    {
        return ['type' => 'erreur', 'message' => $message];
    }
}
