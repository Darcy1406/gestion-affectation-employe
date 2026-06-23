<?php
    session_start();
    if( isset($_SESSION['user']) && isset($_SESSION['password']) ) {
?>

<?php
    $titre = 'Accueil';
    $item_nav1= 'item_nav_charged';
    ob_start();
?>
    <div class="ctn_contenu desc_accueil">
        <img src="../ressources/gestion.jpg" alt="" id="0">
        <div class="ctn_accueil_titre">
            <h1 class="title is-1 is-spaced">Gestion des affectations des employés d'un organisme</h1>
            <p class="subtitle is-4 is-italic">Organiser vôtre entreprise en un seul coup d'oeil</p>
        </div>
        <div class="ctn_button">
            <div class="ctn_child_button">
                <button class="button is-info btn_recherche_aff">Historique d'affectation entre 2 dates</button>
                <button class="button is-dark  btn_histo_emp">Historique d'un employé</button>
                <button class="button is-warning btn_non_affecter">Les employés pas encore affectés</button>
            </div>
        </div>
    </div>

    <script src="../js/Accueil.js"></script>
    <?php $contenu = ob_get_clean() ?>
    <?php require('base.php'); ?>

<?php 
    }else{
        header('location:../index.php');
    }
?>