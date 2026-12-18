<?php

declare(strict_types=1);

namespace App;

/** T5 : règles R5, R6, R7. Que des entiers. */
final class Prix
{
    /**
     * Ordre : base, majoration, remise, arrondi.
     *
     * @param int $prixCouvert prix d'un couvert
     * @param int $couverts    couverts par jour
     * @param int $jours       nombre de jours de la période
     * @param int $ecart       jours entre la date du jour et le premier jour
     */
    public static function calculerMontant(int $prixCouvert, int $couverts, int $jours, int $ecart): int
    {
        $repas = $couverts * $jours;

        // R5 : prix de base
        $montant = $repas * $prixCouvert;

        // R5 : majoration express de 10 % si l'écart est de 2 à 4 jours
        if ($ecart >= 2 && $ecart <= 4) {
            $montant = $montant + intdiv($montant, 10);
        }

        // R6 : remise de 10 % à partir de 100 repas
        if ($repas >= 100) {
            $montant = $montant - intdiv($montant, 10);
        }

        // R7 : arrondi à la centaine supérieure
        $reste = $montant % 100;
        if ($reste > 0) {
            $montant = $montant + (100 - $reste);
        }

        return $montant;
    }
}
