<?php
    session_start();
    if( isset($_SESSION['user']) && isset($_SESSION['password']) ) {
?>
    <?php
        $titre = 'PDF';
        $li6= 'item_nav_charged';
        ob_start();
    ?>
    <div class="container-email">
        <form action="../controller/EmailController.php" method="post">
            <div class="columns">
                <div class="column is-6">
                    <label class="label" for="titre">Envoyer un e-mail facilement : </label>
                </div>
                <div class="column is-6">
                    <input class="input" type="text" name="emailTo" placeholder="E-mail du destinataire">
                </div>
            </div>
            <div class="field">
                <div class="control">
                    <input type="text" class="input" name="sujet" placeholder="Sujet du message">
                </div>
            </div>
            <div class="field">
                <div class="control">
                    <textarea class="textarea is-medium" name="message" id="" cols="30" rows="10" placeholder="vôtre message"></textarea>
                </div>
            </div>
            <div class="container_message_email <?php if( isset($_GET['resultat'])  && $_GET['resultat'] == 'success' ){echo "box has-background-success";}elseif(isset($_GET['resultat'])  && $_GET['resultat'] == 'error'){echo "box has-background-danger";} ?>">
                <?php if( isset($_GET['resultat'])  && $_GET['resultat'] == 'success' ){ ?>
                    <p>Message envoyé</p>
                <?php }elseif( isset($_GET['resultat']) && $_GET['resultat']=='error' ){ ?>
                    <p>Il y a eu une erreur sur l'envoie</p>
                <?php } ?>
            </div>
            <button class="button is-link is-rounded" type="submit">Envoyez le message</button>
        </form>
    </div>
    <div class="fond_loading">
        <div class="msg_loading">
            <ul>
                <li>P</li>
                <li>A</li>
                <li>T</li>
                <li>I</li>
                <li>E</li>
                <li>N</li>
                <li>T</li>
                <li>E</li>
                <li>Z</li>
            </ul>
        </div> 
    </div>
    <script>
        boutton = document.querySelector('button');
        fond_loading = document.querySelector('.fond_loading');
        boutton.addEventListener('click', function(){
            fond_loading.classList.toggle('chargement');
        });
    </script>
    <?php $contenu = ob_get_clean() ?>
    <?php require('base.php'); ?>

<?php 
    }else{
        header('location:../index.php');
    }
?>