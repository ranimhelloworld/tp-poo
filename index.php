<?php
require_once "classes/Utilisateur.php";
require_once "classes/GestionnaireUtilisateurs.php";
require_once "classes/Produit.php";
require_once "functions.php";

$client1 = new Utilisateur("Ranim", "ranim@example.com");
$client2 = new Utilisateur("Omar", "omar@example.com");
$admin = new Utilisateur("Mohamed", "admin@example.com", "administrateur");

$gestionnaire = new GestionnaireUtilisateurs();
$gestionnaire->ajouter($client1);
$gestionnaire->ajouter($client2);
$gestionnaire->ajouter($admin);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title></title>
</head>

<body>
    <h1>Utilisateurs</h1>
    <p>Nombre d'utilisateurs : <?= $gestionnaire->compter() ?></p>
    <ul>
        <?php foreach ($gestionnaire->lister() as $utilisateur): ?>
            <li><?= afficherUtilisateur($utilisateur) ?></li>
        <?php endforeach; ?>
    </ul>

    <h2>Recherche par e-mail</h2>
    <?php
    $trouve = $gestionnaire->rechercherParEmail("sarra@example.com");

    if ($trouve) {
        echo afficherUtilisateur($trouve);
    } else {
        echo "Utilisateur non trouvé";
    }
    ?>

    <h1>Produits</h1>
    <?php
    $cahier = Produit::creer($admin, "Cahier", 3.50, 20);
    ?>
    <p>Produit : <?= $cahier->getNom() ?></p>
    <p>Prix : <?= formaterPrix($cahier->getPrix()) ?></p>
    <p>Stock initial : <?= $cahier->getStock() ?></p>

    <h2>Vente de 3 cahiers</h2>
    <?php if ($cahier->vendre($admin, 3)): ?>
        <p>Montant de la vente : <?= formaterPrix($cahier->calculerMontant(3)) ?></p>
        <p>Stock restant : <?= $cahier->getStock() ?></p>
    <?php else: ?>
        <p>La vente a échoué.</p>
    <?php endif; ?>

    <h2>Vente d'une quantité supérieure au stock</h2>
    <?php if ($cahier->vendre($admin, 50)): ?>
        <p>Vente réussie.</p>
    <?php else: ?>
        <p>La vente a échoué : stock insuffisant.</p>
    <?php endif; ?>

    <h2>Tentative de vente par un client</h2>
    <?php if ($cahier->vendre($client1, 1)): ?>
        <p>Vente réussie.</p>
    <?php else: ?>
        <p>Refusé : seul l'administrateur peut réduire la quantité.</p>
    <?php endif; ?>
</body>

</html>