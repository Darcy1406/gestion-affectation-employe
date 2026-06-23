    <div class="navigation">
        <nav>
            <span class="titre_menu">MENU</span>
            <ul>
                <!-- Accueil -->
                <li class="<?php if(isset($item_nav1)) echo($item_nav1) ?>">
                    <a href="../controller/AccueilController.php">
                        <i class="fas fa-home"></i>
                        Accueil
                    </a>
                </li>
                <!-- Lieu -->
                <li class="<?php if(isset($item_nav2)) echo($item_nav2) ?>">
                    <a href="../controller/LieuController.php">
                            <i class="fas fa-sitemap"></i>
                        Lieu
                    </a>
                </li>
                <!-- Employe -->
                <li class="<?php if(isset($item_nav3)) echo($item_nav3) ?>">
                    <a href="../controller/EmployeController.php">
                        <i class="fas fa-users"></i>
                        Employe
                    </a>
                </li>
                <!-- Affectation -->
                <li class="<?php if(isset($item_nav4)) echo($item_nav4) ?>">
                    <a href="../controller/AffectationController.php">
                        <i class="fas fa-globe"></i>
                        Affectation
                    </a>
                </li>
            </ul>
        </nav>
        <div class="fonctionnalite">
            <span>FONCTIONNALITE</span>
            <ul>
                <!-- PDF -->
                <li class="<?php if(isset($item_nav5)) echo($item_nav5) ?>">
                    <a href="../controller/PdfController.php">
                        <i class="fas fa-file-pdf"></i>
                        PDF
                    </a>
                </li>
                <!-- E-mail -->
                <li class="<?php if(isset($item_nav6)) $item_nav6 ?>">
                    <a href="../controller/EmailController.php">
                        <i class="fas fa-envelope-square"></i>
                        E-mail
                    </a>
                </li>
            </ul>
        </div>
        <div class="ctn_deconnexion">
            <a href="../controller/DeconnexionController.php">
                <span class="icon">
                    <i class="fas fa-sign-out-alt"></i>
                </span>
                Déconnexion
            </a>
        </div>
        <?php require('footer.php') ?>
    </div>