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

Flight::route('POST /reserver', function () {


    $donnees = Flight::request()->data->getData();

    $client = trim($donnees['client'] ?? '');
    $menu = $donnees['menu'] ?? '';
    $couverts = $donnees['couverts'] ?? '';
    $dateDebut = $donnees['date_debut'] ?? '';
    $dateFin = $donnees['date_fin'] ?? '';
    $dateJour = $donnees['date_jour'] ?? '';


    $pdo = Database::connexion();

    $erreur = null;
    $montant = 0;
    $statut = 'confirmee';


if (mb_strlen($client) < 1 || mb_strlen($client) > 40) {
    $erreur = 'R1 : Le nom doit contenir entre 1 et 40 caractères.';
}


if ($erreur === null) {
    if (!ctype_digit($couverts) || (int) $couverts < 1 || (int) $couverts > 50) {
        $erreur = 'R1 : Le nombre de couverts doit être un entier entre 1 et 50.';
    }
}


if ($erreur === null) {
    $stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');

    $stmt->execute([
        ':code' => $menu
    ]);

    $prix = $stmt->fetchColumn();

    if ($prix === false) {
        $erreur = 'R1 : Le menu sélectionné existe pas.';
    }
}

if ($erreur === null) {

    $debut = DateTime::createFromFormat('!Y-m-d', $dateDebut);
    $fin = DateTime::createFromFormat('!Y-m-d', $dateFin);

    $debutValide = $debut !== false && $debut->format('Y-m-d') === $dateDebut;
    $finValide = $fin !== false && $fin->format('Y-m-d') === $dateFin;

    if (!$debutValide || !$finValide) {
        $erreur = 'R2 : Les dates sont invalides.';
    }

    elseif ($fin < $debut) {
        $erreur = 'R2 : La date de fin est avant la date de début.';
    }

    else {
        $duree = (int) $debut->diff($fin)->format('%a') + 1;

        if ($duree > 5) {
            $erreur = 'R2 : La durée maximale est de 5 jours.';
        }
    }
}




  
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
