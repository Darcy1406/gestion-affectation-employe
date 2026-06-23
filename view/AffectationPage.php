<?php
    session_start();
    if( isset($_SESSION['user']) && isset($_SESSION['password']) ) {
?>

<?php
    $titre = 'Affectation';
    $li4= 'item_nav_charged';
    ob_start();
?>
    <div class="modal" id="content">
        <!-- Fond sombre de la fenêtre modale -->
        <div class="modal-background"></div>
        <!-- Carte du modale -->
        <div class="modal-card">
            <!-- Tête du modale -->
            <header class="modal-card-head">
                <p class="modal-card-title">Formulaire d'affectation : </p>
                <button id="sup" class="delete has-background-danger" aria-label="close"></button>
            </header>
            <!-- Corps du modale -->
            <div class="modal-card-body">
                <form action="../controller/AffectationController.php" method="post">
                    <!-- Numéro d'affectation -->
                    <div class="field">
                        <div class="control">
                            <label for="numAffect" class="label">Numéro d'affectation : </label>
                            <input type="text" name="numAffect" class="input" placeholder="Entrez le numéro de l'affectation" value="<?php if(isset($_GET['action']) && $_GET['action']=='modifier'){ echo $_GET['numAffect'];} ?>">
                        </div>
                    </div>
                    <!-- Numéro de l'employé -->
                    <div class="field">
                        <div class="control">
                            <label for="numEmp" class="label">Numéro de l'employé : </label>
                            <input type="text" name="numEmp" class="input" placeholder="Entrez le numéro de l'employé" value="<?php if(isset($_GET['action']) && $_GET['action']=='modifier'){ echo $_GET['numEmp'];} ?>">
                        </div>
                    </div>
                    <!-- Ancien lieu -->
                    <div class="field">
                        <div class="control">
                            <label for="ancienLieu" class="label">Ancien Lieu : </label>
                            <div class="select is-fullwidth">
                                <select name="ancienLieu">
                                    <option disabled <?php if( !(isset($_GET['action']) && $_GET['action']=='modifier') ){echo 'selected';} ?>>
                                        Choisissez le lieu
                                    </option>
                                    <?php foreach($afficheLieu as $key) : ?>
                                        <option value="<?= $key['idLieu'] ?>" <?php if( isset($_GET['action']) && $_GET['action']=='modifier' && $_GET['LA']==$key['design'] ){echo 'selected';} ?>>
                                            <?= $key['design'] ?>
                                        </option>
                                    <?php endforeach ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <!-- Nouveau lieu -->
                    <div class="field">
                        <div class="control">
                            <label for="nouveauLieu" class="label">Nouveau Lieu : </label>
                            <div class="select is-fullwidth">
                                <select name="nouveauLieu">
                                    <option disabled <?php if( !(isset($_GET['action']) && $_GET['action']=='modifier') ){echo 'selected';} ?>>
                                        Choisissez le lieu
                                    </option>
                                    <?php foreach($afficheLieu as $key) : ?>
                                        <option value="<?= $key['idLieu'] ?>" <?php if( isset($_GET['action']) && $_GET['action']=='modifier' && $_GET['LN']==$key['design'] ){echo 'selected';} ?>>
                                            <?= $key['design'] ?>
                                        </option>
                                    <?php endforeach ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <!-- Date d'affectation -->
                    <div class="field">
                        <div class="control">
                            <label for="dateAffect" class="label">Date d'affectation : </label>
                            <input type="date" name="dateAffect" class="input" value="<?php if(isset($_GET['action']) && $_GET['action']=='modifier'){ echo $_GET['dateAffect'];} ?>">
                        </div>
                    </div>
                    <!-- Date de prise de service -->
                    <div class="field">
                        <div class="control">
                            <label for="datePriseService" class="label">Date de prise de service : </label>
                            <input type="date" name="datePriseService" class="input" value="<?php if(isset($_GET['action']) && $_GET['action']=='modifier'){ echo $_GET['datePriseService'];} ?>">
                        </div>
                    </div>
                    <!-- button du formulaire -->
                    <button type="submit" name="boutton" class="button is-success btn_submit_aff" value="<?php if(isset($_GET['action']) && $_GET['action']=='modifier'){echo 'modifier';}else{echo 'ajouter';} ?>">Ajouter</button>
                </form>
            </div>
        </div>
    </div>

    <div class="ctn_contenu">
        <div class="box is-marginless ctn_titre_tableau">
            Liste des affectations : 
        </div>
        <div class="container_btn_open_modal">
            <button class="button is-dark btn_open_modal">Ajouter une affectation</button>
        </div>
        <div class="container_tableau">
            <table class="table is-fullwidth">
                <thead>
                    <tr>
                        <th>Numéro d'affectation</th>
                        <th>Numéro de l'employé</th>
                        <th>Ancien Lieu</th>
                        <th>Nouveau lieu</th>
                        <th>Date d'affectation</th>
                        <th>Date prise de service</th>
                        <th>Option</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($afficheTable as $key) : ?>
                        <tr>
                            <td><?= $key['numAffect'] ?></td>
                            <td><?= $key['numEmp'] ?></td>
                            <td><?= $key['LA'] ?></td>
                            <td><?= $key['LN'] ?></td>
                            <td><?= $key['dateAffect'] ?></td>
                            <td><?= $key['datePriseSevice'] ?></td>
                            <td>
                                <a href="../controller/AffectationController.php?numAffect=<?= $key['numAffect'] ?>&numEmp=<?= $key['numEmp'] ?>&LA=<?= $key['LA'] ?>&LN=<?= $key['LN'] ?>&dateAffect=<?= $key['dateAffect'] ?>&datePriseService=<?= $key['datePriseSevice'] ?>&action=modifier"><img src="../ressources/update-arrow-svgrepo-com.svg" alt=""></a>
                                <a href="../controller/AffectationController.php?numAffect=<?= $key['numAffect'] ?>&numEmp=<?= $key['numEmp'] ?>&dateAffect=<?= $key['dateAffect'] ?>&action=supprimer" class="delete is-medium has-background-danger"></a>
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

    <!-- Boite d'alert modifier -->
    <div class="fond_popup_box">
            <div class="popup_box">
                <?php if( isset($_GET['action']) && $_GET['action']=='modifier' ){ ?>
                    <i class="fas fa-exclamation icon_confirm"></i>
                    <h1>Mise à jour de donnée</h1>
                    <label>Voulez-vous procéder??</label>
                    <div class="btns">
                        <a class="btn1" href="../controller/AffectationController.php">Non</a>
                        <button class="btn2">Oui</button>
                    </div>
                <?php }elseif(isset($_GET['action'])  && $_GET['action']=='supprimer'){ ?>
                    <i class="fas fa-trash-alt icon_confirm icon_supp"></i>
                    <h1>Suppression de données</h1>
                    <label>Voulez-vous procéder??</label>
                    <div class="btns">
                        <a class="btn1" href="../controller/AffectationController.php">Non</a>
                        <a class="btn_sup" href="../controller/AffectationController.php?numAffect=<?= $_GET['numAffect'] ?>&numEmp=<?= $_GET['numEmp'] ?>&dateAffect=<?= $_GET['dateAffect'] ?>&action=suppression">Oui</a>
                    </div>
                <?php } ?>
            </div>
        </div>

    <!-- Boite d'alert modifier -->
    <div class="fond_popup_box">
        <div class="popup_box">
            <?php if( isset($_GET['action']) && $_GET['action']=='modifier' ){ ?>
                <i class="fas fa-exclamation icon_confirm"></i>
                <h1>Mise à jour de donnée</h1>
                <label>Voulez-vous procéder??</label>
                <div class="btns">
                    <a class="btn1" href="../controller/AffectationController.php">Non</a>
                    <button class="btn2">Oui</button>
                </div>
            <?php }elseif(isset($_GET['action'])  && $_GET['action']=='supprimer'){ ?>
                <i class="fas fa-trash-alt icon_confirm icon_supp"></i>
                <h1>Suppression de donnée</h1>
                <label>Voulez-vous procéder??</label>
                <div class="btns">
                    <a class="btn1" href="../controller/LieuController.php">Non</a>
                    <a class="btn_sup" href="../controller/AffectationController.php?numAffect=<?= $_GET['numAffect'] ?>&numEmp=<?= $_GET['numEmp'] ?>&dateAffect=<?= $_GET['dateAffect'] ?>&action=suppression">Oui</a>
                </div>
            <?php } ?>
        </div>
    </div>

    <script src="../js/Modal.js"></script>
    <script src="../lib/jquery/jquery-3.5.1.js"></script>
    <script src="../js/alert.js"></script>

    <script>

        modal_window = document.querySelector('#content');
        btn_submit_aff = document.querySelector('.btn_submit_aff');
        fond_popup_box = document.querySelector('.fond_popup_box');
        btn2 = document.querySelector('.btn2');

        <?php if(isset($_GET['action']) && $_GET['action']=='modifier'){ ?>
            btn_submit_aff.innerText = 'Modifier';
            fond_popup_box.classList.toggle('show');

            btn2.addEventListener('click', function(){
                modal_window.classList.toggle('is-active');
                fond_popup_box.classList.toggle('show');
            });
        <?php }elseif( isset($_GET['action']) && $_GET['action']=='supprimer' ){ ?>

            fond_popup_box.classList.toggle('show');

        <?php }elseif(isset($_POST['boutton'])  && $_POST['boutton']=='ajouter'){ ?>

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