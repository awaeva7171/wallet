<?php

require_once 'validation.php';
require_once 'repository.php';

// ── Créer un wallet ──────────────────────────────────────
function serviceCreerWallet(array $wallet) {
    global $wallets, $transactions;

    // RG 1.2 — Unicité téléphone
    if (!validateTelephoneUnique($wallet['telephone'], $wallets)) {
        return "Erreur : ce numéro de téléphone est déjà utilisé.";
    }

    // RG 1.2 — Unicité code
    if (!validateCodeUnique($wallet['code'], $wallets)) {
        return "Erreur : ce code secret est déjà utilisé.";
    }

    // Enregistrement
    ajouterWallet($wallet);

    return "Wallet créé avec succès pour {$wallet['client']} !";
}

// ── Faire un dépôt ───────────────────────────────────────
function serviceDeposer($telephone, $montant) {
    global $wallets, $transactions;

    // RG 2.1 — téléphone existe
    $index = findWalletByTelephone($telephone, $wallets);
    if ($index === -1) {
        return "Erreur : aucun wallet trouvé pour ce numéro.";
    }

    // RG 2.1 — montant strictement positif
    if (!validateMontantPositif($montant)) {
        return "Erreur : le montant doit être strictement positif.";
    }

    // Mise à jour solde
    $wallets[$index]['solde'] += (float)$montant;

    // Enregistrement transaction
    $transaction = [
        'type'        => 'DEPOT',
        'montant'     => (float)$montant,
        'frais'       => 0,
        'indexClient' => $index
    ];
    ajouterTransaction($transaction);

    return "Dépôt de {$montant} CFA effectué. Nouveau solde : {$wallets[$index]['solde']} CFA.";
}

// ── Faire un retrait ─────────────────────────────────────
function serviceRetirer($telephone, $montant) {
    global $wallets, $transactions;

    // RG 3.1 — téléphone existe
    $index = findWalletByTelephone($telephone, $wallets);
    if ($index === -1) {
        return "Erreur : aucun wallet trouvé pour ce numéro.";
    }

    // RG 3.1 — montant strictement positif
    if (!validateMontantPositif($montant)) {
        return "Erreur : le montant doit être strictement positif.";
    }

    // RG 3.2 — calcul des frais
    $frais = calculerFrais((float)$montant);

    // RG 3.1 — solde suffisant
    if (!validateSoldeSuffisant($wallets[$index]['solde'], (float)$montant, $frais)) {
        return "Erreur : solde insuffisant. Solde actuel : {$wallets[$index]['solde']} CFA. Montant + frais : " . ((float)$montant + $frais) . " CFA.";
    }

    // Mise à jour solde
    $wallets[$index]['solde'] -= ((float)$montant + $frais);

    // Enregistrement transaction
    $transaction = [
        'type'        => 'RETRAIT',
        'montant'     => (float)$montant,
        'frais'       => $frais,
        'indexClient' => $index
    ];
    ajouterTransaction($transaction);

    return "Retrait de {$montant} CFA effectué. Frais : {$frais} CFA. Nouveau solde : {$wallets[$index]['solde']} CFA.";
}

// ── Calcul des frais (RG 3.2) ────────────────────────────
function calculerFrais($montant) {
    if ($montant <= 10000) {
        return 200;
    } elseif ($montant <= 100000) {
        return 500;
    } else {
        $frais = $montant * 0.01;
        return $frais > 5000 ? 5000 : $frais;
    }
}

// ── Lister les transactions ──────────────────────────────
function serviceListerTransactions($telephone) {
    global $wallets, $transactions;

    if (trim($telephone) === '') {
        // Toutes les transactions
        afficherTransactions($transactions, $wallets);
        return '';
    }

    // Transactions d'un wallet spécifique
    $index = findWalletByTelephone($telephone, $wallets);
    if ($index === -1) {
        return "Erreur : aucun wallet trouvé pour ce numéro.";
    }

    $result = [];
    foreach ($transactions as $t) {
        if ($t['indexClient'] === $index) {
            $result[] = $t;
        }
    }
    afficherTransactions($result, $wallets);
    return '';
}