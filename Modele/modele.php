<?php //intéractions avec la BD

    require_once('connect.php');

    function getConnect(){
        $connexion = new PDO('mysql:host='.SERVEUR.';dbname='.BDD,USER,PASSWORD) ;
        $connexion -> setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        $connexion -> query('SET NAMES UTF8');
        return $connexion;
    } 

    function getCategorie($loginEmploye,$mdpEmploye){

        $connexion = getConnect();

        $requete='Select categorie from Employe where login="'.$loginEmploye.'" and motDePasse="'.$mdpEmploye.'"';
        
        $resultat=$connexion->query($requete);
        $resultat->setFetchMode(PDO::FETCH_OBJ);
        $categorie = $resultat->fetch(); 
        //fetch() renvoie la premiere ligne du résultat ici le resultat ne comporte qu'une ligne donc cela ne pose pas de problème
                                        
        $resultat->closeCursor();
        return $categorie;
    }

    function getCategorieWithId($idEmp){
        $connexion = getConnect();
        $requete="SELECT categorie from Employe where numEmploye='$idEmp'";
        $resultat=$connexion->query($requete);
        $resultat->setFetchMode(PDO::FETCH_OBJ);
        $categorie = $resultat->fetch(); 
        $resultat->closeCursor();
        return $categorie;
    }


    // ------------------------ //
    // --        Agent       -- //
    // ------------------------ //


    function getIdClient($nom,$naissance){
        $connexion = getConnect();
        $requete = 'Select numClient,nom,prenom from Client where nom="'.$nom.'" and dateNaissance="'.$naissance.'"';   
        $resultat = $connexion->query($requete);
        $resultat->setFetchMode(PDO::FETCH_OBJ);
        $data = $resultat->fetchAll(); 
        $resultat->closeCursor();
        return $data;
    }

    function modifierInfoClient($requete){
        // ici on va créer la requête directement dans le main car on doit accéder au $post

        $connexion = getConnect();
        $resultat = $connexion->query($requete);    
        $resultat->closeCursor();
    }

    function getSynthese($id){
        $connexion = getConnect();

        //SELECT * FROM `client` natural join `contratclient` natural join `compteClient` where numClient = 1
        // cette ligne pourrait être envisagée mais présente plus de problèmes que d'avantage (essayer sur une personne possedant au moins 2 compte et contrat)
        $requeteClient = 'select * from Client where numclient='.$id;
        $requeteContrat = 'select * from ContratClient where numclient='.$id;
        $requeteCompte = 'select * from CompteClient where numclient='.$id;
        $listeRequete = array($requeteClient, $requeteContrat, $requeteCompte);

        $listeData = array();
        foreach($listeRequete as $requete){ // on recupère les données pour chaque requete de la liste

            $resultat = $connexion->query($requete);
            $resultat->setFetchMode(PDO::FETCH_OBJ);
            array_push($listeData, $resultat->fetchAll());
        }
        $resultat->closeCursor();
        return $listeData;
    }

    function getNomConseiller($numEmploye){
        $connexion = getConnect();
        $requeteConseiller = 'select nom from employe where numEmploye='.$numEmploye; // pour afficher le nom du conseiller
        $resultat = $connexion->query($requeteConseiller);
        $resultat->setFetchMode(PDO::FETCH_OBJ);
        $nomConseiller = $resultat->fetch()->nom;
        $resultat->closeCursor();
        return $nomConseiller;
    }

    function getCompteClient($id){
        $connexion = getConnect();
        $requete = 'select * from CompteClient where numclient='.$id;
        $resultat = $connexion->query($requete);
        $resultat->setFetchMode(PDO::FETCH_OBJ);
        $listeCompte = $resultat->fetchAll();
        $resultat->closeCursor();
        return $listeCompte;
    }

    function getSoldeCompteClient($id,$nomCompte){
        $connexion = getConnect();
        $requete = 'select solde from CompteClient where numclient='.$id.' and nomCompte="'.$nomCompte.'"';
        $resultat = $connexion->query($requete);
        $resultat->setFetchMode(PDO::FETCH_OBJ);
        $solde = $resultat->fetch()->solde;
        $resultat->closeCursor();
        return $solde;
    }

    function getPlafondCompteClient($id,$nomCompte){
        $connexion = getConnect();
        $requete = 'select montantDecouvert from CompteClient where numclient='.$id.' and nomCompte="'.$nomCompte.'"';
        $resultat = $connexion->query($requete);
        $resultat->setFetchMode(PDO::FETCH_OBJ);
        $plafond = $resultat->fetch()->montantDecouvert;
        $resultat->closeCursor();
        return $plafond;
    }

    function modifierSoldeClient($id,$nomCompte,$newSolde){
        $connexion = getConnect();
        $requete = 'UPDATE compteClient SET solde = '.$newSolde.' where numClient='.$id.' and nomCompte="'.$nomCompte.'"';
        $resultat = $connexion->query($requete);
        $resultat->closeCursor();
    }


    function MiseAjourDepot($id,$nomCompte,$somme){
        $connexion = getConnect();
        $requete = "insert into Operation values (0,'$somme','dépôt','$nomCompte','$id')";
        $resultat = $connexion->query($requete);
        $resultat->closeCursor();

    }

    function MiseAjourRetrait($id,$nomCompte,$somme){
        $connexion = getConnect();
        $requete = "insert into Operation values (0,'$somme','retrait','$nomCompte','$id')";
        $resultat = $connexion->query($requete);
        $resultat->closeCursor();

    }

    function getHeureRDV($date,$numEmp){
        $connexion = getConnect();
        $requete = "SELECT numRdv,heureRdv,numclient FROM rdv WHERE dateRdv='$date' and numEmploye=$numEmp";
        $resultat = $connexion->query($requete);
        $resultat->setFetchMode(PDO::FETCH_OBJ);
        $listeRDV = $resultat->fetchAll();
        $resultat->closeCursor();
        return $listeRDV;
    }

    function getRDV($numRdv){
        $connexion = getConnect();
        $requete = "SELECT * FROM rdv WHERE numRdv='$numRdv'";
        $resultat = $connexion->query($requete);
        $resultat->setFetchMode(PDO::FETCH_OBJ);
        $RDV = $resultat->fetch();
        $resultat->closeCursor();
        return $RDV;
    }

    function getMotifs(){
        $connexion = getConnect();
        $requete = 'SELECT * FROM motif';
        $resultat = $connexion->query($requete);
        $resultat->setFetchMode(PDO::FETCH_OBJ);
        $listeMotif = $resultat->fetchAll();
        $resultat->closeCursor();
        return $listeMotif;
    }

    function addRDV($date,$heure,$motif,$idClient,$idEmp){
        $connexion = getConnect();
        $requete = "INSERT into rdv values(0,'$date','$heure','$motif','$idEmp','$idClient')";
        $resultat = $connexion->query($requete);
        $resultat->closeCursor();
    }

    function getIfRDVExiste($date,$heure,$idEmp){
        $connexion = getConnect();
        $requete = "SELECT * from rdv where dateRdv='$date' and heureRdv='$heure' and numEmploye='$idEmp'";
        $resultat = $connexion->query($requete);
        $resultat->setFetchMode(PDO::FETCH_OBJ);
        $rdv = $resultat->fetch();
        $resultat->closeCursor();
        return $rdv;
    }

    function getPieces($motif){
        $connexion = getConnect();
        $requete = 'SELECT * FROM a_besoin_de where libelleMotif="'.$motif.'"';
        $resultat = $connexion->query($requete);
        $resultat->setFetchMode(PDO::FETCH_OBJ);
        $listeMotif = $resultat->fetchAll();
        $resultat->closeCursor();
        return $listeMotif;
    }



    // ------------------------ //
    // --     Conseiller     -- //
    // ------------------------ //

    function addNewClient($nom,$prenom,$adresse,$mail,$numTel,$situation,$date,$numEmploye){
        $connexion = getConnect();
        $requete="INSERT INTO client VALUES(0, '$nom', '$prenom','$adresse','$mail','$numTel','$situation','$date',$numEmploye)" ;
        $resultat=$connexion->query($requete); 
		$resultat->closeCursor();
    }

    function addNewContratClient($idClient,$nomContrat,$dateOuv,$tarif){
        $connexion = getConnect();
        $requetecontrat="INSERT INTO contratclient VALUES ('$idClient','$nomContrat','$dateOuv','$tarif')";
		$resultat=$connexion->query($requetecontrat);
		$resultat->closeCursor();
    }
    
    function addNewCompteClient($idClient,$nomCompte,$dateOuv,$solde,$montantDecouvert){
        $connexion = getConnect();
        $requetecompte="INSERT INTO compteclient VALUES ('$idClient','$nomCompte','$dateOuv','$solde','$montantDecouvert')";
		$resultat=$connexion->query($requetecompte);
		$resultat->closeCursor();
    }

    function modifierDecouvert($idClient,$nomCompte,$newDecouvert){
        $connexion = getConnect();
        $requete="UPDATE compteclient SET montantDecouvert='$newDecouvert' WHERE numclient ='$idClient' and nomCompte = '$nomCompte'";
		$resultat=$connexion->query($requete);
		$resultat->closeCursor();
    }

    function getContratClient($idClient){
        $connexion = getConnect();
        $requete="SELECT * FROM contratclient WHERE numclient=$idClient";
		$resultat=$connexion->query($requete);
        $resultat->setFetchMode(PDO::FETCH_OBJ);
        $listeContrat = $resultat->fetchAll();
        $resultat->closeCursor();
        return $listeContrat;
    }

    function deleteCompteClient($idClient,$listeCompte){
        $connexion = getConnect();
        foreach ($listeCompte as $compte){
            $requete="DELETE FROM compteclient WHERE nomCompte= '$compte' and numclient = '$idClient'";
            $resultat=$connexion->query($requete);
            $resultat->closeCursor();
        }
    }

    function deleteContratClient($idClient,$listeContrat){
        $connexion = getConnect();
        foreach ($listeContrat as $contrat){
            $requete="DELETE FROM contratclient WHERE nomContrat= '$contrat' and numclient = '$idClient'";
            $resultat=$connexion->query($requete);
            $resultat->closeCursor();
        }
    }

    function bloquerHoraire($date,$heure,$idEmp){
        $connexion = getConnect();
        $requete = "INSERT into rdv values(0,'$date','$heure','Formation','$idEmp',1)";
        $resultat=$connexion->query($requete);
        $resultat->closeCursor();
    }

    // ------------------------ //
    // -- REQUETES DIRECTEUR -- //
    // ------------------------ //

    // fieldset employés

    function CreationEmploye($nom,$loginEmploye,$mdpEmploye,$categorie){
        $connexion= getConnect();
        $requete = "insert into Employe (nom,login,motDePasse,categorie)  values ('".$nom."','".$loginEmploye."','".$mdpEmploye."','".$categorie."')";
        $resultat=$connexion->query($requete);
        $resultat->closeCursor();
    }

    function ModifieEmploye($ancienlog,$newlog,$newmdp){
        $connexion = getConnect();
        $requete = "Update Employe set login='".$newlog."', motDePasse='".$newmdp."' where login='".$ancienlog."'";
        $resultat=$connexion->query($requete);
        $resultat->closeCursor();
    }

    // fieldset contrats/comptes 

    function CreerContrat($typecontrat0,$typecontrat){   // POur un contrat donné, on a le même motif 
        $connexion=getConnect();
        $requete = "insert into contrat values ('".$typecontrat0."')";   // insert dans contrat
        $resultat=$connexion->query($requete);
        $resultat->closeCursor();

        $requete = "insert into Motif values ('".$typecontrat."')";   // insert dans motif    A voir aussi le problème, si pour "Ouverture compte".typecontrat
        $resultat=$connexion->query($requete);
        $resultat->closeCursor();
    }

    function  ModifieContrat($anciencontrat0,$anciencontrat,$newcontrat0,$newcontrat){
        $connexion = getConnect();
        $requete = "Update contrat set nomContrat='".$newcontrat0."' where nomContrat='".$anciencontrat0."'";  // Modifie dans contrat 
        $resultat=$connexion->query($requete);
        $resultat->closeCursor();

        $requete = "Update Motif set libelleMotif='".$newcontrat."' where libelleMotif='".$anciencontrat."'"; // Modifie dans motif
        $resultat=$connexion->query($requete);
        $resultat->closeCursor();
    }

    function SupprimerContrat($nomcontrat0,$nomcontrat){
        $connexion= getConnect();
        $requete="delete from contrat where nomContrat='".$nomcontrat0."'";  // delete de contrat
        $resultat=$connexion->query($requete);
        $resultat->closeCursor();

        $requete="delete from Motif where libelleMotif='".$nomcontrat."'";  // on ne peut plus prendre de rdv pour ce motif 
        $resultat=$connexion->query($requete);
        $resultat->closeCursor();
    }

    function CreerCompte($typecompte0, $typecompte){
        $connexion = getConnect();
        $requete = "insert into Compte values ('".$typecompte0."')";  // insert dans compte
        $resultat=$connexion->query($requete);
        $resultat->closeCursor();

        $requete = "insert into Motif values ('".$typecompte."')"; 
        $resultat=$connexion->query($requete);
        $resultat->closeCursor();
    }

    function ModifieCompte($anciencompte0,$anciencompte,$newcompte0,$newcompte){
        $connexion=getConnect();
        $requete = "Update Compte set nomCompte='".$newcompte0."' where nomCompte='".$anciencompte0."'";  // Modifie dans compte
        $resultat=$connexion->query($requete);
        $resultat->closeCursor();

        $requete = "Update Motif set libelleMotif='".$newcompte."' where libelleMotif='".$anciencompte."'";  // MOdifie dans motif egalement 
        $resultat=$connexion->query($requete);
        $resultat->closeCursor();
    }

    function SupprimerCompte($nomcompte0,$nomcompte){
        $connexion = getConnect();
        $requete="delete from Compte where nomCompte='".$nomcompte0."'";
        $resultat=$connexion->query($requete);
        $resultat->closeCursor();

        $requete="delete from Motif where libelleMotif='".$nomcompte."'";
        $resultat=$connexion->query($requete);
        $resultat->closeCursor();
    }

    // fieldset piece contrat et compte

    function CherchePresencePiece($piece){
        $connexion = getConnect();
        $requete = "select nomPiece from Piece where nomPiece='".$piece."'";
        $resultat = $connexion->query($requete);
        $resultat->setFetchMode(PDO::FETCH_OBJ);
        $Piece = $resultat->fetchAll();
        $resultat->closeCursor();
        return $Piece;    
    }

    function InserePiece($pieceDemande){
        $connexion = getConnect();
        $requete = "insert into Piece values ('".$pieceDemande."')";  // Probleme avec les caractères spéciaux apperemment, l'exemple avec carte d'identité comme piece ne passe pas  
        $resultat=$connexion->query($requete);
        $resultat->closeCursor();
    }
    
    function CreerPiece($contrat_compteAssocié,$piece){
        // de base , le contrat associé ou motif est dejà inseré au moment de la creation du compte/contrat, puisque chaque compte ou contrat est un motif 
        $connexion = getConnect();
        $requete = "insert into a_besoin_de values ('".$contrat_compteAssocié."','".$piece."')";
        $resultat=$connexion->query($requete);
        $resultat->closeCursor();
    }



    function ModifPiece($contrat_compte,$anciennepiece,$newpiece){  
        $connexion=getConnect();
        $requete = "Update a_besoin_de set nomPiece='".$newpiece."' where libelleMotif='".$contrat_compte."' and nomPiece='".$anciennepiece."'";  
        $resultat=$connexion->query($requete);
        $resultat->closeCursor();

    }

    function SupprimePiece($contrat_comptes,$pieceSupprime){  // pieces à supprimer , à entrer 1 à 1 

        $connexion = getConnect();
        $requete = "delete from a_besoin_de where  nomPiece='".$pieceSupprime."' and libelleMotif='".$contrat_comptes."'";
        $resultat = $connexion->query($requete);
        $resultat->closeCursor();
    }

    function SupprimeCompteContratBesoinde($motif){
        $connexion = getConnect();
        $requete = "delete from a_besoin_de where  libelleMotif='".$motif."'";
        $resultat = $connexion->query($requete);
        $resultat->closeCursor();
    }

    function MiseAjourCompteContratBesoinde($ancien,$nouveau){
        $connexion=getConnect();
        $requete = "Update a_besoin_de set libelleMotif='".$nouveau."' where libelleMotif='".$ancien."'";  
        $resultat=$connexion->query($requete);
        $resultat->closeCursor();
    }

    // fieldset stats

    function ContratsSouscrits1($date1,$date2){
        $connexion = getConnect();
        $requete = 'select count(dateOuvertureContrat) as "Nombres de contrats souscrits" from ContratClient 
            where dateOuvertureContrat >= "'.$date1.'" and dateOuvertureContrat <= "'.$date2.'"';
        $resultat = $connexion->query($requete);
        $resultat->setFetchMode(PDO::FETCH_OBJ);
        $ligne = $resultat->fetch();
        $resultat->closeCursor();
        return $ligne;
    }


    function ContratsSouscrits2($date1,$date2){
        $connexion = getConnect();
        $requete = 'select count(dateOuvertureContrat) as "Nombres de contrats souscrits" from ContratClient 
            where dateOuvertureContrat >= "'.$date1.'" and dateOuvertureContrat <= "'.$date2.'"';
        $resultat = $connexion->query($requete);
        $resultat->setFetchMode(PDO::FETCH_OBJ);
        $ligne = $resultat->fetch();
        $resultat->closeCursor();
        return $ligne;

    }

    function RdvPris1($date1,$date2){
        $connexion = getConnect();
        $requete = 'select count(dateRdv) as "Nombres de RDV pris" from rdv 
            where dateRdv >= "'.$date1.'" and dateRdv <= "'.$date2.'"';
        $resultat = $connexion->query($requete);
        $resultat->setFetchMode(PDO::FETCH_OBJ);
        $ligne = $resultat->fetch();
        $resultat->closeCursor();
        return $ligne;
    }

    function RdvPris2($date1,$date2){
        $connexion = getConnect();
        $requete = 'select count(dateRdv) as "Nombres de RDV pris" from rdv 
            where dateRdv >= "'.$date1.'" and dateRdv <= "'.$date2.'"';
        $resultat = $connexion->query($requete);
        $resultat->setFetchMode(PDO::FETCH_OBJ);
        $ligne = $resultat->fetch();
        $resultat->closeCursor();
        return $ligne;
    }

    function SoldeCli($date){
        $connexion = getConnect();
        $requete = 'select sum(solde) as "Solde des clients" from CompteClient where
            dateOuverture <= "'.$date.'"';
        $resultat = $connexion->query($requete);
        $resultat->setFetchMode(PDO::FETCH_OBJ);
        $ligne = $resultat->fetch();
        $resultat->closeCursor();
        return $ligne;
    }

    function NbClients($date){
        $connexion = getConnect();
        $requete = 'select count(*) as "Nombre de clients" from CompteClient where
            dateOuverture <= "'.$date.'"';
        $resultat = $connexion->query($requete);
        $resultat->setFetchMode(PDO::FETCH_OBJ);
        $ligne = $resultat->fetch();
        $resultat->closeCursor();
        return $ligne;
    }