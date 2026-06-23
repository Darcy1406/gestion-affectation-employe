<?php
    $titre = 'PDF';
    $li5= 'item_nav_charged';
    ob_start();
?>
    <div class="ctn_contenu">
        <div class="box is-marginless ctn_titre_tableau">
            Générer un pdf : 
        </div>
        <!-- <div class="container_btn_open_modal">
            <button class="button is-dark btn_open_modal">Ajouter une affectation</button>
        </div> -->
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
                                <a href="../controller/PdfController.php?numAffect=<?= $key['numAffect'] ?>&numEmp=<?= $key['numEmp'] ?>&action=print">
                                    <i class="fas fa-print"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>

<?php $contenu = ob_get_clean() ?>
<?php require('base.php'); ?>