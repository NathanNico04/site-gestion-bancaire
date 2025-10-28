<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <link rel="stylesheet" href="Vue/fileCSS/style.css">
        <title>Interface Agent</title>
        <script type="text/javascript" src="Vue/fileJs/interactionAgent.js"></script>
    </head>

    <body class = "degrade-diagonal">
        <header>
            <h1>
                Interface Agent
            </h1>
        </header>

        <div id="partieCentrale"> 

            <form method="post">
                <fieldset>
                    <legend>Action Agent</legend>

                    <p>
                        <input type="radio" name="choixAction" id="retrouverId" onchange=choix()> <label for="retrouverId">Retrouver l'id d'un Client</label>
                    </p>
                    
                    <p>
                        <input type="radio" name="choixAction" id="changeClient" onchange=choix()> <label for="changeClient">Modifier les données d'un Client</label>
                    </p>

                    <p>
                        <input type="radio" name="choixAction" id="syntheseClient" onchange=choix()> <label for="syntheseClient">Synthèse d'un Client</label>
                    </p>

                    <p>
                        <input type="radio" name="choixAction" id="depotRetrait" onchange=choix()> <label for="depotRetrait">Accès au compte d'un Client</label>
                    </p>

                    <p>
                        <input type="radio" name="choixAction" id="planningConseiller" onchange=choix()> <label for="planningConseiller">Planning Conseiller</label>
                    </p>


                </fieldset>
            </form>
        </div>
        <div id="partiePhp">
            <?php echo $contenu ?>
        </div>
    </body>	
</html>