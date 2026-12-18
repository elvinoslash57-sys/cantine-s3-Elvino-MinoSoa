<?php

declare(strict_types=1);

namespace App;

use PDO;

/**
 * T2 : règles R1 (saisies) et R2 (dates).
 * Chaque fonction retourne un message d'erreur ("R1 : ...") ou null si tout est correct.
 */
final class Validation
{
    /** R1 : nom, couverts, menu. */
    public static function verifierSaisies(PDO $pdo, string $client, string $menu, string $couverts): ?string
    {
        // Nom : de 1 à 40 caractères, sans les espaces autour
        $client = trim($client);
        $longueur = mb_strlen($client);
        if ($longueur < 1 || $longueur > 40) {
            return 'R1 : le nom du client doit avoir de 1 à 40 caractères.';
        }

        // Couverts : que des chiffres, puis entre 1 et 50
        if (!ctype_digit($couverts)) {
            return 'R1 : le nombre de couverts doit être un entier.';
        }
        $nombre = (int) $couverts;
        if ($nombre < 1 || $nombre > 50) {
            return 'R1 : le nombre de couverts doit être compris entre 1 et 50.';
        }

        // Menu : il doit exister dans la table menus
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);
        if ((int) $stmt->fetchColumn() === 0) {
            return 'R1 : ce menu n\'existe pas.';
        }

        return null;
    }

    /** R2 : format, existence, ordre et durée (5 jours maximum). */
    public static function verifierDates(string $debut, string $fin): ?string
    {
        if (self::dateValide($debut) === null) {
            return 'R2 : la date de début est incorrecte (format AAAA-MM-JJ).';
        }
        if (self::dateValide($fin) === null) {
            return 'R2 : la date de fin est incorrecte (format AAAA-MM-JJ).';
        }

        $ecart = self::ecartJours($debut, $fin);
        if ($ecart < 0) {
            return 'R2 : la date de fin est avant la date de début.';
        }

        // Écart 0 = 1 jour, donc nombre de jours = écart + 1
        $nombreJours = $ecart + 1;
        if ($nombreJours > 5) {
            return 'R2 : la durée ne peut pas dépasser 5 jours.';
        }

        return null;
    }

    /** Retourne la date si $texte est une vraie date AAAA-MM-JJ, sinon null. */
    public static function dateValide(string $texte): ?\DateTimeImmutable
    {
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $texte);
        if ($date === false) {
            return null;
        }
        // Le 2026-02-30 devient le 2026-03-02 : on compare avec le texte d'origine
        if ($date->format('Y-m-d') !== $texte) {
            return null;
        }

        return $date;
    }

    /** Nombre de jours entre deux dates (négatif si $jusqua est avant $depuis). */
    public static function ecartJours(string $depuis, string $jusqua): int
    {
        $a = new \DateTimeImmutable($depuis);
        $b = new \DateTimeImmutable($jusqua);

        return (int) $a->diff($b)->format('%r%a');
    }
}
