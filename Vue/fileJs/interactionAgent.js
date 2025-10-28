// Interaction Agent (ouverture de formulaires si on clique sur les boutons radio)

function elmt(id) {
    return document.getElementById(id);
}

function choix(){

    if (elmt('e') != null){
        elmt('e').remove();
    }

    var radioId = elmt('retrouverId'), radioChange = elmt('changeClient'), radioSysthese = elmt('syntheseClient'), radioDR = elmt('depotRetrait'),radioPlanning = elmt('planningConseiller');

    var noeud = document.createElement('div'); 
    noeud.id = 'e';

    contenuJs = '';

    if(radioId.checked){
        radioId.parentNode.after(noeud);

        contenuJs += '<form method="post"><fieldset>';
        contenuJs += '<p><label>Nom</label>  <input type="text" name="nomClient"></p>';
        contenuJs += '<p><label for="naissanceClient">Date de Naissance</label>  <input type="date" name="naissanceClient"></p>';
        contenuJs += '<p><input type="submit" value="Recherche" name="rechercheIdClientAgent"></p>';
        contenuJs += '</fieldset></form>';
    }

    else if (radioChange.checked){
        radioChange.parentNode.after(noeud);

        contenuJs += '<form method="post"><fieldset>';
        contenuJs += '<p><label for="idClient">Identifiant Client</label>  <input type="text" name="idClient"></p>';
        contenuJs += '<p><label for="newNom">Nom</label>  <input type="text" name="newNom"></p>';
        contenuJs += '<p><label for="newPrenom">Prenom</label>  <input type="text" name="newPrenom"></p>';
        contenuJs += '<p><label for="newAdresse">Adresse</label>  <input type="text" name="newAdresse"></p>';
        contenuJs += '<p><label for="newNumTel">Numéro de Téléphone</label>  <input type="text" name="newNumTel"></p>';
        contenuJs += '<p><label for="newMail">Mail</label>  <input type="text" name="newMail"></p>';
        contenuJs += '<p><label for="newSituation">Situation Familliale</label>  <input type="text" name="newSituation"></p>';
        
        contenuJs += '<p><input type="submit" name="modifierInfoClient"></p>';
        contenuJs += '</fieldset></form>';
    }
    else if (radioSysthese.checked){
        radioSysthese.parentNode.after(noeud);

        contenuJs += '<form method="post"><fieldset>';
        contenuJs += '<p><label for="idClient">Identifiant Client</label>  <input type="text" name="idClient"></p>';
        contenuJs += '<p><input type="submit" value="Recherche" name="rechercheSynthese"></p>';
        contenuJs += '</fieldset></form>';
    }

    else if (radioDR.checked){
        radioDR.parentNode.after(noeud);

        contenuJs += '<form method="post"><fieldset>';
        contenuJs += '<p><label for="idClient">Identifiant Client</label>  <input type="text" name="idClient"></p>';
        contenuJs += '<p><input type="submit" value="Recherche" name="rechercheCompteClient"></p>';
        contenuJs += '</fieldset></form>';
    }

    else if (radioPlanning.checked){
        radioPlanning.parentNode.after(noeud);

        contenuJs += '<form method="post"><fieldset>';
        contenuJs += '<p><label for="idEmploye">Identifiant Employe</label>  <input type="text" name="idEmploye"></p>';
        contenuJs += '<p><input type="submit" name="planningConseiller"></p>';
        contenuJs += '</fieldset></form>';
    }
    
    document.getElementById('e').innerHTML = contenuJs;
}