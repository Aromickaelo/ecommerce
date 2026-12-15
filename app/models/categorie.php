<?php

function liste_categories()
{
    $requete = Flight::db()->query('SELECT id, nom FROM categorie ORDER BY id');
    return $requete->fetchAll();
}