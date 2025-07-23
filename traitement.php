<?php

$prenoms = [
    "Alice",
    "Arnaud",
    "Baptiste",
    "Camille",
    "Bruno",
    "Chloé",
    "David",
    "Emma",
    "Félix",
    "Gabrielle",
    "Hugo",
    "Inès",
    "Jules",
    "Karim",
    "Léa",
    "Mathis",
    "Matthieu",
    "Nathalie",
    "Olivier",
    "Nina",
    "Oscar",
    "Pauline",
    "Quentin",
    "Rania",
    "Sébastien",
    "Théo"
];

$postedContent = file_get_contents("php://input"); //remplace la super globale $_POST car on n'est pas dans un formulaire 
$decodedPost = json_decode($postedContent, true);

$matchingPrenoms = [];

if(isset($postedContent) && !empty($postedContent)) {
    //On récupère bien la donnée, on va comparer cette valeur à chaque élément du tableau pour ne renvoyer que ceux qui corresponde
    foreach($prenoms as $prenom){
        if(str_starts_with(strtolower($prenom), $decodedPost['query'])){
            //echo json_encode($prenom);
            $matchingPrenoms[] = $prenom;
        }
    }
    echo json_encode($matchingPrenoms);
}


