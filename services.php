<?php
// services.php — Logique métier (Business Logic)
// Partie A : sans fonctions natives de tableau

require_once 'validation.php';
require_once 'repository.php';

/**
 * Calcule les frais de retrait selon les paliers définis.
 * RG 3.2 :
 *   0 < montant <= 10 000       => frais fixes 200 CFA
 *   10 001 <= montant <= 100 000 => frais fixes 500 CFA
 *   montant > 100 000            => 1% du montant, plafonné à 5 000 CFA
 */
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

/**
 * Service : Créer un wallet
 * Retourne ['success' => bool, 'message' => string]
 */
function serviceCreerWallet(&$wallets, &$transactions, $telephone, $nom, $solde, $code) {
    // Validations RG 1.1
    if (!validateNotEmpty($telephone)) {
        return ['success' => false, 'message' => "Le numéro de téléphone est obligatoire."];
    }
    if (!validateFormatTelephone($telephone)) {
    return ['success' => false, 'message' => "Numéro invalide. Doit commencer par 77/78/75/70/76 et contenir 9 chiffres."];
}
    if (!validateNotEmpty($nom)) {
        return ['success' => false, 'message' => "Le nom du client est obligatoire."];
    }
    if (!validateSoldeInitial($solde)) {
        return ['success' => false, 'message' => "Le solde initial doit être positif ou nul (>= 0)."];
    }
    if (!validateNotEmpty($code)) {
        return ['success' => false, 'message' => "Le code secret est obligatoire."];
    }
    if (!validateFormatCode($code)) {
    return ['success' => false, 'message' => "Le code secret doit contenir exactement 4 chiffres."];
    }

    // Validations RG 1.2
    if (!validateTelephoneUnique($telephone, $wallets)) {
        return ['success' => false, 'message' => "Ce numéro de téléphone est déjà utilisé."];
    }
    if (!validateCodeUnique($code, $wallets)) {
        return ['success' => false, 'message' => "Ce code secret est déjà utilisé."];
    }

    // Création du wallet
    $wallet = [
        'telephone' => trim($telephone),
        'nom'       => trim($nom),
        'solde'     => (float)$solde,
        'code'      => trim($code),
    ];
    addWallet($wallets, $wallet);

    // Enregistrer transaction si solde initial > 0
    if ((float)$solde > 0) {
        $transaction = [
            'telephone'   => trim($telephone),
            'type'        => 'DEPOT_INITIAL',
            'montant'     => (float)$solde,
            'frais'       => 0,
            'description' => 'Dépôt initial à la création du wallet',
        ];
        addTransaction($transactions, $transaction);
    }

    return ['success' => true, 'message' => "Wallet créé avec succès pour {$nom} (Tél: {$telephone}). Solde : " . (float)$solde . " CFA."];
}

/**
 * Service : Faire un dépôt
 */
function serviceDeposer(&$wallets, &$transactions, $telephone, $montant) {
    // RG 2.1
    if (!validateNotEmpty($telephone)) {
        return ['success' => false, 'message' => "Le numéro de téléphone est obligatoire."];
    }
    if (!validateMontantPositif($montant)) {
        return ['success' => false, 'message' => "Le montant doit être strictement positif (> 0)."];
    }

    $wallet = validateTelephoneExiste($telephone, $wallets);
    if ($wallet === null) {
        return ['success' => false, 'message' => "Aucun wallet trouvé pour ce numéro de téléphone."];
    }

    $index = findWalletIndexByTelephone($telephone, $wallets);
    $nouveauSolde = $wallets[$index]['solde'] + (float)$montant;
    updateSolde($wallets, $index, $nouveauSolde);

    $transaction = [
        'telephone'   => trim($telephone),
        'type'        => 'DEPOT',
        'montant'     => (float)$montant,
        'frais'       => 0,
        'description' => 'Dépôt de fonds',
    ];
    addTransaction($transactions, $transaction);

    return ['success' => true, 'message' => "Dépôt de " . (float)$montant . " CFA effectué. Nouveau solde : {$nouveauSolde} CFA."];
}

/**
 * Service : Faire un retrait
 */
function serviceRetirer(&$wallets, &$transactions, $telephone, $montant) {
    // RG 3.1
    if (!validateNotEmpty($telephone)) {
        return ['success' => false, 'message' => "Le numéro de téléphone est obligatoire."];
    }
    if (!validateMontantPositif($montant)) {
        return ['success' => false, 'message' => "Le montant doit être strictement positif (> 0)."];
    }

    $wallet = validateTelephoneExiste($telephone, $wallets);
    if ($wallet === null) {
        return ['success' => false, 'message' => "Aucun wallet trouvé pour ce numéro de téléphone."];
    }

    $montantNum = (float)$montant;
    $frais = calculerFrais($montantNum);
    $index = findWalletIndexByTelephone($telephone, $wallets);
    $soldeActuel = $wallets[$index]['solde'];

    if (!validateSoldeSuffisant($soldeActuel, $montantNum, $frais)) {
        return ['success' => false, 'message' => "Solde insuffisant. Solde actuel : {$soldeActuel} CFA. Montant total nécessaire : " . ($montantNum + $frais) . " CFA (dont {$frais} CFA de frais)."];
    }

    $nouveauSolde = $soldeActuel - $montantNum - $frais;
    updateSolde($wallets, $index, $nouveauSolde);

    $transaction = [
        'telephone'   => trim($telephone),
        'type'        => 'RETRAIT',
        'montant'     => $montantNum,
        'frais'       => $frais,
        'description' => "Retrait de fonds (frais: {$frais} CFA)",
    ];
    addTransaction($transactions, $transaction);

    return ['success' => true, 'message' => "Retrait de {$montantNum} CFA effectué. Frais : {$frais} CFA. Nouveau solde : {$nouveauSolde} CFA."];
}

/**
 * Service : Lister les transactions
 * Si $telephone est vide => toutes les transactions
 * Sinon => transactions du wallet concerné
 */
function serviceListerTransactions($wallets, $transactions, $telephone = '') {
    if (!validateNotEmpty($telephone)) {
        $liste = getAllTransactions($transactions);
        return ['success' => true, 'data' => $liste, 'message' => 'Toutes les transactions'];
    }

    $wallet = validateTelephoneExiste($telephone, $wallets);
    if ($wallet === null) {
        return ['success' => false, 'message' => "Aucun wallet trouvé pour ce numéro de téléphone.", 'data' => []];
    }

    $liste = getTransactionsByTelephone($telephone, $transactions);
    return ['success' => true, 'data' => $liste, 'message' => "Transactions du wallet {$telephone}"];
}