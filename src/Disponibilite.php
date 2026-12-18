<?php

function couvertsReserves($pdo, $jour) {
    $stmt = $pdo->prepare("SELECT SUM(couverts) FROM reservations WHERE statut = 'confirmee' AND date_debut <= ? AND date_fin >= ?");
    $stmt->execute([$jour, $jour]);
    $total = $stmt->fetchColumn();

    if ($total == null) {
        $total = 0;
    }
    return $total;
}

function verifierR3($debut, $dateJour) {
    $ecart = intdiv(strtotime($debut) - strtotime($dateJour), 86400);

    if ($ecart < 2) {
        return "R3 : la réservation doit commencer au moins 2 jours après la date du jour.";
    }
    return null;
}

function verifierR4($pdo, $debut, $fin, $couverts) {
    $nbJours = intdiv(strtotime($fin) - strtotime($debut), 86400);

    for ($i = 0; $i <= $nbJours; $i++) {
        $jour = date('Y-m-d', strtotime($debut . " +" . $i . " day"));
        $deja = couvertsReserves($pdo, $jour);

        if ($deja + $couverts > 120) {
            return "R4 : plus assez de places le " . $jour . ".";
        }
    }
    return null;
}

?>