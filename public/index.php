<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/Disponibilite.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil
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

// T1 : Réservation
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

    // T2 - R1 : Vérification du client
    if (mb_strlen($client) < 1 || mb_strlen($client) > 40) {
        $erreur = 'R1 : Le nom doit contenir entre 1 et 40 caractères.';
    }

    // R1 : Vérification des couverts
    if ($erreur === null) {

        if (!ctype_digit($couverts) || (int) $couverts < 1 || (int) $couverts > 50) {
            $erreur = 'R1 : Le nombre de couverts doit être un entier entre 1 et 50.';
        }
    }

    // R1 : Vérification du menu
    if ($erreur === null) {

        $stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');

        $stmt->execute([
            ':code' => $menu
        ]);

        $prix = $stmt->fetchColumn();

        if ($prix === false) {
            $erreur = "R1 : Le menu sélectionné n'existe pas.";
        }
    }

    // T2 - R2 : Vérification des dates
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

    // T3 - R3 : Vérification du délai de préparation
    if ($erreur === null) {
        $erreur = verifierR3($dateDebut, $dateJour);
    }

    // T3 - R4 : Vérification de la disponibilité
    if ($erreur === null) {
        $erreur = verifierR4($pdo, $dateDebut, $dateFin, (int) $couverts);
    }

    // T1 : Enregistrement de la réservation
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
            ':couverts' => (int) $couverts,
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

    // Réaffichage de la page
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
