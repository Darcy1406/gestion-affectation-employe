<?php
    require('../repository/AffectationRepository.php');

    class HistoEmpController{
        public function index(){
            if( isset($_GET['prenom']) ){
                $af = new AffectationRepository();
                $afficheTable = $af->voirEmployeAffecter($_GET['prenom']);
            }
            require('../view/HistoEmpPage.php');
        }
    }

    $h_e_c = new HistoEmpController();
    $h_e_c->index();
?>