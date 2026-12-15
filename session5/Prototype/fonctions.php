<?php 

function projets(){
    $dataprojets=__DIR__."/data/projets.json";

    if(!file_exists($dataprojets)){
        return [];
    }

    $lireprojets=file_get_contents($dataprojets);
    $decodeprojets=json_decode($lireprojets,true);

    return is_array($decodeprojets) ? $decodeprojets :[] ;

}

$projets=projets();

function contProjets($tableu){
    $somme=0;
    foreach($tableu as $table){
        $somme+=1;
    }
    return $somme;
}
$sommeDeProjets=contProjets($projets);
function categorie($categorie){
    $lesprojets=projets();
    $somme=0;
    foreach($lesprojets as $projet){
    if($projet['category']===$categorie){
        $somme+=1;
    }
    }
return $somme;
}
$sommeWeb=categorie("Web");
$sommeJavaScript=categorie("JavaScript");
$sommeDesktop=categorie("Desktop");

function projetterminé($terminé_Or_en_cour){
        $lesprojets=projets();
        $somme=0;
foreach($lesprojets as $projet){
   if($projet['status']===$terminé_Or_en_cour){
    $somme+=1;
   }
   
}
return $somme;
}
$sommeTérmine=projetterminé("Terminé");
$sommeEnCour=projetterminé("En cours");

require('index-template.php');