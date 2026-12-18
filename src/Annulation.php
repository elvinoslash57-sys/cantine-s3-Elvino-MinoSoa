<?php

declare(strict_types=1);

namespace App;

use PDO;

/** T6 : règle R8 (annulation avec remboursement). */
final class Annulation
{
    /** Pourcentage remboursé selon l'écart, ou null si l'annulation est refusée. */
    public static function pourcentage(int $ecart): ?int
    {
        if ($ecart < 0) {
            return null;
        }
        if ($ecart >= 7) {
            return 100;
        }
        if ($ecart >= 3) {
            return 50;
        }

        return 0;
    }

    /**
     * Annule la réservation $id.
     *
     * @return array{0: bool, 1: string} [succès, message]
     */
    public static function annuler(PDO $pdo, int $id, string $dateJour): array
    {
        if (Validation::dateValide($dateJour) === null) {
            return [false, 'R8 : la date du jour est incorrecte (format AAAA-MM-JJ).'];
        }

        $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $reservation = $stmt->fetch();

        if ($reservation === false) {
            return [false, 'R8 : la réservation n° ' . $id . ' n\'existe pas.'];
        }
        if ($reservation['statut'] === 'annulee') {
            return [false, 'R8 : la réservation n° ' . $id . ' est déjà annulée.'];
        }

        $ecart = Validation::ecartJours($dateJour, $reservation['date_debut']);
        $pourcentage = self::pourcentage($ecart);
        if ($pourcentage === null) {
            return [false, 'R8 : la réservation n° ' . $id . ' a déjà commencé, elle ne peut plus être annulée.'];
        }

        $remboursement = intdiv($reservation['montant'] * $pourcentage, 100);

        $stmt = $pdo->prepare(
            "UPDATE reservations
             SET statut = 'annulee', date_annulation = :date, remboursement = :remboursement
             WHERE id = :id"
        );
        $stmt->execute([
            ':date' => $dateJour,
            ':remboursement' => $remboursement,
            ':id' => $id,
        ]);

        $texte = number_format($remboursement, 0, '', ' ');

        return [true, 'Réservation n° ' . $id . ' annulée. Remboursement : ' . $texte . ' Ar (' . $pourcentage . ' %).'];
    }
}
