<?php 
function get_derniers_articles(){
    $articles=__DIR__."/data/articles.json";


    if(!file_exists($articles)){
        return " fichier introuvable ";
    }

    $lecture_articles=file_get_contents($articles);
    


    $decodage=json_decode($lecture_articles,true);

    return $decodage ;
}

print_r(get_derniers_articles());


function get_categories(){
    $categorie=__DIR__."/data/categories.json";
   
    if (!file_exists($categorie)){
        return [];
        
    }
    $lecture_categorie=file_get_contents($categorie);
    $decodage_cat=json_decode($lecture_categorie,true);

return is_array($decodage_cat) ? $decodage_cat : [];}

print_r(get_categories());