<?php
    require('../repository/AffectationRepository.php');

    class NonAffectationController{
        public function index(){
            $af = new AffectationRepository();
            $afficheTable = $af->nonAffecter();
            require('../view/NonAffecterPage.php');
        }
    }

    $n_a_c = new NonAffectationController(); 
    $n_a_c->index();
?>