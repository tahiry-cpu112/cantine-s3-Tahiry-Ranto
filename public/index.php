<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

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

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).
// T1 : Enregistrement d'une réservation
Flight::route('POST /reserver', function () {

    // Récupération des données du formulaire
    $donnees = Flight::request()->data->getData();

    $client = trim($donnees['client'] ?? '');
    $menu = $donnees['menu'] ?? '';
    $couverts = $donnees['couverts'] ?? '';
    $dateDebut = $donnees['date_debut'] ?? '';
    $dateFin = $donnees['date_fin'] ?? '';
    $dateJour = $donnees['date_jour'] ?? '';

    // Connexion à la base de données
    $pdo = Database::connexion();

    // Initialisation
    $erreur = null;
    $montant = 0;
    $statut = 'confirmee';

    // T2 : Contrôles R1 et R2

    // T3 : Contrôles R3 et R4

    // Enregistrement de la réservation
    if ($erreur === null) {

        $stmt = $pdo->prepare('
            INSERT INTO reservations (
                client,
                menu,
                couverts,
                date_debut,
                date_fin,
                montant,
                statut,
                date_reservation
            )
            VALUES (
                :client,
                :menu,
                :couverts,
                :date_debut,
                :date_fin,
                :montant,
                :statut,
                :date_reservation
            )
        ');

        $stmt->execute([
            ':client' => $client,
            ':menu' => $menu,
            ':couverts' => $couverts,
            ':date_debut' => $dateDebut,
            ':date_fin' => $dateFin,
            ':montant' => $montant,
            ':statut' => $statut,
            ':date_reservation' => $dateJour,
        ]);

        $message = 'Réservation enregistrée avec succès.';
        $type = 'succes';
        $saisie = [];

    } else {

        $message = $erreur;
        $type = 'erreur';
        $saisie = $donnees;
    }

    // Réaffichage de la page d'accueil
    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $saisie,
        'dateJour' => $dateJour,
    ]);
});

Flight::start();
