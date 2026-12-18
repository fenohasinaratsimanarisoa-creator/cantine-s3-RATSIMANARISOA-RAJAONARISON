<?php

declare(strict_types=1);

namespace App;

use PDO;

final class Annulation
{
    public static function pourcentage(int $ecart): int
    {
        if ($ecart >= 7) {
            return 100;
        }

        return $ecart >= 3 ? 50 : 0;
    }

    public static function annuler(PDO $pdo, int $id, string $dateJour): array
    {
        if (!Validation::dateValide($dateJour)) {
            return ['R8 : date du jour invalide (format AAAA-MM-JJ).', 'erreur'];
        }

        $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $reservation = $stmt->fetch();

        if ($reservation === false) {
            return ["R8 : la réservation n° $id n'existe pas.", 'erreur'];
        }
        if ($reservation['statut'] === 'annulee') {
            return ["R8 : la réservation n° $id est déjà annulée.", 'erreur'];
        }

        $ecart = Validation::ecart($dateJour, $reservation['date_debut']);
        if ($ecart < 0) {
            return ["R8 : la réservation n° $id a déjà commencé.", 'erreur'];
        }

        $remboursement = intdiv((int) $reservation['montant'] * self::pourcentage($ecart), 100);

        $stmt = $pdo->prepare(
            "UPDATE reservations
             SET statut = 'annulee', date_annulation = :date_annulation, remboursement = :remboursement
             WHERE id = :id"
        );
        $stmt->execute([
            ':date_annulation' => $dateJour,
            ':remboursement' => $remboursement,
            ':id' => $id,
        ]);

        return ["Réservation n° $id annulée. Remboursement : $remboursement Ar.", 'succes'];
    }
}
