<?php

class Utilisateur
{
    private string $nom;
    private string $email;
    private string $role;

    public function __construct(string $nom, string $email, string $role = "client")
    {
        $this->nom = $nom;
        $this->email = $email;
        $this->role = $role;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function estAdmin(): bool
    {
        return $this->role === "administrateur";
    }
}
