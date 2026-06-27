<?php




// Les deux tableaux globaux
$wallets = [];
$transactions = [];

// Fonction 1 : Trouver un wallet par téléphone
function trouverWalletParTelephone($telephone) {
    global $wallets;
    for ($i = 0; $i < count($wallets); $i++) {
        if ($wallets[$i]["telephone"] === $telephone) {
            return $i;
        }
    }
    return -1;
}

// Fonction 2 : Ajouter un wallet
function ajouterWallet($telephone, $nom, $solde, $code) {
    global $wallets;
    $wallets[] = [
        "telephone" => $telephone,
        "nom"       => $nom,
        "solde"     => $solde,
        "code"      => $code
    ];
}

// Fonction 3 : Mettre à jour le solde
function mettreAJourSolde($index, $nouveauSolde) {
    global $wallets;
    $wallets[$index]["solde"] = $nouveauSolde;
}

// Fonction 4 : Ajouter une transaction
function ajouterTransaction($telephone, $type, $montant, $frais) {
    global $transactions;
    $transactions[] = [
        "telephone" => $telephone,
        "type"      => $type,
        "montant"   => $montant,
        "frais"     => $frais,
        "date"      => date("d/m/Y H:i")
    ];
}
?>