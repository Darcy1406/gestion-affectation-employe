<?php
    session_start();
    if( isset($_SESSION['user']) && isset($_SESSION['password']) ) {
?>
    <?php
        $titre = 'Employe';
        $li3= 'item_nav_charged';
        ob_start();
    ?>
        <!-- Formulaire -->
        <div class="modal" id="content">
            <!-- Fond sombre de la fenêtre modale -->
            <div class="modal-background"></div>
            <!-- Carte de la modale -->
            <div class="modal-card">
                <!-- Tête de la modale -->
                <header class="modal-card-head">
                    <p class="modal-card-title">Formulaire d'employé : </p>
                    <button id="sup" class="delete has-background-danger" aria-label="close"></button>
                </header>
                <!-- Corps de la modale -->
                <div class="modal-card-body">
                    <form action="../controller/EmployeController.php" method="post">
                        <!-- Numéro de l'employé -->
                        <div class="field">
                            <div class="control">
                                <label for="numEmp" class="label">Numéro de l'employé : </label>
                                <input required type="text" name="numEmp" class="input" placeholder="Entrez le numéro de l'employé" value="<?php if(isset($_GET['action']) && $_GET['action']=='modifier'){ echo $_GET['numEmp'];} ?>">
                            </div>
                        </div>
                        <!-- Civilité -->
                        <div class="field">
                            <div class="control">
                                <label for="civilite" class="label">Civilité : </label>
                                <div class="select is-fullwidth">
                                    <select required name="civilite">
                                        <option disabled <?php if( !(isset($_GET['action']) && $_GET['action']=='modifier') ){ echo 'selected';} ?>>
                                        Choisissez la civilite
                                        </option>
                                        <option value="Monsieur" <?php if(isset($_GET['action']) && $_GET['action']=='modifier' && $_GET['civilite']=='Monsieur'){echo 'selected';} ?>>Mr</option>
                                        <option value="Mademoiselle" <?php if(isset($_GET['action']) && $_GET['action']=='modifier' && $_GET['civilite']=='Mademoiselle'){echo 'selected';} ?>>Mlle</option>
                                        <option value="Madame" <?php if(isset($_GET['action']) && $_GET['action']=='modifier' && $_GET['civilite']=='Madame'){echo 'selected';} ?>>Mme</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <!-- Nom -->
                        <div class="field">
                            <div class="control">
                                <label for="nom" class="label">Nom : </label>
                                <input required type="text" name="nom" class="input" placeholder="Entrez le nom" value="<?php if(isset($_GET['action']) && $_GET['action']=='modifier'){ echo $_GET['nom'];} ?>">
                            </div>
                        </div>
                        <!-- Prénom -->
                        <div class="field">
                            <div class="control">
                                <label for="prenom" class="label">Prénom : </label>
                                <input required type="text" name="prenom" class="input" placeholder="Entrez le prenom" value="<?php if(isset($_GET['action']) && $_GET['action']=='modifier'){ echo $_GET['prenom'];} ?>">
                            </div>
                        </div>
                        <!-- E-mail -->
                        <div class="field">
                            <div class="control">
                                <label for="email" class="label">E-mail : </label>
                                <input required type="text" name="email" class="input" placeholder="Entrez l'e-mail" value="<?php if(isset($_GET['action']) && $_GET['action']=='modifier'){ echo $_GET['mail'];} ?>">
                            </div>
                        </div>
                        <!-- Poste -->
                        <div class="field">
                            <div class="control">
                                <label for="poste" class="label">Poste : </label>
                                <input required type="text" name="poste" class="input" placeholder="Entrez la profession" value="<?php if(isset($_GET['action']) && $_GET['action']=='modifier'){ echo $_GET['poste'];} ?>">
                            </div>
                        </div>
                        <!-- Lieu -->
                        <div class="field">
                            <div class="control">
                                <label for="idLieu" class="label">Lieu : </label>
                                <div class="select is-fullwidth">
                                    <select required name="idLieu">
                                        <option disabled <?php if( !(isset($_GET['action']) && $_GET['action']=='modifier') ){ echo 'selected';} ?>>
                                            Choisissez le lieu
                                        </option>
                                        <?php foreach($afficheLieu as $key ) :  ?>
                                            <option value="<?= $key['idLieu'] ?>" <?php if( isset($_GET['action']) && $_GET['action']=='modifier' && $_GET['lieu']== $key['design'] ){echo 'selected';} ?>>
                                                <?= $key['design'] ?>
                                            </option>
                                        <?php endforeach ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <!-- button du formulaire -->
                        <button name="boutton" class="button is-success btn_submit_employe" value="<?php if(isset($_GET['action']) && $_GET['action']=='modifier'){echo 'modifier';}else{echo 'ajouter';} ?>">Ajouter</button>
                    </form>
                </div>
            </div>
        </div>
        <!-- Conteneur du des éléments rattachés au tableau et elle même -->
        <div class="ctn_contenu">
            <div class="box is-marginless ctn_titre_tableau">
                Liste des employés : 
            </div>
            <div class="container_recherche">
                <form action="../controller/EmployeController.php" method="get">
                    <input class="input is-large" type="text" name="recherche" placeholder="Rechercher un employé">
                    <button type="submit"></button>
                </form>
            </div>
            <div class="container_btn_open_modal">
                <button class="button is-dark btn_open_modal">Ajouter un employe</button>
            </div>
            <div class="container_tableau">
                <table class="table is-fullwidth">
                    <thead>
                        <tr>
                            <th>Numéro</th>
                            <th>Civilité</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>E-mail</th>
                            <th>Poste</th>
                            <th>Lieu</th>
                            <th>Option</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(isset($_GET['recherche'])) {
                            foreach($afficheRecherche as $key) :
                        ?>
                            <tr>
                                <td><?= $key['numEmp'] ?></td>
                                <td><?= $key['civilite'] ?></td>
                                <td><?= $key['nom'] ?></td>
                                <td><?= $key['prenom'] ?></td>
                                <td><?= $key['mail'] ?></td>
                                <td><?= $key['poste'] ?></td>
                                <td><?= $key['design'] ?></td>
                                <td>
                                    <!-- Action modifier -->
                                    <a href="../controller/EmployeController.php?numEmp=<?= $key['numEmp'] ?>&civilite=<?= $key['civilite'] ?>&nom=<?= $key['nom'] ?>&prenom=<?= $key['prenom'] ?>&mail=<?= $key['mail'] ?>&poste=<?= $key['poste'] ?>&lieu=<?= $key['design'] ?>&action=modifier"><img src="../ressources/update-arrow-svgrepo-com.svg" alt=""></a>
                                    <!-- Action supprimer -->
                                    <a href="../controller/EmployeController.php?numEmp=<?= $key['numEmp'] ?>&action=supprimer" class="delete is-medium has-background-danger"></a>
                                </td>
                            </tr>
                        <?php
                            endforeach;
                            }
                            else{ 
                                foreach($affichageTable as $key) :
                        ?>
                    
                                <tr>
                                    <td><?= $key['numEmp'] ?></td>
                                    <td><?= $key['civilite'] ?></td>
                                    <td><?= $key['nom'] ?></td>
                                    <td><?= $key['prenom'] ?></td>
                                    <td><?= $key['mail'] ?></td>
                                    <td><?= $key['poste'] ?></td>
                                    <td><?= $key['design'] ?></td>
                                    <td>
                                        <!-- Action modifier -->
                                        <a href="../controller/EmployeController.php?numEmp=<?= $key['numEmp'] ?>&civilite=<?= $key['civilite'] ?>&nom=<?= $key['nom'] ?>&prenom=<?= $key['prenom'] ?>&mail=<?= $key['mail'] ?>&poste=<?= $key['poste'] ?>&lieu=<?= $key['design'] ?>&action=modifier"><img src="../ressources/update-arrow-svgrepo-com.svg" alt=""></a>
                                        <!-- Action supprimer -->
                                        <a href="../controller/EmployeController.php?numEmp=<?= $key['numEmp'] ?>&action=supprimer" class="delete is-medium has-background-danger"></a>
                                    </td>
                                </tr>
                        <?php   endforeach;
                            }
                        ?>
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
                    <a class="btn1" href="../controller/EmployeController.php">Non</a>
                    <button class="btn2">Oui</button>
                </div>
            <?php }elseif(isset($_GET['action'])  && $_GET['action']=='supprimer'){ ?>
                <i class="fas fa-trash-alt icon_confirm icon_supp"></i>
                <h1>Suppression de données</h1>
                <label>Voulez-vous procéder??</label>
                <div class="btns">
                    <a class="btn1" href="../controller/EmployeController.php">Non</a>
                    <a class="btn_sup" href="../controller/EmployeController.php?numEmp=<?= $_GET['numEmp'] ?>&action=suppression">Oui</a>
                </div>
            <?php } ?>
        </div>
    </div>

        <script src="../js/Modal.js"></script>
        <script src="../lib/jquery/jquery-3.5.1.js"></script>
        <script src="../js/alert.js"></script>

        <script>
            btn_submit_employe = document.querySelector('.btn_submit_employe');
            modal_window = document.querySelector('#content');
            fond_popup_box = document.querySelector('.fond_popup_box');
            btn2 = document.querySelector('.btn2');

            <?php if(isset($_GET['action']) && $_GET['action']=='modifier') { ?>
                btn_submit_employe.innerText = 'Modifier';
                fond_popup_box.classList.toggle('show');

                // $('.alert').css({
                //     "background": "rgb(2, 36, 121)"
                // }); 
                // $('.fa-check-circle').css({
                //     "color": "rgb(121, 137, 208)"
                // }); 
                // $('.message_etat').css({
                //     "color": "rgb(121, 137, 208)"
                // });     
                // $('.close_alert').css({
                //     "background": "rgba(16, 29, 88, 0.5)"
                // }); 
                // $('.fa-times').css({
                //     "color" : "rgb(121, 137, 208)"
                // }); 

                btn2.addEventListener('click', function(){
                    fond_popup_box.classList.toggle('show');
                    modal_window.classList.toggle('is-active');
                });

            <?php }elseif( isset($_GET['action']) && $_GET['action']=='supprimer' ){ ?>
                fond_popup_box.classList.toggle('show');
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
            <?php } ?>
        </script>

    <?php $contenu = ob_get_clean() ?>
    <?php require('base.php'); ?>
<?php 
    }else{
        header('location:../index.php');
    }
?>