<?php
// repository.php — Accès et persistance des données (tableaux en mémoire)
// Partie A : sans fonctions natives de tableau

/**
 * Cherche un wallet par son numéro de téléphone.
 * Retourne l'index dans le tableau ou -1 si introuvable.
 */
function findWalletIndexByTelephone($telephone, $wallets) {
    for ($i = 0; $i < count($wallets); $i++) {
        if ($wallets[$i]['telephone'] === trim($telephone)) {
            return $i;
        }
    }
    return -1;
}

/**
 * Ajoute un nouveau wallet dans le tableau $wallets (passé par référence).
 */
function addWallet(&$wallets, $wallet) {
    $wallets[] = $wallet;
}

/**
 * Met à jour le solde d'un wallet identifié par son index.
 */
function updateSolde(&$wallets, $index, $nouveauSolde) {
    $wallets[$index]['solde'] = $nouveauSolde;
}

/**
 * Ajoute une transaction dans le tableau $transactions (passé par référence).
 */
function addTransaction(&$transactions, $transaction) {
    $transactions[] = $transaction;
}

/**
 * Retourne toutes les transactions d'un wallet donné (par téléphone).
 * Sans array_filter : boucle manuelle.
 */
function getTransactionsByTelephone($telephone, $transactions) {
    $result = [];
    foreach ($transactions as $t) {
        if ($t['telephone'] === trim($telephone)) {
            $result[] = $t;
        }
    }
    return $result;
}

/**
 * Retourne toutes les transactions (toutes wallets confondus).
 */
function getAllTransactions($transactions) {
    return $transactions;
}