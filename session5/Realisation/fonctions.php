<?php
function annonces(){
    $requireTableu=__DIR__."/data/annonces.json";

    if(!file_exists($requireTableu)){
        return [];
    }
$lireAnnonces=file_get_contents($requireTableu);
$decodeTableu=json_decode($lireAnnonces,true);

return $decodeTableu;

}


$annonces=annonces();

function cards(){
    $requireTableu=__DIR__."/data/cards.json";

    if(!file_exists($requireTableu)){
        return [];
    }
$lireAnnonces=file_get_contents($requireTableu);
$decodeTableu=json_decode($lireAnnonces,true);

return $decodeTableu;

}
$cards=cards();

function vets(){
    $requireTableu=__DIR__."/data/vets.json";

    if(!file_exists($requireTableu)){
        return [];
    }
$lireAnnonces=file_get_contents($requireTableu);
$decodeTableu=json_decode($lireAnnonces,true);

return $decodeTableu;

}
$vets=vets();

require('index-template.php');