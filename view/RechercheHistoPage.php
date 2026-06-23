<?php
    $titre = 'Recherche d\'historique entre deux dates';
    ob_start();
?>
 
    <div class="ctn_contenu">
        <div class="box is-marginless ctn_titre_tableau">
            Recherche d'affectation entre deux (2) dates : 
        </div>
        <form class="form_recherche_histo" action="../controller/RechercheHistoController.php" method="get">
            <div class="columns">
                <div class="column is-6">
                    <label for="depart" class="label">Date de commencement : </label>
                    <input type="date" name="commencement" class="">
                </div>
                <div class="column is-6">
                    <label for="arret" class="label">Date de d'arrêt : </label>
                    <input type="date" name="arret" class="">
                </div>
            </div>
            <button type="submit" class="button is-info">Voir</button>
        </form>
        <!-- <div class="container_btn_open_modal">
            <button class="button is-dark btn_open_modal">Ajouter une affectation</button>
        </div> -->
        <div class="container_tableau">
            <?php if( isset($_GET['commencement']) && isset($_GET['arret']) ) { ?>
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
                    <?php foreach($afficheTable as $key) : ?>
                        <tr>
                            <td><?= $key['numAffect'] ?></td>
                            <td><?= $key['numEmp'] ?></td>
                            <td><?= $key['LA'] ?></td>
                            <td><?= $key['LN'] ?></td>
                            <td><?= $key['dateAffect'] ?></td>
                            <td><?= $key['datePriseSevice'] ?></td>
                        </tr>
                    <?php endforeach ?>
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
                            Pour faire une recherhe d'affectation, <strong>borner-vous entre 2 dates</strong>.
                        </p>
                    </div>
                </article>
            <?php } ?>
        </div>
    </div>

<?php $contenu = ob_get_clean() ?>
<?php require('base.php') ?>