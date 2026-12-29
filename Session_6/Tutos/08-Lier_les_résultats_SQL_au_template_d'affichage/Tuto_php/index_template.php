<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>teste</title>
</head>
<body>
    <?php foreach($articles as $article):?>
    <h3>
        <?= $article['titre']?>

    </h3>
    <?php endforeach;?>
</body>
</html>