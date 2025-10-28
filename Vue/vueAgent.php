<?php

    function afficherPageAgent(){
        $contenu = '';
        require_once('Gabarits/gabaritAgent.php');
    }

    function afficherAgentRechercheId($clients){
        $contenu = '<form><fieldset>';
        if (count($clients) >= 1){
            // afficher une liste avec id nom prenom adresse ... pour gérer les homonymes
            foreach ($clients as $ligne){
                $contenu.='<p>';
                $contenu.='<label>'.$ligne->numClient.'  '.$ligne->nom.'  '.$ligne->prenom.'</label>';
                $contenu.='</p>';
            }
        }
        else {
            $contenu.='<p>Aucun Client trouvé dans la base</p>';
        }
        $contenu.='</fieldset></form>';
        
        require_once('Gabarits/gabaritAgent.php');
    }

    function afficherValidationModificationAgent(){
        $contenu = 'Les modifications ont bien été apportées.';
        require_once('Gabarits/gabaritAgent.php');
    }

    function afficherEmptyErrorAgent(){
        $contenu = 'Information manquantes ou incomplètes.';
        require_once('Gabarits/gabaritAgent.php');
    }

    function afficherErrorDecouvert(){
        $contenu = 'Retrait impossible , limite de découvert dépassée.';
        require_once('Gabarits/gabaritAgent.php');
    }

    function afficherErrorIdAgent(){
        $contenu = "L'identifiant donné n'est pas celui d'un conseiller.";
        require_once('Gabarits/gabaritAgent.php');
    }

    function afficherSynthese($listeData,$nomConseiller,$afficher){
        /*
        listeData contient 3 elements qui sont chacun des tableaux contenant un nombre incertain d'objets 
        contenant les informations sur le client ses comptes et ses contrats tel que             
        client = data[0] (en principe data[0] ne contient qu'un objet)
        contrat = data[1]
        compte = data[2]
        */

        // Info Client
        $contenu = '<form><fieldset><legend>Informations Client</legend>';
        $contenu.= '<p><label>Nom</label>  <input value="'.$listeData[0][0]->nom.'" readonly="readonly">  <label>Prenom</label>  <input value="'.$listeData[0][0]->prenom.'" readonly="readonly"></p>';
        $contenu.= '<p><label>Date de naissance</label>  <input value="'.$listeData[0][0]->dateNaissance.'" readonly="readonly">  <label>Adresse</label>  <input value="'.$listeData[0][0]->adresse.'" readonly="readonly"></p>';
        $contenu.= '<p><label>Numéro de Téléphone</label>  <input value="'.$listeData[0][0]->numTel.'" readonly="readonly">  <label>Mail</label>  <input value="'.$listeData[0][0]->mail.'" readonly="readonly"></p>';
        $contenu.= '<p><label>Situation Familliale</label>  <input value="'.$listeData[0][0]->situation.'" readonly="readonly">  <label>Conseiller en Charge</label>  <input value="'.$nomConseiller.'" readonly="readonly"></p>';
            // manque la profession
        $contenu.= '</fieldset></form>';

        // Info Contrat
        $contenu.= '<form><fieldset><legend>Synthèse Contrat(s)</legend>';
        $contenu.= '<table><th><td>Nom Contrat(s)</td> <td>Tarif Mensuel</td> <td>Date de création</td> </th>'; // th skip la case 0,0 à l'inverse de tr
        
        $compt = 1;
        foreach ($listeData[1] as $contrat){
            $contenu.= '<tr> <td>'.$compt++.'</td> <td>'.$contrat->nomContrat.'</td> <td>'.$contrat->tarifMensuel.'</td> <td>'.$contrat->dateOuvertureContrat.'</td> </tr>';
        }
        $contenu.= '</table></fieldset></form>';

        // Info Compte
        $contenu.= '<form><fieldset><legend>Synthèse Compte(s)</legend>';
        $contenu.= '<table><th><td>Nom Compte(s)</td> <td>Solde</td> <td>Découvert autorisé</td> <td>Date de création</td> </th>'; // th skip la case 0,0 à l'inverse de tr
        
        $compt = 1;
        foreach ($listeData[2] as $compte){
            $contenu.= '<tr> <td>'.$compt++.'</td> <td>'.$compte->nomCompte.'</td> <td>'.$compte->solde.'</td> <td>'.$compte->montantDecouvert.'</td> <td>'.$contrat->dateOuvertureContrat.'</td> </tr>';
        }
        $contenu.= '</table></fieldset>';

        if ($afficher){
            $contenu.= "</form>";
            require_once('Gabarits/gabaritAgent.php');
        }
        else{
            return $contenu;
        }    }

    function afficherCompteClient($listeCompte){
        if ($listeCompte != null){
            $contenu = '<form method="post"><fieldset><legend>Comptes Client</legend>';

            $contenu.= '<p><label for="idClient">Identifiant Client : </label> <input value="'.$listeCompte[0]->numclient.'" name="idClient" readonly="readonly"></p>';

            $contenu.= '<p><label>Choix du compte Client</label></p>';

            // liste déroulante du choix de compte 
            $contenu.= '<p><select name="compteSelection">';
            $contenu.= '<option value="">-- Choisir un Compte --</option>';

            foreach ($listeCompte as $compte){
                $contenu.= '<option value="'.$compte->nomCompte.'">'.$compte->nomCompte.'</option>';
            }
            $contenu.= '</select></p>';

            // entrée de la valeur à debiter/retirer
            $contenu.= '<p><label for="valueDR">Somme</label> <input type="text" name="valueDR"></p>';

            // choix de l'action (débit/retrait)
            $contenu.= '<p><input type="submit" name="depot" value="Depot"><input type="submit" name="retrait" value="Retrait"></p>';

            $contenu.= '</fieldset></form>';
        }
        else {
            $contenu = 'Le client ne possède pas encore de comptes.';
        }
        
        require_once('Gabarits/gabaritAgent.php');
    }


    function afficherCalendrierMois($mois,$annee,$numEmp,$afficher){

        $premierJourDuMois = date("N",mktime(0,0,0,$mois,1,$annee)) - 1;
        $nbrJoursDuMois = date("t",mktime(0,0,0,$mois,1,$annee));
        $jour = 1;


        $contenu = '<form method="post"><fieldset> <p><input value="'.$numEmp.'" name="numEmp" readonly="readonly"></p> <table><tr>';

        $contenu .= '<td><input type="submit" value="Last" name="lastMonth"></td>';
        $contenu .= '<td colspan="2"><input type="text" size="2" name="moisActuel" value="'.$mois.'" readonly="readonly"></td>';
        $contenu .= '<td colspan="3"><input type="text" size="4" name="anneeActuelle" value="'.$annee.'" readonly="readonly"></td>';
        $contenu .= '<td><input type="submit" value="Next" name="nextMonth"></td>';

        $contenu .= '</tr>';

        $contenu .= '<tr><td>Lun</td><td>Mar</td><td>Mer</td><td>Jeu</td><td>Ven</td><td>Sam</td><td>Dim</td></tr>';

        for( $i = 1; $i < 6; $i++){
            $contenu .= '<tr>';
            for ($j = 1 ; $j < 8; $j++){
                
                if( $premierJourDuMois > 0){
                    $contenu .= '<td></td>';
                    $premierJourDuMois--;
                }
                else if($jour > $nbrJoursDuMois){
                    $contenu .= '<td></td>';
                }
                else{
                    // tracer un bouton pour le jour
                    $contenu .= '<td><input type="submit" name="boutonJour" value="'.$jour.'" id="'.$jour++.'"></td>';
                }
                
            } 
            $contenu .= '</tr>';
        }
        $contenu .= "</table></fieldset>";

        if ($afficher){
            $contenu.= "</form>";
            require_once('Gabarits/gabaritAgent.php');
        }
        else{
            return $contenu;
        }
    }

    function afficherCalendrierJour($RDVs,$numEmp,$jour,$mois,$annee,$afficher){
        $contenu = afficherCalendrierMois($mois,$annee,$numEmp,false);
        
        //$contenu.= '<form method="post"><fieldset>';
        $contenu.= '<fieldset><table> <tr><th>Jour :</th><th><input name="jourActuel" value="'.$jour.'"></th></tr> <tr><th>Heure</th><th>Rendez-vous</th></tr>';

        for ($heure = 8; $heure <= 18; $heure++) {
            $inputAdded = false;
            $contenu.= '<tr>';
            $contenu.= '<td>'.$heure. '</td>';
            foreach($RDVs as $rdv){
                if ($rdv->heureRdv == $heure && $rdv->numclient != 1) {
                    $contenu.= '<td><input type="submit" value="Rdv Client '.$rdv->numRdv.'" name="syntheseRDV"></td>';
                    // j'ajoute le numéro du rdv pour pouvoir le sauvegarder dans la page et pouvoir le réutiliser lorqu'on clique sur le bouton
                    $inputAdded = true;
                }
                else if ($rdv->heureRdv == $heure && $rdv->numclient == 1) {
                    $contenu.= '<td><button type="button">Formation</button></td>';
                    $inputAdded = true;
                }
            }
            if (!$inputAdded){
                $contenu.= '<td><input type="submit" value="" name="creneauLibre"></td>';
            }
            $contenu.= '</tr>';
        }
        $contenu.= '</table></fieldset>';

        if ($afficher){
            $contenu.= '</form>';
            require_once('Gabarits/gabaritAgent.php');
        }
        else{
            return $contenu;
        }
    }

    function afficherSyntheseRDV($dataRDV,$RDVs,$jour,$mois,$annee,$client,$listePieces){
        $contenu = afficherCalendrierJour($RDVs,$dataRDV->numEmploye,$jour,$mois,$annee,false);
        $contenu.= afficherSynthese($client,$client[0][0]->numEmploye,false);

        $contenu.= '<fieldset>';
        
        if (count($listePieces) > 0){
            $contenu.= '<p>Le motif du rdv est : '.$listePieces[0]->libelleMotif.'. Les pieces à fournir sont les suivantes :</p>';
            foreach($listePieces as $pieces){
                $contenu.= '<p>'.$pieces->nomPiece.'</p>';
            }
        }
        else{
            $contenu .='<p>Le motif du rendez-vous ne nécessite pas de pièces.</p>';
        }
            
        $contenu.= '</fieldset>';

        require_once('Gabarits/gabaritAgent.php');
    }

    function afficherFormPriseDeRDV($RDVs,$numEmp,$jour,$mois,$annee,$listeMotifs){
        $contenu = afficherCalendrierJour($RDVs,$numEmp,$jour,$mois,$annee,false);

        $contenu.= '<fieldset><legend>Formulaire de prise de RDV</legend>';
        $contenu.= '<p><label for="idClient">Identifiant du Client : </label> <input type="text" name="idClient"></p>';
        $contenu.= '<p><label for="dateRDV">Date du RDV : </label> <input type="date" name="dateRDV"></p>';
        $contenu.= '<p><label for="heureRDV">Heure du RDV : </label> <input type="text" name="heureRDV" size="2"></p>';

        $contenu.= '<p><label>Motif du RDV</label> <select name="selectionMotifRDV">';
        $contenu.= '<option value="">-- Choisissez un Motif --</option>';
        

        foreach ($listeMotifs as $motif){
            $contenu.= '<option value="'.$motif->libelleMotif.'">'.$motif->libelleMotif.'</option>';
        }


        $contenu.= '</select></p>';
        $contenu.= '<p><input type="submit" name="prendreRDV" value="Prendre RDV"></p>';

        $contenu.= '</fieldset>';


        require_once('Gabarits/gabaritAgent.php');
    }

    function afficherValidationRDV($listePieces){
        $contenu = '<p>Le rendez-vous à bien été enregistré.</p>';

        
        if (count($listePieces) > 0){
            $contenu.= '<p>Liste des Pièces à fournir :</p>';
            foreach($listePieces as $pieces){
                $contenu.= '<p>'.$pieces->nomPiece.'</p>';
            }
        }
        else{
            $contenu .='<p>Le motif du rendez-vous ne nécessite pas de pièces.</p>';
        }

        require_once('Gabarits/gabaritAgent.php');
    }

    function afficherErrorHoraireNonDisponible(){
        $contenu = 'Cet horaire n\'est pas disponible pour un rendez-vous';
        require_once('Gabarits/gabaritAgent.php');
    }