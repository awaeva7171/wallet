<?php

require_once 'controller.php';

// Tableaux globaux (style du prof)
$wallets = [];
$transactions = [];

// Boucle principale du menu (RG 0.1)
do {
   afficherMenu();
   
    $choix = readline("Votre choix : ");

    // RG 0.2 — choix invalide
    if ($choix !== '0' && $choix !== '1' && $choix !== '2' && $choix !== '3' && $choix !== '4') {
        echo "Choix invalide, veuillez réessayer\n";
    } else {
        routerChoix($choix);
    }

} while ($choix !== '0');

echo "Au revoir !\n";


function afficherMenu() {
    echo "\n";
    echo "═════════════════════════════════ \n";
    echo "       ** Menu Distributeur **    \n";
    echo "══════════════════════════════════\n";
    echo "  1 - Créer Wallet                \n";
    echo "  2 - Faire Dépôt                 \n";
    echo "  3 - Faire Retrait               \n";
    echo "  4 - Lister les Transactions     \n";
    echo "  0 - Quitter                     \n";
    echo "══════════════════════════════════\n";
}