<?php

// ── Trouver un wallet par téléphone ─────────────────────
// Retourne l'index du wallet ou -1 si introuvable
function findWalletByTelephone($telephone, $wallets) {
    for ($i = 0; $i < count($wallets); $i++) {
        if ($wallets[$i]['telephone'] === trim($telephone)) {
            return $i;
        }
    }
    return -1;
}

// ── Ajouter un wallet ────────────────────────────────────
function ajouterWallet($wallet) {
    global $wallets;
    $wallets[] = $wallet;
}

// ── Ajouter une transaction ──────────────────────────────
function ajouterTransaction($transaction) {
    global $transactions;
    $transactions[] = $transaction;
}

// ── Afficher les transactions ────────────────────────────
function afficherTransactions($transactions, $wallets) {
    if (count($transactions) === 0) {
        echo "Aucune transaction enregistrée.\n";
        return;
    }

    echo "\n─────────────────────────────────────────\n";
    foreach ($transactions as $t) {
        $client = $wallets[$t['indexClient']]['client'];
        echo "Titulaire : {$client}\n";
        echo "Type      : {$t['type']}\n";
        echo "Montant   : {$t['montant']} CFA\n";
        echo "Frais     : {$t['frais']} CFA\n";
        echo "─────────────────────────────────────────\n";
    }
}