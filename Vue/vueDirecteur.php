<?php

    function afficherPageDirecteur(){
        $contenu = '';
        require_once('Gabarits/gabaritDirecteur.php');
    }

    function afficherErreurDirecteur($erreur){
        $contenu='<fieldset><legend>Une erreur s\'est produite</legend><p> ' .$erreur. ' </p><p><a href="'.afficherPageDirecteur().'"/>Revenir sur la page d\'accueil directeur</a></p></fieldset>';
        require_once('Gabarits/gabaritDirecteur.php');
        
    }
    function afficherErreurCreationDirecteur(){
        $contenu = '<fieldset><legend>Erreur de création</legend><p>Le poste de directeur ne peut être attribué à plusieurs personnes ! </br>Choissisez une autre catégorie.</p></fieldset>';
        require_once('Gabarits/gabaritDirecteur.php');
    }
    
    function afficherNouvelEmploye($nom,$categorie){
        $contenu ='<fieldset><legend>Nouvel employé</legend><p>L\'employé ' .$nom. ' a été ajouté avec succès en tant que ' .$categorie. ' </p></fieldset>';
        require_once('Gabarits/gabaritDirecteur.php');
    }
    function afficherModifEmploye($nomEmp){
        $contenu ='<fieldset><legend>Mise à jour</legend><p>Les identifiants de ' .$nomEmp. ' ont été mis à jour avec succès !</p></fieldset>';
        require_once('Gabarits/gabaritDirecteur.php');
    }
    
    // Partie affichage contrat 
    function afficherContrat($typecontrat){ // ok 
        $contenu = '<fieldset><legend>Nouveau contrat</legend><p>Le contrat ' .$typecontrat. ' a été crée avec succès ! </p></fieldset>';
        require_once('Gabarits/gabaritDirecteur.php');
    }
    function afficherModifContrat($anciencontrat,$newcontrat){ // ok 
        $contenu = '<fieldset><legend>Mise à jour</legend><p>Modification effectuée. Le contrat ' .$anciencontrat. ' est désormais connu sous le nom de ' .$newcontrat. ' </p></fieldset>';
        require_once('Gabarits/gabaritDirecteur.php');
    }
    function afficherSupprContrat($nomcontrat){
        $contenu = '<fieldset><legend>Suppression contrat</legend><p>Le contrat ' .$nomcontrat. ' a été supprimé avec succès !</p></fieldset>';
        require_once('Gabarits/gabaritDirecteur.php');
    
    }
    
    
    // Partie affichage compte
    function afficherCompte($typecompte){ // ok
        $contenu = '<fieldset><legend>Nouveau compte</legend><p>Le compte ' .$typecompte. ' a été crée avec succès ! </p></fieldset>';
        require_once('Gabarits/gabaritDirecteur.php');
    }
    function afficherModifCompte($anciencompte,$newcompte){
        $contenu = '<fieldset><legend>Mise à jour</legend><p>Modification effectuée. Le compte ' .$anciencompte. ' est désormais connu sous le nom de ' .$newcompte. ' </p></fieldset>';
        require_once('Gabarits/gabaritDirecteur.php');
    }
    function afficherSupprCompte($nomcompte){
        $contenu = '<fieldset><legend>Suppression compte</legend><p>Le compte ' .$nomcompte. ' a été supprimé avec succès !</p></fieldset>';
        require_once('Gabarits/gabaritDirecteur.php');
    }
    
    
    
    
    // Partie affichage pieces
    
    function afficherCreationPiece($contrat_compteAssocié,$piece){  // OK 
        $contenu = '<fieldset><legend>Creation de pièces</legend><p>La pièce ' .$piece. ' est désormais requise pour une ' .$contrat_compteAssocié. '.</p></fieldset>';
        require_once('Gabarits/gabaritDirecteur.php');
    }
    
    function afficherModifPiece($contrat_compte,$anciennepiece,$newpiece){
        $contenu = '<fieldset><legend>Modification de pièces</legend><p>Mise à jour effectuée.</br>La pièce ' .$newpiece. ' sera désormais requise pour ' .$contrat_compte. ' à la place de ' .$anciennepiece. ' </p></fieldset>';
        require_once('Gabarits/gabaritDirecteur.php');
    
    }
    
    function afficherSupprPiece($contrat_comptes,$pieceSupprime){ // ok
        $contenu = '<fieldset><legend>Suppression de pièces</legend><p>Mise à jour effectuée. </br>La pièce ' .$pieceSupprime. ' ne sera plus demandée pour une ' .$contrat_comptes. '.</p></fieldset>';
        require_once('Gabarits/gabaritDirecteur.php');
    }
    
    //partie statistiques
    
    function afficherContratsSouscrits($date1,$date2,$nbContrats){
        $contenu = "<fieldset><legend>Contrats souscrits</legend><p>Le nombre de contrats souscrits entre le ".$date1." et le ".$date2." est de ".$nbContrats.".";
        require_once('Gabarits/gabaritDirecteur.php');
    }
    
    function afficherRdvPris($date1,$date2,$nbRdv){
        $contenu = "<fieldset><legend>RDV pris</legend><p>Le nombre de RDV pris par les agents entre le ".$date1." et le ".$date2." est de ".$nbRdv.".";
        require_once('Gabarits/gabaritDirecteur.php');
    }
    
    function afficherSoldeCli($date,$solde){
        $contenu = "<fieldset><legend>Soldes des clients</legend><p>Le solde de tous les clients de la banque, à la date du ".$date." s'élève à ".$solde." euros.";
        require_once('Gabarits/gabaritDirecteur.php');
    }
    
    function afficherNbClients($date,$NbCli){
        $contenu = "<fieldset><legend>Nombre de clients de la banque</legend><p>La banque compte, à la date du ".$date." exactement  ".$NbCli." client(s).";
        require_once('Gabarits/gabaritDirecteur.php');
    
    }