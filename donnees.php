<?php

function chargerProjets() {
    $donnees = file_get_contents("projets.json");

    if ($donnees == false) {
        return [];
    }

    $projets = json_decode($donnees, true);

    return $projets;
}

function classeStatut($statut) {
    if ($statut == "Terminé") {
        return "termine";
    } else {
        return "en-cours";
    }
}

?>