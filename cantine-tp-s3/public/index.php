<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Annulation;
use App\Database;
use App\Disponibilite;
use App\Tarification;
use App\Validation;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();

    $saisie = [
        'client' => (string) ($donnees['client'] ?? ''),
        'menu' => (string) ($donnees['menu'] ?? ''),
        'couverts' => (string) ($donnees['couverts'] ?? ''),
        'date_debut' => (string) ($donnees['date_debut'] ?? ''),
        'date_fin' => (string) ($donnees['date_fin'] ?? ''),
    ];
    $dateJour = (string) ($donnees['date_jour'] ?? '2026-03-02');

    $pdo = Database::connexion();

    $erreur = Validation::controlerR1($pdo, $saisie['client'], $saisie['menu'], $saisie['couverts'])
        ?? Validation::controlerR2($saisie['date_debut'], $saisie['date_fin'])
        ?? Disponibilite::controlerR3($dateJour, $saisie['date_debut'])
        ?? Disponibilite::controlerR4($pdo, $saisie['date_debut'], $saisie['date_fin'], (int) $saisie['couverts']);

    if ($erreur === null) {
        $stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
        $stmt->execute([':code' => $saisie['menu']]);
        $prixCouvert = (int) $stmt->fetchColumn();

        $debut = Validation::lireDate($saisie['date_debut']);
        $fin = Validation::lireDate($saisie['date_fin']);
        $jours = (int) $debut->diff($fin)->days + 1;
        $ecart = (int) Validation::lireDate($dateJour)->diff($debut)->format('%r%a');

        $montant = Tarification::calculerMontant($prixCouvert, (int) $saisie['couverts'], $jours, $ecart);

        $stmt = $pdo->prepare(
            'INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
             VALUES (:client, :menu, :couverts, :date_debut, :date_fin, :montant, \'confirmee\', :date_reservation)'
        );
        $stmt->execute([
            ':client' => trim($saisie['client']),
            ':menu' => $saisie['menu'],
            ':couverts' => (int) $saisie['couverts'],
            ':date_debut' => $saisie['date_debut'],
            ':date_fin' => $saisie['date_fin'],
            ':montant' => $montant,
            ':date_reservation' => $dateJour,
        ]);
        $message = 'Réservation n° ' . $pdo->lastInsertId() . ' enregistrée pour ' . trim($saisie['client']) . ' : montant ' . number_format($montant, 0, '', ' ') . ' Ar.';
        $type = 'succes';
        $saisieAffichee = [];
    } else {
        $message = $erreur;
        $type = 'erreur';
        $saisieAffichee = $saisie;
    }

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $saisieAffichee,
        'dateJour' => $dateJour,
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    $donnees = Flight::request()->data->getData();
    $dateJour = (string) ($donnees['date_jour'] ?? '2026-03-02');

    $pdo = Database::connexion();

    $resultat = Annulation::annuler($pdo, $id, $dateJour);

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $resultat['message'],
        'type' => $resultat['type'],
        'saisie' => [],
        'dateJour' => $dateJour,
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).

Flight::start();
