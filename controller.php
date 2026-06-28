<?php

require_once 'services.php';

function routerChoix($choix) {
    switch ($choix) {
        case '1':
            controllerCreerWallet();
            break;
        case '2':
            controllerDeposer();
            break;
        case '3':
            controllerRetirer();
            break;
        case '4':
            controllerListerTransactions();
            break;
    }
}

function controllerCreerWallet() {
    $wallet = saisirWallet();
    $resultat = serviceCreerWallet($wallet);
    echo $resultat . "\n";
}

function controllerDeposer() {
    // Téléphone valide
    do {
        $telephone = readline("Numéro de téléphone : ");
        if (!validateFormatTelephone($telephone)) {
            echo "Erreur : doit commencer par 77/78/76/70/75 et contenir 9 chiffres.\n";
        }
    } while (!validateFormatTelephone($telephone));

    // Montant positif
    do {
        $montant = readline("Montant à déposer : ");
        if (!validateMontantPositif($montant)) {
            echo "Erreur : le montant doit être strictement positif.\n";
        }
    } while (!validateMontantPositif($montant));

    $resultat = serviceDeposer($telephone, $montant);
    echo $resultat . "\n";
}
function controllerRetirer() {
    // Téléphone valide
    do {
        $telephone = readline("Numéro de téléphone : ");
        if (!validateFormatTelephone($telephone)) {
            echo "Erreur : doit commencer par 77/78/76/70/75 et contenir 9 chiffres.\n";
        }
    } while (!validateFormatTelephone($telephone));

    // Montant positif
    do {
        $montant = readline("Montant à retirer : ");
        if (!validateMontantPositif($montant)) {
            echo "Erreur : le montant doit être strictement positif.\n";
        }
    } while (!validateMontantPositif($montant));

    $resultat = serviceRetirer($telephone, $montant);
    echo $resultat . "\n";
}

function controllerListerTransactions() {
    $telephone = readline("Téléphone (Entrée pour tout afficher) : ");
    $resultat = serviceListerTransactions($telephone);
    echo $resultat . "\n";
}

function saisirWallet(): array {
    $wallet = ['client' => '', 'telephone' => '', 'code' => 0, 'solde' => 0];

    // Nom obligatoire
    do {
        $wallet['client'] = readline("Veuillez saisir un client : ");
        if (!validateNotEmpty($wallet['client'])) {
            echo "Erreur : le nom est obligatoire.\n";
        }
    } while (!validateNotEmpty($wallet['client']));

    // Téléphone : 9 chiffres, commence par 77/78/76/70/75
    do {
        $wallet['telephone'] = readline("Veuillez saisir un telephone : ");
        if (!validateFormatTelephone($wallet['telephone'])) {
            echo "Erreur : doit commencer par 77/78/76/70/75 et contenir 9 chiffres.\n";
        }
    } while (!validateFormatTelephone($wallet['telephone']));

    // Code : exactement 4 chiffres
    do {
        $wallet['code'] = readline("Veuillez saisir un code (4 chiffres) : ");
        if (!validateFormatCode($wallet['code'])) {
            echo "Erreur : le code doit contenir exactement 4 chiffres.\n";
        }
    } while (!validateFormatCode($wallet['code']));

    // Solde >= 0
    do {
        $wallet['solde'] = readline("Veuillez saisir un solde : ");
        if (!validateSoldeInitial($wallet['solde'])) {
            echo "Erreur : le solde doit être positif ou nul (>= 0).\n";
        }
    } while (!validateSoldeInitial($wallet['solde']));

    $wallet['code']  = (int)$wallet['code'];
    $wallet['solde'] = (float)$wallet['solde'];

    return $wallet;
}