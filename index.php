<?php

do {
 echo"Menu\n";
echo"1.Créer Wallet \n";
echo"2.Faire Dépôt \n";
echo"3.Faire Retrait \n";
echo"4.Lister les Transactions \n";
echo"0.Quitter\n";

    $choix = (int) trim(fgets(STDIN));

    if ($choix <0 || $choix > 4 ) {
        echo "Choix invalide, veuillez réessayer\n";
    } elseif ($choix !== 0) {
        traiterChoix($choix);
    }

} while ($choix !== 0);

echo "Au revoir !\n";

function traiterChoix($choix) {
    echo "Option $choix sélectionnée\n";
}




trouverWalletParTelephone($telephone);
ajouterWallet($telephone, $nom, $solde, $code);
creerWallet($telephone, $nom, $solde, $code);
?>