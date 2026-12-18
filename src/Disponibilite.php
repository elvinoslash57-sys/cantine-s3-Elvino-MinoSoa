<?php

declare(strict_types=1);

namespace App;

use PDO;

/** T3 : règles R3 (délai de préparation) et R4 (disponibilité). */
final class Disponibilite
{
    public const CAPACITE = 120;

    /** R3 : le premier jour doit être au moins 2 jours après la date du jour. */
    public static function verifierDelai(string $dateJour, string $debut): ?string
    {
        if (Validation::dateValide($dateJour) === null) {
            return 'R3 : la date du jour est incorrecte (format AAAA-MM-JJ).';
        }

        $ecart = Validation::ecartJours($dateJour, $debut);
        if ($ecart < 2) {
            return 'R3 : la réservation doit commencer au moins 2 jours après la date du jour.';
        }

        return null;
    }

    /** Couverts déjà réservés un jour donné (réservations confirmées seulement). */
    public static function couvertsReserves(PDO $pdo, string $jour): int
    {
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0) FROM reservations
             WHERE statut = 'confirmee' AND date_debut <= :jour AND date_fin >= :jour"
        );
        $stmt->execute([':jour' => $jour]);

        return (int) $stmt->fetchColumn();
    }

    /** R4 : pour chaque jour de la période, déjà réservés + demandés <= 120. */
    public static function verifierDisponibilite(PDO $pdo, string $debut, string $fin, int $couverts): ?string
    {
        $jour = new \DateTime($debut);
        $dernier = new \DateTime($fin);

        while ($jour <= $dernier) {
            $texte = $jour->format('Y-m-d');
            $dejaReserves = self::couvertsReserves($pdo, $texte);

            if ($dejaReserves + $couverts > self::CAPACITE) {
                return 'R4 : plus assez de places le ' . $texte . ' (' . $dejaReserves . ' couverts déjà réservés, maximum ' . self::CAPACITE . ').';
            }

            $jour->modify('+1 day');
        }

        return null;
    }
}
