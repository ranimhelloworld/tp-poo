<?php

function formaterPrix($prix)
{
    return $prix . " DT";
}

function afficherUtilisateur(Utilisateur $utilisateur): string
{
    return $utilisateur->getNom() . " - " . $utilisateur->getEmail() . " - " . $utilisateur->getRole();
}
