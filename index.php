<?php
// index.php — Point d'entrée de l'application E-Wallet
// Contient la boucle principale et l'affichage du menu

require_once 'controller.php';

// ─── Stockage en mémoire (tableaux partagés) ───────────────────────────────
$wallets      = [];   // Tableau de tous les wallets
$transactions = [];   // Tableau de toutes les transactions

// ─── Boucle principale (RG 0.1) ───────────────────────────────────────────
do {
    afficherMenu();

    echo "Votre choix : ";
    $input = trim(fgets(STDIN));

    // RG 0.2 : valider que le choix est un entier entre 0 et 4
    if (!ctype_digit($input) || (int)$input < 0 || (int)$input > 4) {
        echo "\n[ERREUR] Choix invalide, veuillez réessayer.\n";
        $choix = -1; // forcer la continuation
    } else {
        $choix = (int)$input;
        if ($choix !== 0) {
            handleChoix($choix, $wallets, $transactions);
        }
    }

    echo "\n";

} while ($choix !== 0);

echo "=== Au revoir ! ===\n";

// ─── Fonctions d'affichage du menu ────────────────────────────────────────

/**
 * Affiche le menu principal du distributeur.
 */
function afficherMenu() {
    echo "\n";
    echo "╔══════════════════════════════════╗\n";
    echo "║       ** Menu Distributeur **    ║\n";
    echo "╠══════════════════════════════════╣\n";
    echo "║  1 - Créer Wallet                ║\n";
    echo "║  2 - Faire Dépôt                 ║\n";
    echo "║  3 - Faire Retrait               ║\n";
    echo "║  4 - Lister les Transactions     ║\n";
    echo "║  0 - Quitter                     ║\n";
    echo "╚══════════════════════════════════╝\n";
}