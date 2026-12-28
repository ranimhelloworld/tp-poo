<?php

require_once "/Utilisateur.php";

class GestionnaireUtilisateurs
{
    private array $utilisateurs = [];

    public function ajouter(Utilisateur $utilisateur): void
    {
        $this->utilisateurs[] = $utilisateur;
    }

    public function compter(): int
    {
        return count($this->utilisateurs);
    }

    public function lister(): array
    {
        return $this->utilisateurs;
    }

    public function rechercherParEmail(string $email)
    {
        foreach ($this->utilisateurs as $utilisateur) {
            if ($utilisateur->getEmail() === $email) {
                return $utilisateur;
            }
        }
    }
}
