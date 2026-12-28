<?php

require_once "/Utilisateur.php";

class Produit
{
    private string $nom;
    private float $prix;
    private int $stock;
    private function __construct(string $nom, float $prix, int $stock)
    {
        $this->nom = $nom;
        $this->prix = $prix;
        $this->stock = $stock;
    }

    public static function creer(Utilisateur $utilisateur, string $nom, float $prix, int $stock): ?Produit
    {
        if (!$utilisateur->estAdmin()) {
            return null;
        }
        return new Produit($nom, $prix, $stock);
    }
    public function vendre(Utilisateur $utilisateur, int $quantite): bool
    {
        if (!$utilisateur->estAdmin() || $quantite <= 0 || $quantite > $this->stock) {
            return false;
        }
        $this->stock -= $quantite;
        return true;
    }

    public function calculerMontant(int $quantite): float
    {
        return $this->prix * $quantite;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getPrix(): float
    {
        return $this->prix;
    }

    public function getStock(): int
    {
        return $this->stock;
    }
}
