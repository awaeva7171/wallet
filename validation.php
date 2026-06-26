<?php
// validator.php — Fonctions de validation (Partie A : sans fonctions natives de tableau)

/**
 * Vérifie qu'une valeur n'est pas vide (chaîne non vide après trim)
 */
function validateNotEmpty($value) {
    return trim($value) !== '';
}

/**
 * Vérifie que le solde initial est >= 0
 */
function validateSoldeInitial($solde) {
    return is_numeric($solde) && (float)$solde >= 0;
}

/**
 * Vérifie qu'un montant est strictement positif
 */
function validateMontantPositif($montant) {
    return is_numeric($montant) && (float)$montant > 0;
}

/**
 * Vérifie que le numéro de téléphone est unique dans le tableau $wallets
 * Sans in_array : boucle manuelle
 */
function validateTelephoneUnique($telephone, $wallets) {
    foreach ($wallets as $wallet) {
        if ($wallet['telephone'] === trim($telephone)) {
            return false;
        }
    }
    return true;
}

/**
 * Vérifie que le code secret est unique dans le tableau $wallets
 */
function validateCodeUnique($code, $wallets) {
    foreach ($wallets as $wallet) {
        if ($wallet['code'] === trim($code)) {
            return false;
        }
    }
    return true;
}

/**
 * Vérifie que le numéro de téléphone existe dans les wallets
 * Retourne le wallet trouvé ou null
 */
function validateTelephoneExiste($telephone, $wallets) {
    foreach ($wallets as $wallet) {
        if ($wallet['telephone'] === trim($telephone)) {
            return $wallet;
        }
    }
    return null;
}

/**
 * Vérifie que le solde est suffisant pour couvrir montant + frais
 */
function validateSoldeSuffisant($solde, $montant, $frais) {
    return $solde >= ($montant + $frais);
}
// Vérifie que le téléphone commence par 77, 78, 75, 70 ou 76
// et contient exactement 9 chiffres
function validateFormatTelephone($telephone) {
    $telephone = trim($telephone);
    
    // Doit contenir exactement 9 chiffres
    if (!preg_match('/^[0-9]{9}$/', $telephone)) {
        return false;
    }
    
    // Doit commencer par 77, 78, 75, 70 ou 76
    $prefixes = ['77', '78', '75', '70', '76'];
    $debut = substr($telephone, 0, 2);
    
    foreach ($prefixes as $prefix) {
        if ($debut === $prefix) {
            return true;
        }
    }
    return false;
}

// Vérifie que le code contient exactement 4 chiffres
function validateFormatCode($code) {
    return preg_match('/^[0-9]{4}$/', trim($code));
}