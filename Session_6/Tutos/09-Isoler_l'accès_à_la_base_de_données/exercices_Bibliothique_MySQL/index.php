<?php 
require_once 'db.php';

$sql='select *
from livres 
inner join categories
on livres.categorie_id =  categories.id
';

$stmt=$pdo->query($sql);
$articles= $stmt->fetchAll();

// print_r($articles);

require 'index_template.php';
