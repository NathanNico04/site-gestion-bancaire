<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="Vue/fileCSS/style.css">
    <title>Connexion Banque</title>
</head>
<body class = "degrade-diagonal">
    <div id="formLogin">
        <form method="post">
            <fieldset>
                <legend>Connexion au service administrateur</legend>

                <p>
                    <label for="loginEmploye">Login : </label>
                    <input type="text" name="loginEmploye">
                </p>

                <p>
                    <label for="mdpEmploye">Mot de Passe : </label>
                    <input type="text" name="mdpEmploye">
                </p>

                <p>
                    <input type="submit" value="Se Connecter" name="connexionEmploye">
                    <input type="submit" value="Effacer">
                </p>

            </fieldset>
        </form>
    </div>
    
    <?php echo $contenu; ?>

    <script type="text/javascript">
        if(document.getElementById('partieCentrale') != null){
            document.getElementById('formLogin').remove();
        }
    </script>
</body>
</html>