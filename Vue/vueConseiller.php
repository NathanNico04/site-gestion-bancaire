<?php

    function afficherPageConseiller(){
        $contenu = '';
        require_once('Gabarits/gabaritConseiller.php');
    }

    function afficherConseillerRechercheId($clients){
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
        
        require_once('Gabarits/gabaritConseiller.php');
    }

    function afficherEmptyErrorConseiller(){
        $contenu = 'Information manquantes ou incomplètes.';
        require_once('Gabarits/gabaritConseiller.php');
    }

    function afficherErrorIdConseiller(){
        $contenu = "L'identifiant donné n'est pas celui d'un conseiller.";
        require_once('Gabarits/gabaritConseiller.php');
    }

    function afficherValidationConseiller(){
        $contenu = "L'action a bien été réalisée.";
        require_once('Gabarits/gabaritConseiller.php');
    }

    function afficherResiliationContrat($listeContrat){
        $contenu = '<form method="post"><fieldset>';
        if (count($listeContrat) >= 1){
            $contenu.= '<p><label for="idClient">Identifiant Client</label> <input readonly="readonly" name="idClient" value="'.$listeContrat[0]->numclient.'"></p>';
            foreach ($listeContrat as $ligne){
                $contenu.= '<p>';
                $contenu.= '<input type="checkbox" name="selectResi[]" value="'.$ligne->nomContrat.'"><label>'.$ligne->numclient.'  '.$ligne->nomContrat.'  '.$ligne->dateOuvertureContrat.'  '.$ligne->tarifMensuel.'</label>';
                $contenu.= '</p>';
            }
            $contenu.= '<input type="submit" value="Resilier" name="resiContrat">';

        }
        else {
            $contenu.= '<p>Aucun Contrat souscrit ou client aucun client trouvé</p>';
        }
        $contenu.= '</fieldset></form>';
        require_once('Gabarits/gabaritConseiller.php');
    }

    function afficherResiliationCompte($listeCompte){
        $contenu = '<form method="post"><fieldset>';
        if (count($listeCompte) >= 1){
            $contenu.= '<p><label for="idClient">Identifiant Client</label> <input readonly="readonly" name="idClient" value="'.$listeCompte[0]->numclient.'"></p>';
            foreach ($listeCompte as $ligne){
                $contenu.= '<p>';
                $contenu.= '<input type="checkbox" name="selectResi[]" value="'.$ligne->nomCompte.'"><label>'.$ligne->nomCompte.'  '.$ligne->dateOuverture.'  '.$ligne->solde.' '.$ligne->montantDecouvert.'</label>';
                $contenu.= '</p>';
            }
            $contenu.= '<input type="submit" value="Resilier" name="resiCompte">';

        }
        else {
            $contenu.= '<p>Aucun Contrat souscrit ou client aucun client trouvé</p>';
        }
        $contenu.= '</fieldset></form>';
        require_once('Gabarits/gabaritConseiller.php');
    }

    function afficherValidationResiliation($typeResi){
        $contenu = 'Le(s) '.$typeResi.' ont bien été supprimés.';
        require_once('Gabarits/gabaritConseiller.php');
    }

    function afficherCalendrierMoisConseiller($mois,$annee,$numEmp,$afficher){

        $premierJourDuMois = date("N",mktime(0,0,0,$mois,1,$annee)) - 1;
        $nbrJoursDuMois = date("t",mktime(0,0,0,$mois,1,$annee));
        $jour = 1;


        $contenu = '<form method="post"><fieldset> <p><input value="'.$numEmp.'" name="numEmp" readonly="readonly"></p> <table><tr>';

        $contenu .= '<td><input type="submit" value="Last" name="lastMonthConseiller"></td>';
        $contenu .= '<td colspan="2"><input type="text" size="2" name="moisActuel" value="'.$mois.'" readonly="readonly"></td>';
        $contenu .= '<td colspan="3"><input type="text" size="4" name="anneeActuelle" value="'.$annee.'" readonly="readonly"></td>';
        $contenu .= '<td><input type="submit" value="Next" name="nextMonthConseiller"></td>';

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
                    $contenu .= '<td><input type="submit" name="boutonJourConseiller" value="'.$jour.'" id="'.$jour++.'"></td>';
                }
                
            } 
            $contenu .= '</tr>';
        }
        $contenu .= "</table></fieldset>";

        if ($afficher){
            $contenu.= "</form>";
            require_once('Gabarits/gabaritConseiller.php');
        }
        else{
            return $contenu;
        }

    }
    function afficherCalendrierJourConseiller($RDVs,$numEmp,$jour,$mois,$annee,$afficher){
        $contenu = afficherCalendrierMoisConseiller($mois,$annee,$numEmp,false);
        
        //$contenu.= '<form method="post"><fieldset>';
        $contenu.= '<fieldset><table> <tr><th>Jour :</th><th><input name="jourActuel" value="'.$jour.'"></th></tr> <tr><th>Heure</th><th>Rendez-vous</th></tr>';

        for ($heure = 8; $heure <= 18; $heure++) {
            $inputAdded = false;
            $contenu.= '<tr>';
            $contenu.= '<td>'.$heure. '</td>';
            foreach($RDVs as $rdv){
                if ($rdv->heureRdv == $heure && $rdv->numclient != 1) {
                    $contenu.= '<td><input type="submit" value="Rdv Client '.$rdv->numRdv.'" name="syntheseRDVConseiller"></td>';
                    // j'ajoute le numéro du rdv pour pouvoir le sauvegarder dans la page et pouvoir le réutiliser lorqu'on clique sur le bouton
                    $inputAdded = true;
                }
                else if ($rdv->heureRdv == $heure && $rdv->numclient == 1) {
                    $contenu.= '<td><button type="button">Formation</button></td>';
                    // j'ajoute le numéro du rdv pour pouvoir le sauvegarder dans la page et pouvoir le réutiliser lorqu'on clique sur le bouton
                    $inputAdded = true;
                }
            }
            if (!$inputAdded){
                $contenu.= '<td><input type="submit" value="" name="creneauLibreConseiller"></td>';
            }
            $contenu.= '</tr>';
        }
        $contenu.= '</table></fieldset>';

        if ($afficher){
            $contenu.= '</form>';
            require_once('Gabarits/gabaritConseiller.php');
        }
        else{
            return $contenu;
        }
    }

    function afficherSyntheseRDVConseiller($dataRDV,$RDVs,$jour,$mois,$annee,$client,$listePieces){
        $contenu = afficherCalendrierJourConseiller($RDVs,$dataRDV->numEmploye,$jour,$mois,$annee,false);
        $contenu.= afficherSynthese($client,$client[0][0]->numEmploye,false);

        $contenu.= '<fieldset>';
        
        if (count($listePieces) > 0){
            $contenu.= '<p>Le motif du rdv est : '.$listePieces[0]->libelleMotif.'. Les pieces à fournir sont les suivantes :</p>';
            foreach($listePieces as $pieces){
                $contenu.= '<p>'.$pieces->nomPiece.'</p>';
            }
        }
        else{
            $contenu .='<p>Le client n\'est pas encore client de la banque.</p>';
        }
            
        $contenu.= '</fieldset>';

        require_once('Gabarits/gabaritConseiller.php');
    }
    function afficherFormBloquerHoraire($RDVs,$numEmp,$jour,$mois,$annee){
        $contenu = afficherCalendrierJourConseiller($RDVs,$numEmp,$jour,$mois,$annee,false);
        $contenu.= '<fieldset>';
        $contenu.= '<p><label for="dateRDV">Date du RDV : </label> <input type="date" name="dateRDV"></p>';
        $contenu.= '<p><label for="heureRDV">Heure du RDV : </label> <input type="text" name="heureRDV" size="2"></p>';
        $contenu.= '<p><input type="submit" name="bloquerHoraire" value="Bloquer horaire"></p>';
        $contenu.= '</fieldset>';
        require_once('Gabarits/gabaritConseiller.php');
    }
    function afficherBlocageHoraire(){
        $contenu = '<p>Votre formation a bien été enregistrée.</p>';
        require_once('Gabarits/gabaritConseiller.php');
    }

    function afficherErrorHoraireNonDisponibleConseiller(){
        $contenu = 'Cet horaire n\'est pas disponible pour un rendez-vous';
        require_once('Gabarits/gabaritConseiller.php');
    }
