<?php
     require('../repository/LieuRepository.php');
    class LieuController{

        public function index(){
            $lieuRep = new LieuRepository();
            $afficheTable = $lieuRep->readLieu();
            require('../view/LieuPage.php');
        }

        public function ajoutController(Lieu $l){
            $lieuRep = new LieuRepository();
            $lieuRep->createLieu($l);
        }

        public function modifController(Lieu $l){
            $lieuRep = new LieuRepository();
            $lieuRep->updateLieu($l);
        }

        public function suppController($idLieu){
            $lieuRep = new LieuRepository();
            $lieuRep->deleteLieu($idLieu);
        }
    }

    $lc = new LieuController();
    $l = new Lieu();

    try{

        if(isset($_POST['idLieu']) && isset($_POST['design']) && $_POST['province']){
            $l->setIdLieu($_POST['idLieu']);
            $l->setDesign($_POST['design']);
            $l->setProvince($_POST['province']);
            if( isset($_POST['boutton']) && $_POST['boutton']=='modifier' ){
                $lc->modifController($l);    
            }
            else{
                $lc->ajoutController($l);
            }
        }
        elseif (isset($_GET['action']) && $_GET['action']=='suppression') {
            $lc->suppController($_GET['idLieu']);
        }
        
        $lc->index();

    }
    catch(Exception $e){
        echo "Une erreur est survenue";
    }
?>