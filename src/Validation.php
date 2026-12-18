<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

/**
 * Contrôle des saisies (R1) et des dates (R2).
 * Chaque méthode renvoie le message de refus, ou null si tout est correct.
 */
final class Validation
{
    public static function dateValide(string $texte): bool
    {
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/D', $texte) !== 1) {
            return false;
        }
        // createFromFormat accepte 2026-02-30 et le change en 2 mars : on compare avec le texte.
        $date = DateTime::createFromFormat('!Y-m-d', $texte);

        return $date !== false && $date->format('Y-m-d') === $texte;
    }

    // Nombre de jours de $a à $b, négatif si $b est avant $a.
    public static function ecart(string $a, string $b): int
    {
        return (int) (new DateTime($a))->diff(new DateTime($b))->format('%r%a');
    }

    public static function saisies(PDO $pdo, array $saisie): ?string
    {
        $longueur = mb_strlen($saisie['client'], 'UTF-8');
        if ($longueur < 1 || $longueur > 40) {
            return 'R1 : le nom du client doit compter de 1 à 40 caractères.';
        }

        $couverts = $saisie['couverts'];
        if (!ctype_digit($couverts) || (int) $couverts < 1 || (int) $couverts > 50) {
            return 'R1 : le nombre de couverts doit être un entier de 1 à 50.';
        }

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = :code');
        $stmt->execute([':code' => $saisie['menu']]);
        if ((int) $stmt->fetchColumn() === 0) {
            return "R1 : ce menu n'existe pas.";
        }

        return null;
    }

    public static function dates(string $debut, string $fin): ?string
    {
        if (!self::dateValide($debut) || !self::dateValide($fin)) {
            return 'R2 : les dates doivent exister et être au format AAAA-MM-JJ.';
        }
        if ($fin < $debut) {
            return 'R2 : la date de fin est avant la date de début.';
        }
        if (self::ecart($debut, $fin) + 1 > 5) {
            return 'R2 : la durée est de 5 jours au plus.';
        }

        return null;
    }

    public static function delai(string $dateJour, string $debut): ?string
    {
        if (self::ecart($dateJour, $debut) < 2) {
            return 'R3 : la reservation doit commencer au moins 2 jours apres la date du jour.';
        }

        return null;
    }

    public static function disponibilite(PDO $pdo, string $debut, string $fin, int $couverts): ?string
    {
        $jour = new DateTime($debut);
        $finDate = new DateTime($fin);

        while ($jour <= $finDate) {
            $jourTexte = $jour->format('Y-m-d');
            $stmt = $pdo->prepare(
                "SELECT COALESCE(SUM(couverts), 0)
                 FROM reservations
                 WHERE statut = 'confirmee'
                   AND date_debut <= :jour
                   AND date_fin >= :jour"
            );
            $stmt->execute([':jour' => $jourTexte]);
            $dejaReserves = (int) $stmt->fetchColumn();

            if ($dejaReserves + $couverts > 120) {
                return 'R4 : la cuisine ne peut pas servir plus de 120 couverts par jour.';
            }

            $jour->modify('+1 day');
        }

        return null;
    }

    public static function montant(PDO $pdo, string $menu, int $couverts, string $dateJour, string $debut, string $fin): int
    {
        $stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);
        $prixCouvert = (int) $stmt->fetchColumn();

        $jours = self::ecart($debut, $fin) + 1;
        $repas = $couverts * $jours;
        $montant = $repas * $prixCouvert;

        $ecart = self::ecart($dateJour, $debut);
        if ($ecart >= 2 && $ecart <= 4) {
            $montant += intdiv($montant * 10, 100);
        }

        if ($repas >= 100) {
            $montant -= intdiv($montant * 10, 100);
        }

        $reste = $montant % 100;
        if ($reste !== 0) {
            $montant += 100 - $reste;
        }

        return $montant;
    }
}
