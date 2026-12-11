<?php

// Calcule le nombre de places qui ne sont pas encore prises.
function placesRestantes($capacite, $inscrits)
{
    return $capacite - $inscrits;
}

// Choisit le texte à afficher selon le nombre de places disponibles.
function statutAtelier($places)
{
    if ($places === 0) {
        return 'Complet';
    } elseif ($places <= 2) {
        return 'Dernières places';
    } else {
        return 'Disponible';
    }
}

// Cherche l'atelier par son identifiant ; renvoie null si aucun ne correspond.
function trouverAtelier($identifiant, $ateliers)
{
    foreach ($ateliers as $atelier) {
        if ($atelier['id'] === $identifiant) {
            return $atelier;
        }
    }

    return null;
}
