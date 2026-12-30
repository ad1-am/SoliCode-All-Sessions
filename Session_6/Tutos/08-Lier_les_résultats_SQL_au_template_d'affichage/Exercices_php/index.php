<?php 
require_once 'db.php';

//01-afficher les articles apartrment 'ui/ux'

$sql='select *
from articles 
inner join categories
on articles.categorie_id=categories.id
where categories.libelle like "%UI / UX%"';

$stmt=$pdo->query($sql);
$articles= $stmt->fetchAll();

print_r($articles);

//02-afficher les articles crée a partir de 2022

$sql2='select *
from articles 
where date_creation>="2022-01-01";';

$stmt2=$pdo->query($sql2);
$articles2=$stmt2->fetchAll();
print_r($articles2);


