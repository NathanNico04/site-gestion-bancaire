<?php

    function afficherAcceuil(){ // cette fonction permet au controleur d'appeler directement le gabarit
        $contenu = '';
        require_once('Gabarits/gabaritAcceuil.php');
    }

    function afficherErreur($erreur){
        $contenu = $erreur;
        
        require_once('Gabarits/gabaritAcceuil.php');
    }