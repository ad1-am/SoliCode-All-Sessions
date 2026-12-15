<?php 
function livres(){
    $livres=__DIR__."/data/livres.json";

    if(!file_exists($livres)){
        return [];
    }

    $lire_livres=file_get_contents($livres);
    $decode=json_decode($lire_livres,true);

    return is_array($decode) ? $decode :[] ;
}

$livres=livres();


function countBooks($tableu){
    $somme_livre=0;
    foreach($tableu as $table){
        $somme_livre+=1;
    }
    return $somme_livre;
}
$somme_livre=countBooks($livres);

function booksWithCategoryFilter(  $categorie){
     $livres =livres();
    $nombreCategorie=0;
    foreach($livres as $livre){
        if($categorie===$livre['categorie']){
           $nombreCategorie+=1;
        }
        
    }
    return $nombreCategorie;
}

$Romans=booksWithCategoryFilter('Roman');
$Informatique=booksWithCategoryFilter('Informatique');




// function booksWithCategoryFilter($livres, $categorie)
// {
//     $nombreCategorie = 0;

//     foreach ($livres as $livre) {
//         if ($categorie === $livre['categorie']) {
//             $nombreCategorie += 1;
//         }
//     }

//     return $nombreCategorie;
// }

// $Romans = booksWithCategoryFilter($livres, 'Roman');
// $Informatique = booksWithCategoryFilter($livres, 'Informatique');

require "index_template.php";