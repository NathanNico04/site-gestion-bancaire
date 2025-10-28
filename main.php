<?php

    require_once('Controleur/controleur.php');

    try {
        $pageActuelle = "Acceuil";

        // Connexion Page d'acceuil
        if (isset($_POST['connexionEmploye'])){
            
            $loginEmploye = $_POST['loginEmploye'];
            $mdpEmploye = $_POST['mdpEmploye'];

            if (!empty($loginEmploye) && !empty($mdpEmploye)){

                $pageActuelle = CtlRedirigerVers($loginEmploye,$mdpEmploye); // on envoie le champ categorie de notre objet (un str)
            }
        }

       
        // Intéraction Agent 

        if (isset($_POST['rechercheIdClientAgent'])){
            CtlAgentRechercheId($_POST['nomClient'],$_POST['naissanceClient']);
        }

        else if (isset($_POST['modifierInfoClient'])){
            // liste contenant les id des input pour faire un parcours avec un foreach
            $listeChamps = array('Nom','Prenom','Adresse','NumTel','Mail','Situation'); // manque profession
            $requete = 'update Client set numClient='.$_POST['idClient'];

            foreach ($listeChamps as $elmt){
                // si $post[elmt] != null $requete += '$post[elmt]'
                if ($_POST['new'.$elmt] != null && $elmt != 'NumTel'){
                    $requete .= ','.$elmt.'="'.$_POST['new'.$elmt].'"'; 
                }   
                else if ($_POST['new'.$elmt] != null && $elmt == 'NumTel'){
                    $requete .= ','.$elmt.'='.$_POST['new'.$elmt];
                }
            }
            $requete .= ' where numClient='.$_POST['idClient'];

            CtlAgentModifierInfoClient($requete);
        }

        else if (isset($_POST['rechercheSynthese'])){
            CtlAgentSyntheseClient($_POST['idClient']);
        }

        else if (isset($_POST['rechercheCompteClient'])){
            CtlAgentCompteClient($_POST['idClient']);
        }

        else if (isset($_POST['depot'])){
            CtlAgentFaireDepot($_POST['idClient'],$_POST['compteSelection'],$_POST['valueDR']);
        }

        else if (isset($_POST['retrait'])){
            CtlAgentFaireRetrait($_POST['idClient'],$_POST['compteSelection'],$_POST['valueDR']);
        }

        else if (isset($_POST['planningConseiller'])){
            CtlAgentCalendrierMois(getdate()["mon"],getdate()["year"],$_POST['idEmploye']);
        }

        else if (isset($_POST['lastMonth'])){
            $mois = $_POST['moisActuel'] - 1;
            $annee = $_POST['anneeActuelle'];
            if ($mois <= 0){
                CtlAgentCalendrierMois(12,--$annee,$_POST['numEmp']);
            }
            else{
                CtlAgentCalendrierMois($mois,$annee,$_POST['numEmp']);
            }
        }

        else if (isset($_POST['nextMonth'])){
            $mois = $_POST['moisActuel'] + 1;
            $annee = $_POST['anneeActuelle'];
            if ($mois > 12){
                CtlAgentCalendrierMois(1,++$annee,$_POST['numEmp']);
            }
            else{
                CtlAgentCalendrierMois($mois,$annee,$_POST['numEmp']);
            }
        }

        else if (isset($_POST['boutonJour'])){
            CtlAgentCalendrierJour($_POST['boutonJour'],$_POST['moisActuel'],$_POST['anneeActuelle'],$_POST['numEmp']);
        }

        else if (isset($_POST['syntheseRDV'])){
            CtlSyntheseRDV(substr($_POST['syntheseRDV'],11),$_POST['jourActuel'],$_POST['moisActuel'],$_POST['anneeActuelle']);
        }
        
        else if (isset($_POST['creneauLibre'])){
            CtlFormPriseRDV($_POST['numEmp'],$_POST['jourActuel'],$_POST['moisActuel'],$_POST['anneeActuelle']);
        }
        
        else if (isset($_POST['prendreRDV'])){
            CtlPrendreRDV($_POST['dateRDV'],$_POST['heureRDV'],$_POST['selectionMotifRDV'],$_POST['idClient'],$_POST['numEmp']);
        }


        
    // ------------------------ //
    // --     Conseiller     -- //
    // ------------------------ //
        
        else if (isset($_POST['rechercheIdClientConseiller'])){
            CtlConseillerRechercheId($_POST['nomClient'],$_POST['naissanceClient']);
        }

        else if (isset($_POST['AjoutClient'])){ // faire les empty
            CtlAddNewClient($_POST['nom'],$_POST['Prenom'],$_POST['Adresse'],$_POST['mail'],$_POST['numTel'],$_POST['situation'],$_POST['naissanceClient'],$_POST['numEmp']);
        }

        else if (isset($_POST['AjoutContrat'])){
            CtlAddNewContratClient($_POST['idclient'],$_POST['nomContrat'],$_POST['dateOuv'],$_POST['tarif']);
        }

        else if (isset($_POST['AjoutCompte'])){
            CtlAddNewCompteClient($_POST['idclient'],$_POST['nomCompte'],$_POST['dateOuvCompte'],$_POST['solde'],$_POST['montantDecouvert']);
        }
        
        else if (isset($_POST['Modifier'])){
            CtlChangerDecouvert($_POST['idclient'],$_POST['nomCompte'],$_POST['modifDecouvert']);
        }

        else if (isset($_POST['deleteContrat'])){
            CtlFormResiliationContrat($_POST['idClient']);
        }

        else if (isset($_POST['deleteCompte'])){
            CtlFormResiliationCompte($_POST['idClient']);
        }

        else if (isset($_POST['resiContrat'])){
            if (!empty($_POST['selectResi']) && !empty($_POST['idClient'])){
                CtlResilierContrat($_POST['idClient'],$_POST['selectResi']);
            }  
            CtlEmptyErrorConseiller();
        }

        else if (isset($_POST['resiCompte'])){
            if (!empty($_POST['selectResi']) && !empty($_POST['idClient'])){
                CtlResilierCompte($_POST['idClient'],$_POST['selectResi']);
            }
            CtlEmptyErrorConseiller();
        }

        else if (isset($_POST['planningConseillerAutre'])){
            CtlConseillerCalendrierMois(getdate()["mon"],getdate()["year"],$_POST['idEmploye']);
        }
        else if (isset($_POST['lastMonthConseiller'])){
            $mois = $_POST['moisActuel'] - 1;
            $annee = $_POST['anneeActuelle'];
            if ($mois <= 0){
                CtlConseillerCalendrierMois(12,--$annee,$_POST['numEmp']);
            }
            else{
                CtlConseillerCalendrierMois($mois,$annee,$_POST['numEmp']);
            }
        }
        else if (isset($_POST['nextMonthConseiller'])){
            $mois = $_POST['moisActuel'] + 1;
            $annee = $_POST['anneeActuelle'];
            if ($mois > 12){
                CtlConseillerCalendrierMois(1,++$annee,$_POST['numEmp']);
            }
            else{
                CtlConseillerCalendrierMois($mois,$annee,$_POST['numEmp']);
            }
        }
        else if (isset($_POST['boutonJourConseiller'])){
            CtlConseillerCalendrierJour($_POST['boutonJourConseiller'],$_POST['moisActuel'],$_POST['anneeActuelle'],$_POST['numEmp']);
        }

        else if (isset($_POST['syntheseRDVConseiller'])){
            CtlSyntheseRDVConseiller(substr($_POST['syntheseRDVConseiller'],11),$_POST['jourActuel'],$_POST['moisActuel'],$_POST['anneeActuelle']);
        }
        else if (isset($_POST['creneauLibreConseiller'])){
            CtlFormBloquerHoraire($_POST['numEmp'],$_POST['jourActuel'],$_POST['moisActuel'],$_POST['anneeActuelle']);
        }
        else if (isset($_POST['bloquerHoraire'])){
            CtlBloquerHoraire($_POST['dateRDV'],$_POST['heureRDV'],$_POST['numEmp']);
        }


    // ------------------------ //
    // --     Directeur      -- //
    // ------------------------ //

        else if (isset($_POST['valide1'])){  // creation du nouvel employe

            $nom = $_POST['nom'];
            $loginEmploye = $_POST['log'];
            $mdpEmploye = $_POST['mdp'];
            $categorie = $_POST['cat'];
            CtlCreerEmploye($nom,$loginEmploye,$mdpEmploye,$categorie);
        }
        else if (isset($_POST['valide2'])){   // modif des identifiants d'un employe
            $nomEmp = $_POST['nomEmp'];
            $ancienlog=$_POST["ancienlog"];
            $newlog=$_POST['newlog'];
            $newmdp=$_POST['mdp'];
            CtlModifieEmploye($nomEmp,$ancienlog,$newlog,$newmdp);

        } // fieldset contrats/comptes

        else if (isset($_POST['creationcontrat'])){
            $typecontrat0= $_POST['contrat1'];
            $typecontrat = "Ouverture contrat ". $typecontrat0; // motif 
            CtlCreerContrat($typecontrat0,$typecontrat);
        }


        else if (isset($_POST['modifcontrat'])){
            $anciencontrat0=$_POST['ancien_contrat'];
            $anciencontrat = "Ouverture contrat " . $anciencontrat0;
            $newcontrat0=$_POST['newcontrat'];
            $newcontrat = "Ouverture contrat " .  $newcontrat0;
            CtlModifieContrat($anciencontrat0,$anciencontrat,$newcontrat0,$newcontrat);
        }

        else if (isset($_POST['supprimecontrat'])){
            $nomcontrat0=$_POST['contratsupp'];
            $nomcontrat = "Ouverture contrat " .$nomcontrat0;  // motif à supprimer de a_besoin_de
            CtlSupprimerContrat($nomcontrat0,$nomcontrat);
        }

        else if (isset($_POST['creationcompte'])){
            $typecompte0=$_POST['compte1']; //  compte en question 
            $typecompte = "Ouverture compte ". $typecompte0;  // motif 
            CtlCreerCompte($typecompte0,$typecompte);
        }

        else if (isset($_POST['modifcompte'])){
            $anciencompte0=$_POST['ancien_compte'];
            $anciencompte = "Ouverture compte " . $anciencompte0; // à mettre à jour dans motif
            $newcompte0=$_POST['newcompte'];
            $newcompte = "Ouverture compte " . $newcompte0;  // new value à utiliser dans motif
            CtlModifieCompte( $anciencompte0,$anciencompte,$newcompte0,$newcompte);
        }

        else if (isset($_POST['supprimecompte'])){
            $nomcompte0=$_POST['comptesupp'];
            $nomcompte = "Ouverture compte " .$nomcompte0; //motif à supprimer de a_besoin_de
            CtlSupprimerCompte($nomcompte0,$nomcompte);

            // fieldset pieces justificatives
        }

        else if (isset($_POST['creationpiece_contrat_compte'])){
            $contrat_compteAssocié = $_POST['contrat_compte_piece'];
            $piece = $_POST['piece_contrat_compte'];
            CtlCreerPiece($contrat_compteAssocié,$piece);

        }

        elseif (isset($_POST['modifpiece'])){
            $contrat_compte=$_POST['contrat_compte1'];
            $anciennepiece = $_POST['anciennePiece'];
            $newpiece = $_POST['newPiece'];
            CtlModifPiece($contrat_compte,$anciennepiece,$newpiece);

        }

        elseif (isset($_POST['supprimepiece'])){
            $contrat_comptes = $_POST['contrat_compte2'];
            $pieceSupprime = $_POST['PieceSupp'];
            CtlSupprimePiece($contrat_comptes,$pieceSupprime);

        } else if (isset($_POST['contrat_souscrits'])){
            $date00 = $_POST['d1'];
            $date01 = $_POST['d2'];

            $date1 = explode("-", $_POST['d1']);
            $date2 = explode("-", $_POST['d2']);
            $date1 = $date1[0] . $date1[1] . $date1[2];
            $date2 = $date2[0] . $date2[1] . $date2[2];

            CtlContratsSouscrits($date1,$date2,$date00,$date01);
        }

        // fieldset stats

        else if (isset($_POST['rdv_pris'])){
            $date00 = $_POST['d1'];
            $date01 = $_POST['d2'];

            $date1 = explode("-", $_POST['d1']);
            $date2 = explode("-", $_POST['d2']);
            $date1 = $date1[0] . $date1[1] . $date1[2];
            $date2 = $date2[0] . $date2[1] . $date2[2];

            CtlRdvPris($date1,$date2,$date00,$date01);

        }

        else if (isset($_POST['nbCli'])){
            $date1 = $_POST['d'];
            CtlNbClients($date1);

        }

        else if (isset($_POST['soldeCli'])){
            $date1 = $_POST['d'];
            CtlSoldeCli($date1);        
        }
        else{
            CtlPage($pageActuelle);

        }
    
        
    }
    

    catch(Exception $e) {
        $msg = $e -> getMessage();

        CtlErreur($msg,$pageActuelle);
    }