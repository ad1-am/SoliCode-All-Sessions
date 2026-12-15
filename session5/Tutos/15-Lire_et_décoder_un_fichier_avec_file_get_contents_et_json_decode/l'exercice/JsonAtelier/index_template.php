<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Json Atelier</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="surface">
        <div class="Ma_bibliotéque">
            <div class="icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none"
                    stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-label="Icône livre">
                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                </svg>
            </div>
            <div class="title">
                <h1>MA bibliothéque <?= "(",$somme_livre ," livres )"?></h1>
                <p>listes des livres publier aprés 2010 . Romans : <?= $Romans?></p>
                <p> Informatique : <?= $Informatique?> </p>
                <!-- <p> Romans : <?= $Romans?></p>
                <p> Informatique : <?= $Informatique?></p> -->
            </div>
        </div>
        <hr>
        <div class="carts">
            <?php foreach($livres as $livre):?>
                <?php if($livre['annee_publication']>2010):?>
            <div class="cart">
                <div class="icon_contenu">
                    <div class="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none"
                            stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-label="Icône livre">
                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                        </svg>
                    </div>
                    <div class="title">
                        <h1><?= $livre['titre'] ,"(",$livre['annee_publication'],")"?></h1>
                        <p><?= $livre['auteur']?> /<?= $livre['categorie'] ?></p>
                    </div>
                </div>
                <div class="<?php if ($livre['disponibilite']=="disponible"){
                    echo "statut_dispo";
                }
                else{
                    echo "statut_Emprunté";
                }?>">
                    <h3><?= $livre['disponibilite']?></h3>
                </div>
            </div>
            <?php endif; ?>
            <?php endforeach; ?>
        </div>


    </div>
</body>

</html>