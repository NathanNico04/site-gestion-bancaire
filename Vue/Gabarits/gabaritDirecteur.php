<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        
        <title>Directeur</title>
        <link rel="stylesheet" href="Vue/fileCSS/style.css">

        <script type="text/javascript" src="Vue/fileJs/interactionDirecteur.js"></script>
    </head>
    
    <body class = "degrade-diagonal">
    <header><h1>Bienvenue sur la page Directeur</h1></header>
    <div id = "partieCentrale">

        <form method="POST">
            <fieldset id="id1">
                <legend>Employés</legend>
                <p>
                    <input type="radio" name="N1" id="nouveau" onchange="choix()"><label>Nouvel Employé</label>
                </p>
            <!-- insert ici le form -->
            <p>
                <input type="radio" name="N1" id="modifier" onchange="choix()"><label>Modifier les identifiants d'un employé</label>
            </p>
            </fieldset>

            <fieldset>
                <legend>Contrats et Comptes</legend>
                <p>
                    <input type="radio" name="N1" id="nouveau_contrat" onchange="choix()"><label>Créer un nouveau type de contrat</label>
                </p>
                <p>
                    <input type="radio" name="N1" id="modif_contrat" onchange="choix()"><label>Modifier un contrat</label>
                </p>
                <p>
                    <input type="radio" name="N1" id="supprime_contrat" onchange="choix()"><label>Supprimer un contrat</label>
                </p>
                <p>
                    <input type="radio" name="N1" id="nouveau_compte" onchange="choix()"><label>Créer un nouveau type de compte</label>
                </p>
                <p>
                    <input type="radio" name="N1" id="modif_compte" onchange="choix()"><label>Modifier un compte</label>
                </p>
                <p>
                    <input type="radio" name="N1" id="supprime_compte" onchange="choix()"><label>Supprimer un compte</label>
                </p>
            </fieldset>

            
            <fieldset>
                <legend>Pièces justificatives</legend>
                <p>
                    <input type="radio"  name="N1" id="nouvelle_piece_contrat" onchange="choix()"><label>Créer des pièces pour un contrat ou un compte</label>
                </p>
                
                <p>
                    <input type="radio" name="N1" id="modif_piece_contrat" onchange="choix()"><label>Modifier des pièces pour un contrat ou un compte</label>
                </p>
                <p>
                    <input type="radio" name="N1" id="supprime_piece_contrat" onchange="choix()"><label>Supprimer des pièces pour un contrat ou un compte</label>
                </p>
                <!--<p>
                    <input type="radio" name="N1" id="modif_piece_compte" onchange="choix()"><label>Modifier des pièces pour un compte</label>
                </p>
                <p>
                    <input type="radio" name="N1" id="supprime_piece_compte" onchange="choix()"><label>Supprimer des pièces pour un compte</label>
                </p> -->   
            </fieldset>

            <fieldset>
                <legend>Statistiques de la banque</legend>
                <p>
                    <input type="radio" id="Visualiser" name="N1" onchange="choix()"><label>Visualiser les statistiques</label>

                </p>
            </fieldset>

        </form>

    </div>

    <div id="partiePhp">
        <?php echo $contenu; ?>
    </div>


</body>	
</html>