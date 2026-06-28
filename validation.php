<?php

// ── Vérifier qu'une valeur n'est pas vide ────────────────
function validateNotEmpty($valeur) {
    return trim($valeur) !== '';
}

// ── Vérifier le format du téléphone ─────────────────────
// 9 chiffres, commence par 77/78/76/70/75
function validateFormatTelephone($telephone) {
    $telephone = trim($telephone);

    // Doit contenir exactement 9 chiffres
    if (strlen($telephone) !== 9) {
        return false;
    }

    // Doit être composé uniquement de chiffres
    for ($i = 0; $i < strlen($telephone); $i++) {
        if ($telephone[$i] < '0' || $telephone[$i] > '9') {
            return false;
        }
    }

    // Doit commencer par 77, 78, 76, 70 ou 75
    $debut = $telephone[0] . $telephone[1];
    $prefixes = ['77', '78', '76', '70', '75'];
    foreach ($prefixes as $prefix) {
        if ($debut === $prefix) {
            return true;
        }
    }

    return false;
}

// ── Vérifier le format du code (4 chiffres) ─────────────
function validateFormatCode($code) {
    $code = trim((string)$code);

    // Doit contenir exactement 4 caractères
    if (strlen($code) !== 4) {
        return false;
    }

    // Doit être composé uniquement de chiffres
    for ($i = 0; $i < strlen($code); $i++) {
        if ($code[$i] < '0' || $code[$i] > '9') {
            return false;
        }
    }

    return true;
}

// ── Vérifier que le solde est >= 0 ──────────────────────
function validateSoldeInitial($solde) {
    return is_numeric($solde) && (float)$solde >= 0;
}

// ── Vérifier que le montant est strictement positif ─────
function validateMontantPositif($montant) {
    return is_numeric($montant) && (float)$montant > 0;
}

// ── Vérifier l'unicité du téléphone ─────────────────────
function validateTelephoneUnique($telephone, $wallets) {
    foreach ($wallets as $wallet) {
        if ($wallet['telephone'] === trim($telephone)) {
            return false;
        }
    }
    return true;
}

// ── Vérifier l'unicité du code ───────────────────────────
function validateCodeUnique($code, $wallets) {
    foreach ($wallets as $wallet) {
        if ($wallet['code'] === (int)$code) {
            return false;
        }
    }
    return true;
}

// ── Vérifier que le solde est suffisant ─────────────────
function validateSoldeSuffisant($solde, $montant, $frais) {
    return $solde >= ($montant + $frais);
}