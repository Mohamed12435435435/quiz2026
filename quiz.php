<?php
//var_dump($_GET);
// Déclaration des variables , constes et fonctions
$message= "";

$questReps = [
    [
        "Q" => "Quelle est la couleur du cheval blanc de Napoléon ?",
        "R" => "blanc"
    ],
    [   "Q" => "Quelle est le nom de l'école ?",
        "R" => "epfc"
    ],
    [   "Q" => "Quelle est le code de ce cours ?",
        "R" => "wssv"
    ],
];

//var_dump($questReps[2]["Q"]);

$nroQuestion = 0;
if(isset($_GET["nroQuestion"])){
    $nroQuestion = $_GET["nroQuestion"];
}


//Traitement des commandes
if(isset($_GET["btnEnvoyer"])){
    if(!empty($_GET["reponse"])){
        $reponse = $_GET["reponse"];

        if($reponse == $questReps[$nroQuestion]["R"]){
            $message = 'Bravo <a href ="?nroQuestion='.($nroQuestion+1).'">Question suivantes</a> !';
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
        <p><?= $questReps[$nroQuestion]["Q"] ?></p>
        <form action="<?= $_SERVER["PHP_SELF"]?>" method="get" name="formQuiz">
            <input type="hidden" name="nroQuestion" value="<?= $nroQuestion ?>">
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