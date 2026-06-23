<?php
    $titre = 'Employé_non_affecter';
    // $li5= 'item_nav_charged';
    ob_start();
?>

    <div class="ctn_contenu">
        <div class="box is-marginless ctn_titre_tableau">
            Listes des employés qui n'ont pas encore été affectés : 
        </div>
        <!-- <div class="container_btn_open_modal">
            <button class="button is-dark btn_open_modal">Ajouter une affectation</button>
        </div> -->
        <?php if( $afficheTable != null ) { ?>
            <div class="container_tableau">
            <table class="table is-fullwidth">
                <thead>
                    <tr>
                        <th>Numéro</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($afficheTable as $key) : ?>
                        <tr>
                            <td><?= $key['numEmp'] ?></td>
                            <td><?= $key['nom'] ?></td>
                            <td><?= $key['prenom'] ?></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
            </div>
        <?php }else{ ?>
            <article class="message is-warning message_alert">
                <div class="message-header">
                    <p>
                            Attention :
                    </p>
                    <button class="delete has-background-danger"></button>
                </div>
                <div class="message-body corps_message_warning">
                    <p class="has-text-justified">
                        Tous les employés ont déjà été affectés.
                    </p>
                </div>
            </article>
        <?php } ?>
    </div>

<?php $contenu = ob_get_clean() ?>
<?php require('base.php'); ?>