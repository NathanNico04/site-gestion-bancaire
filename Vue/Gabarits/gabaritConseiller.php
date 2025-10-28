<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <link rel="stylesheet" href="Vue/fileCSS/style.css">
        <script type="text/javascript" src="Vue/fileJs/interactionConseiller.js"></script>
        <title>Conseiller</title>
    </head>

    <body class = "degrade-diagonal">
        <header>
            <h1>
                Interface Conseiller
            </h1>
        </header>
        <div id="partieCentrale">
            <form method="post">
                <fieldset>
                    <legend>Action</legend>

                    <p><input type="radio" id="rechercheIdClient" name="choix" onchange=choixConseiller()><label for="rechercheIdClient">Retrouver l'Identifiant d'un client</label></p>				

                    <p><input type="radio" id="NouveauClient" name="choix" onchange=choixConseiller()><label for="NouveauClient">Nouveau Client</label></p>

                    <p><input type="radio" id="Vente" name="choix" onchange=choixConseiller()><label for="Vente">Vente contrat</label></p>

                    <p><input type="radio" id="OuvertureCompte" name="choix" onchange=choixConseiller()><label for="OuvertureCompte">Ouverture compte</label></p>

                    <p><input type="radio" id="ModificationDec" name="choix" onchange=choixConseiller()><label for="ModificationDec">Modification découvert</label></p>

                    <p><input type="radio" id="resiliationContrat" name="choix" onchange=choixConseiller()><label for="resiliationContrat">Résiliation Contrat</label></p>

				    <p><input type="radio" id="resiliationCompte" name="choix" onchange=choixConseiller()><label for="resiliationCompte">Résiliation Compte</label></p>

                    <p><input type="radio" id="planningConseiller" name="choix" onchange=choixConseiller()><label for="planningConseiller">Planning Conseiller</label></p>

                </fieldset>
            </form>
        </div>

        <div id="partiePhp">
            <?php echo $contenu ?>
        </div>
        </body>	
        
</html>