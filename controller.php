<?php
// controller.php — Routeur de logique / Contrôleur
// Reçoit le choix, demande les saisies, appelle les services, affiche les résultats

require_once 'services.php';

/**
 * Traite le choix de l'utilisateur.
 * $wallets et $transactions passés par référence pour être modifiés.
 */
function handleChoix($choix, &$wallets, &$transactions) {
    switch ($choix) {

        // ─── Option 1 : Créer un Wallet ───────────────────────────────────
        case 1:
            echo "\n=== Création d'un Wallet ===\n";

            echo "Numéro de téléphone : ";
            $telephone = trim(fgets(STDIN));

            echo "Nom du client : ";
            $nom = trim(fgets(STDIN));

            echo "Solde initial (CFA) : ";
            $solde = trim(fgets(STDIN));

            echo "Code secret : ";
            $code = trim(fgets(STDIN));

            $resultat = serviceCreerWallet($wallets, $transactions, $telephone, $nom, $solde, $code);
            afficherResultat($resultat);
            break;

        // ─── Option 2 : Faire un Dépôt ────────────────────────────────────
        case 2:
            echo "\n=== Dépôt sur un Wallet ===\n";

            echo "Numéro de téléphone du wallet : ";
            $telephone = trim(fgets(STDIN));

            echo "Montant à déposer (CFA) : ";
            $montant = trim(fgets(STDIN));

            $resultat = serviceDeposer($wallets, $transactions, $telephone, $montant);
            afficherResultat($resultat);
            break;

        // ─── Option 3 : Faire un Retrait ──────────────────────────────────
        case 3:
            echo "\n=== Retrait sur un Wallet ===\n";

            echo "Numéro de téléphone du wallet : ";
            $telephone = trim(fgets(STDIN));

            echo "Montant à retirer (CFA) : ";
            $montant = trim(fgets(STDIN));

            $resultat = serviceRetirer($wallets, $transactions, $telephone, $montant);
            afficherResultat($resultat);
            break;

        // ─── Option 4 : Lister les Transactions ───────────────────────────
        case 4:
            echo "\n=== Historique des Transactions ===\n";
            echo "Entrez un numéro de téléphone pour filtrer (ou appuyez sur Entrée pour tout afficher) : ";
            $telephone = trim(fgets(STDIN));

            $resultat = serviceListerTransactions($wallets, $transactions, $telephone);
            afficherResultat($resultat);

            if ($resultat['success'] && count($resultat['data']) > 0) {
                afficherTransactions($resultat['data']);
            } elseif ($resultat['success']) {
                echo "Aucune transaction enregistrée.\n";
            }
            break;

        default:
            echo "\n[ERREUR] Choix invalide, veuillez réessayer.\n";
            break;
    }
}

/**
 * Affiche le message de résultat d'une opération (succès ou erreur).
 */
function afficherResultat($resultat) {
    if ($resultat['success']) {
        echo "\n[OK] " . $resultat['message'] . "\n";
    } else {
        echo "\n[ERREUR] " . $resultat['message'] . "\n";
    }
}

/**
 * Affiche le tableau des transactions de manière formatée.
 */
function afficherTransactions($transactions) {
    echo "\n";
    echo str_repeat("-", 75) . "\n";
    printf("| %-15s | %-15s | %-12s | %-8s | %-13s |\n", "Téléphone", "Type", "Montant (CFA)", "Frais", "Description");
    echo str_repeat("-", 75) . "\n";

    foreach ($transactions as $t) {
        printf(
            "| %-15s | %-15s | %-13s | %-8s | %-13s |\n",
            $t['telephone'],
            $t['type'],
            number_format($t['montant'], 0, ',', ' '),
            number_format($t['frais'], 0, ',', ' '),
            substr($t['description'], 0, 13)
        );
    }

    echo str_repeat("-", 75) . "\n";
    echo "Total : " . count($transactions) . " transaction(s).\n";
}