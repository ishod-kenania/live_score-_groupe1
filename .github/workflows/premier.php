<?php
// function repondre_oui_non($choix){
//     $choix=readline("choisie entre oui (o) ou non (n)");
//     while($choix!=="o" && $choix!=="n"){
//         $choix=readline("choisie entre oui (o) ou non (n)");
//         if($choix==="o"){
//             return true;
//         }elseif($choix==="n"){
//             return false;
//         }
//     }

// }
// repondre_oui_non($choix);

$tableau=[];
function demande(){
    global $tableau;
    $heure=readline("entrer la premiere heure");
    $heure2=readline("entrer le deuxieme heure");
    if($heure<$heure2){
        $tableau[]=[$heure,$heure2];
    }
};
function creneau(){
    while(true){
        $creneau=readline("voulez vous entrer un nouveau creneau o/n");
        if ($creneau === "o"){
            demande();
        }else{
            break;
        }
    }
}

creneau();
print_r($tableau);