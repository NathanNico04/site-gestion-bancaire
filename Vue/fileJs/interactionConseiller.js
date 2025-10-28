function elmt(id){
    return document.getElementById(id);
}
function choixConseiller(){
    if (elmt('e') != null){
        elmt('e').remove();
    }

    var radioAjout = elmt('NouveauClient'), radioVente = elmt('Vente'), radioOuverture = elmt('OuvertureCompte'), radioEdit = elmt('ModificationDec');
    var radioRetrouver = elmt('rechercheIdClient'),radioResiContrat = elmt('resiliationContrat'),radioResiCompte = elmt('resiliationCompte'), radioPlanning = elmt('planningConseiller');

    var noeud = document.createElement('div');
    noeud.id = 'e';

    contenuJs = '';

    if (radioRetrouver.checked){
        radioRetrouver.parentNode.after(noeud);
        contenuJs += '<form method="post"><fieldset>';
        contenuJs += '<p><label for="nomClient">Nom</label>  <input type="text" name="nomClient"></p>';
        contenuJs += '<p><label for="naissanceClient">Date de Naissance</label>  <input type="date" name="naissanceClient"></p>';
        contenuJs += '<p><input type="submit" value="Chercher" name="rechercheIdClientConseiller"></p>';
        contenuJs += '</fieldset></form>';
    }
    else if (radioAjout.checked){
        radioAjout.parentNode.after(noeud);
        contenuJs += '<form method="post"><fieldset>';
        contenuJs += '<p><label for="nom"> Nom </label><input type="text" name="nom"></p>';
        contenuJs += '<p><label for="Prenom"> Prenom </label><input type="text" name="Prenom"></p>';
        contenuJs += '<p><label for="Adresse"> Adresse </label><input type="text" name="Adresse"></p>';
        contenuJs += '<p><label for="mail"> mail </label><input type="text" name="mail"></p>';
        contenuJs += '<p><label for="numTel"> numTel </label><input type="text" name="numTel"></p>';
        contenuJs += '<p><label for="situation"> Situation </label><input type="text" name="situation"></p>';
        contenuJs += '<p><label for="naissanceClient"> Date de Naissance </label><input type="date" name="naissanceClient"></p>';
        contenuJs += '<p><label for="numEmp"> Numéro Employe </label><input type="text" name="numEmp"></p>';
        contenuJs += '<p><input type="submit" value="Ajouter Client" name="AjoutClient"></p>'
        contenuJs += '</fieldset></form>';

    }
    else if (radioVente.checked){
        radioVente.parentNode.after(noeud);
        contenuJs += '<form method="post"><fieldset>';
        contenuJs += '<p><label for="idclient"> Identifiant Client </label><input type="text" name="idclient"></p>';
        contenuJs += '<p><label for="nomContrat"> Nom contrat </label><input type="text" name="nomContrat"></p>';
        contenuJs += '<p><label for="dateOuv"> Date ouverture contrat </label><input type="date" name="dateOuv"></p>';
        contenuJs += '<p><label for="tarif"> Tarif mensuel </label><input type="text" name="tarif"></p>';
        contenuJs += '<input type="submit" value="Vendre contrat" name="AjoutContrat">'
        contenuJs += '</fieldset></form>';
    }
    else if (radioOuverture.checked){
        radioOuverture.parentNode.after(noeud);
        contenuJs += '<form method="post"><fieldset>';
        contenuJs += '<p><label for="idclient"> Identifiant Client </label><input type="text" name="idclient"></p>';
        contenuJs += '<p><label for="nomCompte"> Nom compte </label><input type="text" name="nomCompte"></p>';
        contenuJs += '<p><label for="dateOuvCompte"> Date ouverture compte </label><input type="date" name="dateOuvCompte"></p>';
        contenuJs += '<p><label for="solde"> Solde </label><input type="text" name="solde"></p>';
        contenuJs += '<p><label for="montantDecouvert"> Montant decouvert </label><input type="text" name="montantDecouvert"></p>';
        contenuJs += '<input type="submit" value="Ouvrir compte" name="AjoutCompte">'
        contenuJs += '</fieldset></form>';
    }
    else if (radioEdit.checked){
        radioEdit.parentNode.after(noeud);
        contenuJs += '<p><label for="idclient"> Identifiant Client </label><input type="text" name="idclient"></p>';
        contenuJs += '<p><label for="nomCompte"> Nom Compte</label><input type="text" name="nomCompte"></p>';
        contenuJs += '<p><label for="modifDecouvert"> Modification decouvert </label><input type="text" name="modifDecouvert"></p>';
        contenuJs += '<input type="submit" value="Modifier" name="Modifier">';
    }

    else if (radioResiContrat.checked){
        radioResiContrat.parentNode.after(noeud);
        contenuJs += '<form method="post"><fieldset>';
        contenuJs += '<p><label for="idClient"> Identifiant Client </label><input type="text" name="idClient"></p>';
        contenuJs += '<input type="submit" value="Chercher Contrat" name="deleteContrat">';
        contenuJs += '</fieldset></form>';
    }
    else if (radioResiCompte.checked){
        radioResiCompte.parentNode.after(noeud);
        contenuJs += '<form method="post"><fieldset>';
        contenuJs += '<p><label for="idClient"> Identifiant Client </label><input type="text" name="idClient"></p>';
        contenuJs += '<input type="submit" value="Chercher Compte" name="deleteCompte">';
        contenuJs += '</fieldset></form>';
    }

    else if (radioPlanning.checked){
        radioPlanning.parentNode.after(noeud);

        contenuJs += '<form method="post"><fieldset>';
        contenuJs += '<p><label for="idEmploye">Identifiant Employe</label>  <input type="text" name="idEmploye"></p>';
        contenuJs += '<p><input type="submit" name="planningConseillerAutre"></p>';
        contenuJs += '</fieldset></form>';
    }
    
    document.getElementById('e').innerHTML = contenuJs;
}