<?php
    require('../repository/AffectationRepository.php');
    class AffectationController{
        public function index(){
            $affRep = new AffectationRepository();
            $afficheLieu = $affRep->afficheInfoLieu();
            $afficheTable = $affRep->readAffectation();
            require('../view/AffectationPage.php');
        }

        public function ajoutController(Affectation $a){
            $affRep = new AffectationRepository();
            $afficheTable = $affRep->createAffectation($a);
        }

        public function modifController(Affectation $a){
            $affRep = new AffectationRepository();
            $affRep->updateAffectation($a);
        }

        public function suppController($numAff, $numEmp, $dateAffect){
            $affRep = new AffectationRepository();
            $affRep->deleteAffectation($numAff, $numEmp, $dateAffect);
        }
    }
    $ac = new AffectationController();
    $Aff = new Affectation();

    try{

        if( isset($_POST['numAffect']) && isset($_POST['numEmp']) && isset($_POST['ancienLieu']) && isset($_POST['nouveauLieu']) && isset($_POST['dateAffect']) && isset($_POST['datePriseService'])){
        
            $Aff->setNumAffect($_POST['numAffect']);
            $Aff->setNumEmp($_POST['numEmp']);
            $Aff->setAncienLieu($_POST['ancienLieu']);
            $Aff->setNouveauLieu($_POST['nouveauLieu']);
            $Aff->setDateAffect($_POST['dateAffect']);
            $Aff->setDatePriseService($_POST['datePriseService']);
    
            if( isset($_POST['boutton']) && $_POST['boutton']=='modifier'){
                $ac->modifController($Aff);
            }
            else{
                $ac->ajoutController($Aff);
            }
        }
        elseif( isset($_GET['action']) && $_GET['action']=='suppression' ){
            $ac->suppController($_GET['numAffect'], $_GET['numEmp'], $_GET['dateAffect']);
        }
        $ac->index();
        
    }
    catch(Exception $e){
        echo "Une erreur est survenue";
    }
?>