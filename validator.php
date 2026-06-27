<?php

// Fonction 1
function telephoneExiste($telephone) {
    $index = trouverWalletParTelephone($telephone);
    return $index !== -1;
}

// Fonction 2
function telephoneUnique($telephone) {
    return !telephoneExiste($telephone);
}

// Fonction 3
function codeUnique($code) {
    global $wallets;
    for ($i = 0; $i < count($wallets); $i++) {
        if ($wallets[$i]["code"] === $code) {
            return false;
        }
    }
    return true;
}

// Fonction 4
function soldeInitialValide($solde) {
    return is_numeric($solde) && $solde >= 0;
}

// Fonction 5
function montantPositif($montant) {
    return is_numeric($montant) && $montant > 0;
}


?>