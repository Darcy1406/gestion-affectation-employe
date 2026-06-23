<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/login.css">
    <!-- Font awesome -->
    <link rel="stylesheet" href="fontawesome-free-5.15.4-web/css/all.min.css">
    <title>Authentification</title>
</head>
<body class="body_login">
    <?php
        include('config/Db.php');

        // Récupération des informations de connexion
        $db = new Db();
        $req = "select * from connexion";
        $resultat = $db->connexion()->query($req);
        $tab = $resultat->fetch(PDO::FETCH_NUM);
        // Récupérer les nom d'utilisateur et le mot de passe
        $pwd = $tab[0]; 
        $nom = $tab[1];
        if( isset($_POST['password']) && isset($_POST['username']) ){
            if( $pwd === $_POST['password'] && $nom === $_POST['username'] ){
                $_SESSION['user'] = $_POST['username'];
                $_SESSION['password'] = $_POST['password'];
        
    ?>
            <script>
                window.open("controller/AccueilController.php", "_parent");
            </script>
        
            <?php }else{ ?>
                <script>
                    alert('Les informations rentrées sont incorrectes');
                </script>

            <?php }} ?>
    
    <div class="box-authent">
        <div class="contain-authent">
            <div class="container-icon">
                <img src="ressources/montagnes.png" alt="">
            </div>
            <div class="container-title">
                <h1>Login</h1>
            </div>
                <!-- FORMULAIRE -->
            <form action="index.php" method="post" >
            <div class="group-form">
                <span class="fas fa-user-lock"></span>
                <input type="text" name="username" id="username" placeholder="Username">
                <span class="fas fa-key" ></span>
                <input type="password" name="password" id="password" placeholder="Password">
            </div>
            <div class="remember">
                <input type="checkbox" name="enregistrer" id="enregistrer">
                <label for="enregistrer">Remenber me</label>
            </div>
            <button type="submit">Login</button>
            <a href="#">Forgot pasword?</a>
            </form>
                <!-- --- --- --- --- -->
        </div>
        
    </div>
    

    
        
        
</body>
</html>