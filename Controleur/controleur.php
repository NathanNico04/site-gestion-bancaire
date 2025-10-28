<?php 

    require_once('Modele/modele.php');
    require_once('Vue/vueAcceuil.php');
    require_once('Vue/vueAgent.php');
    require_once('Vue/vueConseiller.php');
    require_once('Vue/vueDirecteur.php');

    function CtlPage($pageActuelle){
        if ($pageActuelle == "Acceuil"){
            afficherAcceuil();
        }
        else if ($pageActuelle == "Agent"){
            afficherPageAgent();
        }
        else if ($pageActuelle == "Conseiller"){
            afficherPageConseiller();
        }
        else if ($pageActuelle == "Directeur"){
            afficherPageDirecteur();
        }
    }

    function CtlRedirigerVers($loginEmploye,$mdpEmploye){ // téléporte à une page différente selon le rôle de l'employe
        $categorie = getCategorie($loginEmploye,$mdpEmploye);
        if ($categorie != null){
            return $categorie->categorie;
        }
        else{
            return "Acceuil";
        }
    }

    function CtlErreur($erreur,$page){
        switch ($page) {
            case 'Directeur':
                afficherErreurDirecteur($erreur);
                break;
            
            default:
                afficherErreur($erreur);
                break;
        }
    }

    // ------------------------ //
    // --        Agent       -- //
    // ------------------------ //

    function CtlAgentRechercheId($nom,$naissance){
        if(!empty($nom) && !empty($naissance)){
            afficherAgentRechercheId(getIdClient($nom,$naissance));
        }
        else{
            afficherEmptyErrorAgent();
        }
    }

    function CtlAgentModifierInfoClient($requete){
        modifierInfoClient($requete);
        afficherValidationModificationAgent();
    }

    function CtlAgentSyntheseClient($id){
        if(!empty($id)){
            $synthese = getSynthese($id);
            afficherSynthese($synthese, $synthese[0][0]->numEmploye,true);
        }
        else{
            afficherEmptyErrorAgent();
        } 
    }

    function CtlAgentCompteClient($id){
        if(!empty($id)){
            afficherCompteClient(getCompteClient($id));
        }
        else{
            afficherEmptyErrorAgent();
        }
    }

    function CtlAgentFaireDepot($id,$nomCompte,$somme){
        if (!empty($nomCompte) && !empty($somme)){
            modifierSoldeClient($id,$nomCompte,getSoldeCompteClient($id,$nomCompte) + $somme);
            afficherValidationModificationAgent();

            MiseAjourDepot($id,$nomCompte,$somme);  // Enregistrer le depot
        }
        else{
            afficherEmptyErrorAgent();
        }
    }

    function CtlAgentFaireRetrait($id,$nomCompte,$somme){
        if (!empty($nomCompte) && !empty($somme)){

            $newSolde = getSoldeCompteClient($id,$nomCompte) - $somme;

            if (0 - getPlafondCompteClient($id,$nomCompte) <= $newSolde){

                modifierSoldeClient($id,$nomCompte,$newSolde);
                afficherValidationModificationAgent();

                MiseAjourRetrait($id,$nomCompte,$somme);   // enregistrer le retrait


            }
            else {
                afficherErrorDecouvert();
            }
        }
        else{
            afficherEmptyErrorAgent();
        }
    }

    function CtlAgentCalendrierMois($mois,$annee,$numEmp){
        $categorie = getCategorieWithId($numEmp);

        if ($categorie == null){
            afficherEmptyErrorAgent();
        }
        else if ($categorie->categorie == 'Conseiller'){
            afficherCalendrierMois($mois,$annee,$numEmp,true);
        }
        else{
            afficherErrorIdAgent();
        } 
    }

    function CtlAgentCalendrierJour($jour,$mois,$annee,$numEmp){
        afficherCalendrierJour(getHeureRDV($annee.'/'.$mois.'/'.$jour,$numEmp),$numEmp,$jour,$mois,$annee,true);
    }

    function CtlSyntheseRDV($numRdv,$jour,$mois,$annee){
        $rdv = getRDV($numRdv);
        afficherSyntheseRDV($rdv,getHeureRDV($rdv->dateRdv,$rdv->numEmploye),$jour,$mois,$annee,getSynthese($rdv->numclient),getPieces(getRDV($numRdv)->libelleMotif));
    }

    function CtlFormPriseRDV($numEmp,$jour,$mois,$annee){
        afficherFormPriseDeRDV(getHeureRDV($annee.'/'.$mois.'/'.$jour,$numEmp),$numEmp,$jour,$mois,$annee,getMotifs());
    }

    function CtlPrendreRDV($date,$heure,$motif,$idClient,$idEmp){
        if (getIfRDVExiste($date,$heure,$idEmp) == null){
            addRDV($date,$heure,$motif,$idClient,$idEmp);
            afficherValidationRDV(getPieces($motif));
        }
        else {
            afficherErrorHoraireNonDisponible();
        }
    }


    // ------------------------ //
    // --     Conseiller     -- //
    // ------------------------ //

    function CtlEmptyErrorConseiller(){
        afficherEmptyErrorConseiller();
    }

    function CtlConseillerRechercheId($nom,$naissance){
        if(!empty($nom) && !empty($naissance)){
            afficherConseillerRechercheId(getIdClient($nom,$naissance));
        }
        else{
            afficherEmptyErrorConseiller();        
        }
    }

    function CtlAddNewClient($nom,$prenom,$adresse,$mail,$numTel,$situation,$date,$numEmploye){
        if (!empty($nom) && !empty($prenom) && !empty($adresse) && !empty($mail) && !empty($numTel) && !empty($situation) && !empty($date) && !empty($numEmploye)){
            addNewClient($nom,$prenom,$adresse,$mail,$numTel,$situation,$date,$numEmploye);
            afficherValidationConseiller();
        }
        else{
            afficherEmptyErrorConseiller();
        }
    }

    function CtlAddNewContratClient($idClient,$nomContrat,$dateOuv,$tarif){
        if(!empty($idClient) && !empty($nomContrat) && !empty($dateOuv) && !empty($tarif)){
            addNewContratClient($idClient,$nomContrat,$dateOuv,$tarif);
            afficherValidationConseiller();
        }
        else{
            afficherEmptyErrorConseiller();
        }
    }

    function CtlAddNewCompteClient($idClient,$nomCompte,$dateOuv,$solde,$montantDecouvert){
        if(!empty($idClient) && !empty($nomCompte) && !empty($dateOuv) && !empty($montantDecouvert)){
            addNewCompteClient($idClient,$nomCompte,$dateOuv,$solde,$montantDecouvert);
            afficherValidationConseiller();
        }
        else{
            afficherEmptyErrorConseiller();
        }
    }

    function CtlChangerDecouvert($idClient,$nomCompte,$newDecouvert){
        if (!empty($idClient) && !empty($nomCompte) && !empty($newDecouvert)){
            modifierDecouvert($idClient,$nomCompte,$newDecouvert);
            afficherValidationConseiller();
        }
        else{
            afficherEmptyErrorConseiller();
        }
    }

    function CtlFormResiliationContrat($idClient){
        if (!empty($idClient)){
            afficherResiliationContrat(getContratClient($idClient));
        }
        else {
            afficherEmptyErrorConseiller();
        }
    }

    function CtlFormResiliationCompte($idClient){
        if (!empty($idClient)){
            afficherResiliationCompte(getCompteClient($idClient));
        }
        else {
            afficherEmptyErrorConseiller();
        }
    }

    function CtlResilierContrat($idClient,$listeContrat){
        deleteContratClient($idClient,$listeContrat);
        afficherValidationResiliation('contrat');
    }

    function CtlResilierCompte($idClient,$listeCompte){
        deleteCompteClient($idClient,$listeCompte);
        afficherValidationResiliation('compte');
    }

    function CtlConseillerCalendrierMois($mois,$annee,$numEmp){
        $categorie = getCategorieWithId($numEmp);

        if ($categorie == null){
            afficherEmptyErrorConseiller();
        }
        else if ($categorie->categorie == 'Conseiller'){
            afficherCalendrierMoisConseiller($mois,$annee,$numEmp,true);
        }
        else{
            afficherErrorIdConseiller();
        }    
    }

    function CtlConseillerCalendrierJour($jour,$mois,$annee,$numEmp){
        afficherCalendrierJourConseiller(getHeureRDV($annee.'/'.$mois.'/'.$jour,$numEmp),$numEmp,$jour,$mois,$annee,true);
    }

    function CtlSyntheseRDVConseiller($numRdv,$jour,$mois,$annee){
        $rdv = getRDV($numRdv);
        afficherSyntheseRDVConseiller($rdv,getHeureRDV($rdv->dateRdv,$rdv->numEmploye),$jour,$mois,$annee,getSynthese($rdv->numclient),getPieces(getRDV($numRdv)->libelleMotif));
    }
    function CtlFormBloquerHoraire($numEmp,$jour,$mois,$annee){
        afficherFormBloquerHoraire(getHeureRDV($annee.'/'.$mois.'/'.$jour,$numEmp),$numEmp,$jour,$mois,$annee,getMotifs());
    }
    function ctlBloquerHoraire($date,$heure,$idEmp){
        if (getIfRDVExiste($date,$heure,$idEmp) == null){
            bloquerHoraire($date,$heure,$idEmp);
            afficherBlocageHoraire();
        }
        else {
            afficherErrorHoraireNonDisponibleConseiller();
        }
    }
    

    // ------------------------ //
    // --     DIRECTEUR      -- //
    // ------------------------ //


    function CtlCreerEmploye($nom,$loginEmploye,$mdpEmploye,$categorie){
        if ($categorie == "Directeur" || $categorie == "directeur"){
            afficherErreurCreationDirecteur();
        }
        else{
            CreationEmploye($nom,$loginEmploye,$mdpEmploye,$categorie);
            afficherNouvelEmploye($nom,$categorie);
    

        }
       
         
    }

    function CtlModifieEmploye($nomEmp,$ancienlog,$newLogin,$newMdp){   
        ModifieEmploye($ancienlog,$newLogin,$newMdp);
        afficherModifEmploye($nomEmp);
    }

    function CtlCreerContrat($typecontrat0,$typecontrat){
        CreerContrat($typecontrat0,$typecontrat);
        
        afficherContrat($typecontrat0);
    }

    function  CtlModifieContrat($anciencontrat0,$anciencontrat,$newcontrat0,$newcontrat){
        ModifieContrat($anciencontrat0,$anciencontrat,$newcontrat0,$newcontrat);
       
        afficherModifContrat($anciencontrat0,$newcontrat0);
        MiseAjourCompteContratBesoinde($anciencontrat,$newcontrat); // MAJ du nom du nouveau contrat dans a besoin de
    }

    function CtlSupprimerContrat($nomcontrat0,$nomcontrat){
        SupprimerContrat($nomcontrat0,$nomcontrat);
        afficherSupprContrat($nomcontrat0);
        SupprimeCompteContratBesoinde($nomcontrat);  // quand je supprime un compte/contrat on ne peut plus l'associer à des pieces 

    }

    function CtlCreerCompte($typecompte0,$typecompte){  // ok
        CreerCompte($typecompte0, $typecompte);
        
        afficherCompte($typecompte0);
    }
    function  CtlModifieCompte( $anciencompte0,$anciencompte,$newcompte0,$newcompte){ // OK
        ModifieCompte($anciencompte0,$anciencompte,$newcompte0,$newcompte);
        
        afficherModifCompte($anciencompte0,$newcompte0);
        MiseAjourCompteContratBesoinde($anciencompte,$newcompte); // MAJ du nom du nouveau compte dans a besoin de

    }
    function CtlSupprimerCompte($nomcompte0,$nomcompte){  // OK
        SupprimerCompte($nomcompte0,$nomcompte);                             // les CtlDirecteur à la fin des fonctions pour contre balancer l'effet de remove, qui m'efface toute la page d'accueil, connexion au service administrateur
        afficherSupprCompte($nomcompte0);
        SupprimeCompteContratBesoinde($nomcompte);    // quand je supprime un compte/contrat on ne peut plus l'associer à des pieces 

        
    }





    function CtlCreerPiece($contrat_compteAssocié,$piece){    
        $resultat = CherchePresencePiece($piece);
        if($resultat == null){ // Aucune piece de ce nom n'est située dans la table Piece
            InserePiece($piece);  // on l'insere dans la liste des pieces 
        }

        CreerPiece($contrat_compteAssocié,$piece);  // insertion dans a_besoin_de
        afficherCreationPiece($contrat_compteAssocié,$piece);
    }

    

    function  CtlModifPiece($contrat_compte,$anciennepiece,$newpiece){
        ModifPiece($contrat_compte,$anciennepiece,$newpiece);
       
        afficherModifPiece($contrat_compte,$anciennepiece,$newpiece);
    }

    function CtlSupprimePiece($contrat_comptes,$pieceSupprime){
        SupprimePiece($contrat_comptes,$pieceSupprime);
        
        afficherSupprPiece($contrat_comptes,$pieceSupprime);
    }

    // fieldset stats

    function CtlContratsSouscrits($date1,$date2,$date00,$date01){
        if ($date1 < $date2){
            $ligne = ContratsSouscrits1($date00,$date01);
            $nbContrats = $ligne->{"Nombres de contrats souscrits"} ;

        }
        else{
            $ligne = ContratsSouscrits2($date01,$date00); // date2 < date1
            $nbContrats = $ligne->{"Nombres de contrats souscrits"} ;

        }
        
        afficherContratsSouscrits($date00,$date01,$nbContrats);
    }

    function CtlRdvPris($date1,$date2,$date00,$date01){
        if ($date1 < $date2){
            $ligne = RdvPris1($date00,$date01);
            $nbRdv = $ligne->{"Nombres de RDV pris"} ;

        }
        else{
            $ligne = RdvPris2($date01,$date00); // date2 < date1
            $nbRdv = $ligne->{"Nombres de RDV pris"} ;

        }
        
        afficherRdvPris($date00,$date01,$nbRdv);

    }

    function CtlSoldeCli($date){
        $ligne = SoldeCli($date);
        $solde = $ligne->{"Solde des clients"};
        
        afficherSoldeCli($date,$solde);
    }

    function CtlNbClients($date1){
        $ligne = NbClients($date1);
        $NbCli = $ligne->{"Nombre de clients"};
        
        afficherNbClients($date1,$NbCli);
    }