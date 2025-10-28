function elmt(id){
    return document.getElementById(id);
}

function choix(){
    if (elmt('e') != null){
        elmt('e').remove();
    }
    var contenuJs = '';
    
    var radioNewEmploye = elmt('nouveau');
    var radioModifEmp = elmt('modifier'); // 1er fieldset fin
    var radioNewContrat = elmt('nouveau_contrat');
    var radioModifContrat = elmt('modif_contrat');
    var radioSuppContrat = elmt('supprime_contrat');
    var radioNewCompte = elmt('nouveau_compte');
    var radioModifCompte = elmt('modif_compte');
    var radioSuppCompte = elmt('supprime_compte'); // 2eme fieldset fin
    var radioNewPieceCont = elmt('nouvelle_piece_contrat');
    var radioModifPieceCont = elmt('modif_piece_contrat');
    var radioSuppPieceCont = elmt('supprime_piece_contrat');
    var radioStats = elmt('Visualiser'); // dernier fieldset
    var noeud = document.createElement('div'); 
    noeud.id='e';

    if (radioNewEmploye.checked){       // Penser aux required pour les différents champs 
        radioNewEmploye.parentNode.after(noeud);

        contenuJs += '<form id="f1" method="post"><fieldset>';
        contenuJs += '<p>Nom : <input type="text" name="nom" required></p>';
        contenuJs += '<p>login : <input type="text" name="log" required></p><p>Mot de passe : <input type="text" name="mdp" required></p>';
        contenuJs += '<p>Categorie : <input type="text" name="cat" required></p>';
        contenuJs += '<p><input type="submit" value="Valider" name="valide1"> <input type="reset" value="Effacer"></p>';
        contenuJs += '</fieldset></form>';
    }
    else if (radioModifEmp.checked){
        radioModifEmp.parentNode.after(noeud);

        contenuJs += '<form id="f2" method="post"><fieldset><p>Nom de l\'employé : <input type="text" name="nomEmp" required></p>';
        contenuJs += '<p>Ancien login : <input type="text" name="ancienlog" required></p><p>Nouveau login : <input type="text" name="newlog" required></p><p>Nouveau mot de passe : <input type="text" name="mdp" required ></p>';
        contenuJs += '<p><input type="submit" value="Valider" name="valide2"> <input type="reset" value="Effacer"></p>';
        contenuJs += '</fieldset></form>';

    }
    else if (radioNewContrat.checked){
        radioNewContrat.parentNode.after(noeud);

        contenuJs += '<form id="f3" method="post"><fieldset>';
        contenuJs += '<p>Type du contrat : <input type="text" name="contrat1" required></p>';
        contenuJs += '<p><input type="submit" value="Créer" name="creationcontrat"> <input type="reset" value="Effacer"></p>';
        contenuJs += '</fieldset></form>';

    }
    else if (radioModifContrat.checked){     
        radioModifContrat.parentNode.after(noeud);

        contenuJs += '<form id="f4" method="post"><fieldset>';
        contenuJs += '<p>Libellé de l\'ancien contrat  : <input type="text" name="ancien_contrat" required></p><p>Libellé du nouveau contrat : <input type="text" name="newcontrat" required></p>';
        contenuJs += '<p><input type="submit" value="Modifier" name="modifcontrat"> <input type="reset" value="Effacer"></p>';
        contenuJs += '</fieldset></form>';

    }

    else if (radioSuppContrat.checked){
        radioSuppContrat.parentNode.after(noeud);

        contenuJs += '<form id="f5" method="post"><fieldset>';
        contenuJs += '<p>Nom du contrat : <input type="text" name="contratsupp" required></p>';
        contenuJs += '<p><input type="submit" value="Supprimer" name="supprimecontrat"> <input type="reset" value="Effacer"></p>';
        contenuJs += '</fieldset></form>';

       

    }
    else if (radioNewCompte.checked){
        radioNewCompte.parentNode.after(noeud);

        contenuJs += '<form id="f6" method="post"><fieldset>';
        contenuJs += '<p>Type du compte : <input type="text" name="compte1" required></p>'; // attention aux name des inputs, et ceux des submit
        contenuJs += '<p><input type="submit" value="Valider" name="creationcompte"> <input type="reset" value="Effacer"></p>';
        contenuJs += '</fieldset></form>';

    }
    else if (radioModifCompte.checked){
        radioModifCompte.parentNode.after(noeud);

        contenuJs += '<form id="f7" method="post"><fieldset>';
        contenuJs += '<p>Libellé de l\'ancien compte  : <input type="text" name="ancien_compte" required></p><p>Libellé du nouveau compte : <input type="text" name="newcompte" required></p>';
        contenuJs += '<p><input type="submit" value="Modifier" name="modifcompte"> <input type="reset" value="Effacer"></p>';
        contenuJs += '</fieldset></form>';

    }
    else if (radioSuppCompte.checked){
        radioSuppCompte.parentNode.after(noeud);

        contenuJs += '<form id="f8" method="post"><fieldset>';
        contenuJs += '<p>Nom du compte : <input type="text" name="comptesupp" required></p>';
        contenuJs += '<p><input type="submit" value="Supprimer" name="supprimecompte"> <input type="reset" value="Effacer"></p>';
        contenuJs += '</fieldset></form>';

    }

    // Les comptes associés sont en fait le Libellé motif de la table Motif.
    // Ensuite, on insert la piece dans la table piece
    // Et enfin on insert les 2 infos dans la table a_besoin_de : 
    else if (radioNewPieceCont.checked){        
        radioNewPieceCont.parentNode.after(noeud); // contrat et compte avec piece     

        contenuJs += '<form id="f9" method="post"><fieldset>';
        contenuJs += '<p>Contrat ou Compte associé/Motif : <input type="text" name="contrat_compte_piece" required></p><p>Pièce : <input type="text" name="piece_contrat_compte" required></p>';
        contenuJs += '<p><input type="submit" value="Créer" name="creationpiece_contrat_compte"> <input type="reset" value="Effacer"></p>';
        contenuJs += '</fieldset></form>';

    }
    
    else if (radioModifPieceCont.checked){   //modifie piece contrat et compte                          meme nom que modif piece compte 
        radioModifPieceCont.parentNode.after(noeud);

        contenuJs += '<form id="f11" method="post"><fieldset>';
        contenuJs += '<p>Contrat ou Compte associé/Motif : <input type="text" name="contrat_compte1" required></p><p>Nom de l\'ancienne pièce : <input type="text" name="anciennePiece" required></p>';
        contenuJs += '<p>Nom de la nouvelle pièce : <input type="text" name="newPiece" required></p>';
        contenuJs += '<p><input type="submit" value="Modifier" name="modifpiece"> <input type="reset" value="Effacer"></p>';
        contenuJs += '</fieldset></form>';

    }
    else if (radioSuppPieceCont.checked){  // supprimer piece contrat  et compte                        meme nom que supprime piec e compte
        radioSuppPieceCont.parentNode.after(noeud);

        contenuJs += '<form id="f12" method="post"><fieldset>';
        contenuJs += '<p>Contrat ou Compte associé/Motif  : <input type="text" name="contrat_compte2" required></p>';        
        contenuJs += '<p>Nom de la pièce : <input type="text" name="PieceSupp" required></p>';
        contenuJs += '<p><input type="submit" value="Supprimer" name="supprimepiece"> <input type="reset" value="Effacer"></p>';
        contenuJs += '</fieldset></form>';

    }

    else if (radioStats.checked){   // Statistiques de la banque
        radioStats.parentNode.after(noeud);

        contenuJs += '<form id="f15" method="post"><fieldset>';
        contenuJs += '<p>Date1 :<input type="date" name="d1" required></p><p>Date2 :<input type="date" name="d2" required></p>';
        contenuJs += '<p><input type="submit" value="Contrats souscrits" name="contrat_souscrits">';
        contenuJs += ' <input type="submit" value="Nombre de RDV pris" name="rdv_pris"></p>';
        contenuJs += '</fieldset></form>';
        contenuJs += '<form method="post"><fieldset><p>Date : <input type="date" name="d" required></p><p><input type="submit" value="Nombre total de clients" name="nbCli">';
        contenuJs += ' <input type="submit" value="Solde total des clients" name="soldeCli"></p></fieldset></form>';
        
    }

    // Je pense que du fait qu'on a des radio, on n'effectue qu'une seule action à la fois , du coup même si les submit , ont le même nom, celà ne gene pas car à chaque test, ce n'est que ce seul bouton qui est soumis.Enfin je crois :-)
        
    document.getElementById('e').innerHTML=contenuJs;

}