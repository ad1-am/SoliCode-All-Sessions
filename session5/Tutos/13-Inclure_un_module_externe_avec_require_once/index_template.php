<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>afichage</title>
</head>
<body>
    <div>
        <h1>categories</h1>
        <?php foreach($categories as $categorie):?>
          <h2> <?= "(",$categorie['id'],")",$categorie['libelle'];?></h2><br>
        <?php endforeach;?>    </div>
    <hr>
    <div>
        <h1>articles</h1>
        <?php foreach($articles as $article):?>
          <h2> <?=$article['titre'],"de categorie (",$article['categorie_id'],")";?></h2><br>
          <?php endforeach;?>
        
    </div>
</body>
</html>