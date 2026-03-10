<?php
//var_dump($_GET);
// Déclaration des variables , constes et fonctions
$message= "";
//Traitement des commandes
if(isset($_GET["btnEnvoyer"])){
    if(!empty($_GET["reponse"])){
        $reponse = $_GET["reponse"];

        if($reponse == 'blanc'){
            $message = "Bravo !";
        }else {
            $message = "Dommage...";
        }
    } else {
        $message = "Veuillez remplir le champ, svp.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz</title>
</head>
<body>
    <div style="border: 1px solid black"; >
        <h1>Quiz</h1>
        <p>Quelle est la couleur du cheval blanc de Napoléon ?</p>
        <form action="<?= $_SERVER["PHP_SELF"]?>" method="get" name="formQuiz">
            <div>
                <label for= "reponse">Réponse :</label>
                <input  type="text" id="reponse" name="reponse">
            </div>
            <button name="btnEnvoyer" type= "submit">Enovyer</button>
        </form> 

        <div id="message" style="margin: 10px;";><?= $message ?></div>
    </div>
</body>
</html>