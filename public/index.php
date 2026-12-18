<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Annulation;
use App\Database;
use App\Disponibilite;
use App\Prix;
use App\Validation;

Flight::set('flight.views.path', __DIR__ . '/../views');

/** Réaffiche la page unique avec un message (mêmes variables que GET /). */
function afficherPage(string $message, string $type, array $saisie, string $dateJour): void
{
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $saisie,
        'dateJour' => $dateJour,
    ]);
}

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,
        'type' => 'succes',
        'saisie' => [],
        'dateJour' => '2026-03-02',
    ]);
});

// T1 : réserver
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();

    // Lecture des champs en texte, sans rien contrôler
    $client = (string) ($donnees['client'] ?? '');
    $menu = (string) ($donnees['menu'] ?? '');
    $couverts = (string) ($donnees['couverts'] ?? '');
    $debut = (string) ($donnees['date_debut'] ?? '');
    $fin = (string) ($donnees['date_fin'] ?? '');
    $dateJour = (string) ($donnees['date_jour'] ?? '');

    $saisie = [
        'client' => $client,
        'menu' => $menu,
        'couverts' => $couverts,
        'date_debut' => $debut,
        'date_fin' => $fin,
    ];

    $pdo = Database::connexion();

    // Contrôles dans l'ordre : le premier refus s'affiche seul
    $erreur = Validation::verifierSaisies($pdo, $client, $menu, $couverts);
    if ($erreur === null) {
        $erreur = Validation::verifierDates($debut, $fin);
    }
    if ($erreur === null) {
        $erreur = Disponibilite::verifierDelai($dateJour, $debut);
    }
    if ($erreur === null) {
        $erreur = Disponibilite::verifierDisponibilite($pdo, $debut, $fin, (int) $couverts);
    }

    if ($erreur !== null) {
        afficherPage($erreur, 'erreur', $saisie, $dateJour);
        return;
    }

    // Calcul du montant (niveau 2)
    $stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
    $stmt->execute([':code' => $menu]);
    $prixCouvert = (int) $stmt->fetchColumn();

    $jours = Validation::ecartJours($debut, $fin) + 1;
    $ecart = Validation::ecartJours($dateJour, $debut);
    $montant = Prix::calculerMontant($prixCouvert, (int) $couverts, $jours, $ecart);

    // Enregistrement
    $stmt = $pdo->prepare(
        "INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
         VALUES (:client, :menu, :couverts, :debut, :fin, :montant, 'confirmee', :date_reservation)"
    );
    $stmt->execute([
        ':client' => trim($client),
        ':menu' => $menu,
        ':couverts' => (int) $couverts,
        ':debut' => $debut,
        ':fin' => $fin,
        ':montant' => $montant,
        ':date_reservation' => $dateJour,
    ]);

    $numero = $pdo->lastInsertId();
    $texteMontant = number_format($montant, 0, '', ' ');

    afficherPage('Réservation n° ' . $numero . ' enregistrée. Montant : ' . $texteMontant . ' Ar.', 'succes', [], $dateJour);
});

// T6 : annuler
Flight::route('POST /annuler/@id', function (string $id) {
    $donnees = Flight::request()->data->getData();
    $dateJour = (string) ($donnees['date_jour'] ?? '');

    $resultat = Annulation::annuler(Database::connexion(), (int) $id, $dateJour);
    $succes = $resultat[0];
    $message = $resultat[1];

    if ($succes) {
        afficherPage($message, 'succes', [], $dateJour);
        return;
    }
    afficherPage($message, 'erreur', [], $dateJour);
});

Flight::start();
