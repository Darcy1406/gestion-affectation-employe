<?php
    session_start();
    if( isset($_SESSION['user']) && isset($_SESSION['password']) ) {
?>
    <?php
        $titre = 'Lieu';
        $item_nav2= 'item_nav_charged';
        ob_start();
    ?>

    <div class="modal" id="content">
        <!-- Fond sombre de la fenêtre modale -->
        <div class="modal-background"></div>
        <!-- Carte de la modale -->
        <div class="modal-card">
            <!-- Tête de la modale -->
            <header class="modal-card-head">
                <p class="modal-card-title">Formulaire de Lieu : </p>
                <button id="sup" class="delete has-background-danger" aria-label="close"></button>
            </header>
            <!-- Corps de la modale -->
            <div class="modal-card-body">
                <form action="../controller/LieuController.php" method="post">
                    <!-- Identifiant du lieu -->
                    <div class="field">
                        <div class="control">
                            <label for="idLieu" class="label">Identifiant du lieu : </label>
                            <input required type="text" name="idLieu" class="input" placeholder="Entrez l'identifiant du lieu" value="<?php if(isset($_GET['action']) && $_GET['action']=='modifier'){ echo $_GET['idLieu'];} ?>">
                        </div>
                    </div>
                    <!-- Désignation du lieu -->
                    <div class="field">
                        <div class="control">
                            <label for="idLieu" class="label">Désignation : </label>
                            <input required type="text" name="design" class="input" placeholder="Entrez la désignation du lieu" value="<?php if(isset($_GET['action']) && $_GET['action']=='modifier'){ echo $_GET['design'];} ?>">
                        </div>
                    </div>
                    <!-- Province du lieu -->
                    <div class="field">
                        <div class="control">
                            <label for="idLieu" class="label">Province : </label>
                            <input required type="text" name="province" class="input" placeholder="Entrez le province du lieu" value="<?php if(isset($_GET['action']) && $_GET['action']=='modifier'){ echo $_GET['province'];} ?>">
                        </div>
                    </div>
                    <!-- button du formulaire -->
                    <button type="submit" name="boutton" class="button is-success btn_submit" value="<?php if(isset($_GET['action']) && $_GET['action']=='modifier'){echo 'modifier';}else{echo 'ajouter';} ?>">Ajouter</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="ctn_contenu">
        <div class="box is-marginless ctn_titre_tableau">
            Liste des lieux : 
        </div>
        <div class="container_btn_open_modal">
            <button class="button is-dark btn_open_modal">Ajouter un lieu</button>
        </div>
        <div class="container_tableau">
            <table class="table is-fullwidth">
                <thead>
                    <tr>
                        <th>Identifiant du lieu</th>
                        <th>Désignation</th>
                        <th>Province</th>
                        <th>Option</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($afficheTable as $key) : ?>
                        <tr>
                            <td><?= $key['idLieu'] ?></td>
                            <td><?= $key['design'] ?></td>
                            <td><?= $key['province'] ?></td>
                            <td>
                                <a href="../controller/LieuController.php?idLieu=<?= $key['idLieu'] ?>&design=<?= $key['design'] ?>&province=<?= $key['province'] ?>&action=modifier"><img src="../ressources/update-arrow-svgrepo-com.svg" alt=""></a>
                                <a href="../controller/LieuController.php?idLieu=<?= $key['idLieu'] ?>&action=supprimer" class="delete is-medium has-background-danger "></a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Boite d'alert -->
    <div class="alert hide">
        <i class="fas fa-check-circle icon_msg"></i>
        <span class="message_etat">
            <?php
                if( isset($_POST['boutton']) && $_POST['boutton']=='ajouter' ){
                    echo "L'ajout s'est terminé avec succès";
                }
                elseif( isset($_POST['boutton']) && $_POST['boutton']=='modifier' ){
                    echo " Mise à jour de donnée avec succès ";
                }
                elseif( isset($_GET['action']) && $_GET['action'] == 'suppression' ) {
                    echo "Suppression d'une donnée effectuée";
                }
            ?>
        </span>
        <span class="close_alert">
            <i class="fas fa-times"></i>
        </span>
    </div>

    <!-- Boite de confirmation (modifier et supprimer) -->
    <div class="fond_popup_box">
        <div class="popup_box">
            <?php if( isset($_GET['action']) && $_GET['action']=='modifier' ){ ?>
                <i class="fas fa-exclamation icon_confirm"></i>
                <h1>Mise à jour des données</h1>
                <label>Voulez-vous procéder??</label>
                <div class="btns">
                    <a class="btn1" href="../controller/LieuController.php">Non</a>
                    <button class="btn2">Oui</button>
                </div>
            <?php }elseif(isset($_GET['action'])  && $_GET['action']=='supprimer'){ ?>
                <i class="fas fa-trash-alt icon_confirm icon_supp"></i>
                <h1>Suppression de données</h1>
                <label>Voulez-vous procéder??</label>
                <div class="btns">
                    <a class="btn1" href="../controller/LieuController.php">Non</a>
                    <a class="btn_sup" href="../controller/LieuController.php?idLieu=<?= $_GET['idLieu'] ?>&action=suppression">Oui</a>
                </div>
            <?php } ?>
        </div>
    </div>
    
    
    <script src="../js/Modal.js"></script>
    <script src="../lib/jquery/jquery-3.5.1.js"></script>
    <script src="../js/alert.js"></script>

    <script>

        modal_window = document.querySelector('#content');
        btn_submit = document.querySelector('.btn_submit');
        fond_popup_box = document.querySelector('.fond_popup_box');
        btn2 = document.querySelector('.btn2');
        btn_sup = document.querySelector('.btn_sup');
        // Commencement du 1ère condition
        <?php if(isset($_GET['action']) && $_GET['action']=='modifier'){ ?>
            btn_submit.innerText = 'Modifier';
            fond_popup_box.classList.toggle('show');

            btn2.addEventListener('click', function(){
                modal_window.classList.toggle('is-active');
                fond_popup_box.classList.toggle('show');
            });

        <?php }elseif(isset($_GET['action']) && $_GET['action']=='supprimer'){ ?>
            fond_popup_box.classList.toggle('show');
        <?php } ?>
        // --- ---- ---- ---
        
        // Commencement du 2ème condition
        <?php if( isset($_POST['boutton'])  && $_POST['boutton']=='ajouter' ) {  ?>

            $('.alert').css({
                "background": "#6eef76"
            });
            $('.fa-check-circle').css({
                "color": "rgba(0, 128, 0, 0.895)"
            });
            $('.message_etat').css({
                "color": "rgba(0, 128, 0, 0.895)"
            });
            $('.close_alert').css({
                "background": "rgba(0, 128, 0, 0.221)"
            });
            $('.fa-times').css({
                "color" : "rgba(0, 128, 0, 0.895)"
            });

            $('.alert').removeClass("hide");
            $('.alert').addClass("show");
            $('.alert').addClass("showAlert");

        <?php }elseif( isset($_POST['boutton']) && $_POST['boutton']=='modifier' ){ ?>

            $('.alert').css({
                "background": "rgb(2, 36, 121)"
            }); 
            $('.fa-check-circle').css({
                "color": "rgb(121, 137, 208)"
            }); 
            $('.message_etat').css({
                "color": "rgb(121, 137, 208)"
            });     
            $('.close_alert').css({
                "background": "rgba(16, 29, 88, 0.5)"
            }); 
            $('.fa-times').css({
                "color" : "rgb(121, 137, 208)"
            });   

            $('.alert').removeClass("hide");
            $('.alert').addClass("show");
            $('.alert').addClass("showAlert");

        <?php }elseif( isset($_GET['action']) && $_GET['action']=='suppression' ){ ?>

            $('.alert').css({
                "background": "rgba(255, 0, 0, 0.7)",
            });
            $('.message_etat').css({
                "color": "crimson"
            });
            $('.close_alert').css({
                "background": "rgba(255, 0, 0, 0.2)"
            });
            $('.fa-times').css({
                "color" : "crimson"
            });

            $('.icon_msg').removeClass("fa-check-circle");
            $('.icon_msg').addClass('fa-trash-alt');

            $('.fa-trash-alt').css({
                "color": "crimson"
            });

            $('.alert').removeClass("hide");
            $('.alert').addClass("show");
            $('.alert').addClass("showAlert");

        <?php } ?>

    </script>

    <?php $contenu = ob_get_clean() ?>
    <?php require('base.php') ?>
<?php 
    }else{
        header('location:../index.php');
    }
?>