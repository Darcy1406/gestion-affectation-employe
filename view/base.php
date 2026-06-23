<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Framework bulma -->
    <link rel="stylesheet" href="../css/bulma/bulma.min.css">
    <!-- --------------- -->
    <link rel="stylesheet" href="../css/login.css">
    <link rel="stylesheet" href="../css/accueil.css">
    <link rel="stylesheet" href="../css/menu.css">
    <link rel="stylesheet" href="../css/formulaire.css">
    <link rel="stylesheet" href="../css/tableau.css">
    <link rel="stylesheet" href="../css/email.css">
    <link rel="stylesheet" href="../css/alert.css">
    <!-- FontAwesome script -->
    <link rel="stylesheet" href="../fontawesome-free-5.15.4-web/css/all.min.css">
    <title><?= $titre ?></title>
</head>
<body>
    <?php require('layout/nav.php') ?>
    <?= $contenu ?>
</body>
</html>