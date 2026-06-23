<?php
    $titre = 'Historique d\'un employé';
    ob_start();
?>

    <div class="ctn_contenu">
        <div class="box is-marginless ctn_titre_tableau">
            Histoique d'un employé : 
        </div>
        <div class="ctn_form_histo_employe">
            <form action="">
                <!-- <label for="prenom" class="label">Prénom : </label> -->
                <input type="text" name="prenom" placeholder="Entrer le prénom de l'employé"> 
                <button type="submit" class="button is-info">Voir</button>   
            </form>
        </div>
        <!-- <div class="container_btn_open_modal">
            <button class="button is-dark btn_open_modal">Ajouter une affectation</button>
        </div> -->
        <div class="container_tableau">
            <?php if( isset($_GET['prenom']) && !empty($_GET['prenom']) ) { ?>
                <table class="table is-fullwidth">
                <thead>
                    <tr>
                        <th>Numéro d'affectation</th>
                        <th>Numéro de l'employé</th>
                        <th>Ancien Lieu</th>
                        <th>Nouveau lieu</th>
                        <th>Date d'affectation</th>
                        <th>Date prise de service</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if( isset($_GET['prenom']) ){
                            foreach($afficheTable as $key) :
                    ?>
                        <tr>
                            <td><?= $key['numAffect'] ?></td>
                            <td><?= $key['numEmp'] ?></td>
                            <td><?= $key['LA'] ?></td>
                            <td><?= $key['LN'] ?></td>
                            <td><?= $key['dateAffect'] ?></td>
                            <td><?= $key['datePriseSevice'] ?></td>
                        </tr>
                    <?php
                            endforeach;
                        }
                    ?>
                </tbody>
                </table>
            <?php
                }
                else{
            ?>
                <article class="message is-info message_alert">
                    <div class="message-header">
                        <p>
                            Notification :
                        </p>
                        <button class="delete has-background-danger"></button>
                    </div>
                    <div class="message-body corps_message">
                        <p class="has-text-justified">
                            Veuillez entrer le <strong>prénom</strong> de l'employé pour voir ses historiques d'affectation si <strong>celui-ci était déjà affecté</strong>.
                        </p>
                    </div>
                </article>
            <?php } ?>
        </div>
    </div>

<?php $contenu = ob_get_clean() ?>
<?php require('base.php') ?>