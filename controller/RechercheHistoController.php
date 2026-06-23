<?php
    require('../repository/AffectationRepository.php');
    class RechercheHistoController{
        public function index(){
            $affRep = new AffectationRepository();
            if( isset($_GET['commencement']) && isset($_GET['arret']) ){
                $afficheTable = $affRep->rechercheAffectation($_GET['commencement'], $_GET['arret']);
            }
            require('../view/RechercheHistoPage.php');
        }
    }

    $r_h_c = new RechercheHistoController();
    $r_h_c->index();
?>