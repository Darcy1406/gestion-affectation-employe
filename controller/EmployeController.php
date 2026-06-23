<?php
    require('../repository/EmployeRepository.php');

    class EmployeController{
        public function index(){
            $empRep = new EmployeRepository();

            $afficheLieu = $empRep->afficheInfoLieu();
            $affichageTable = $empRep->readEmploye();
            if( isset($_GET['recherche']) ){
                $afficheRecherche = $empRep->rechercheEmploye($_GET['recherche']);
            }
            require('../view/EmployePage.php');
        }

        public function ajoutController(Employe $e){
            $empRep = new EmployeRepository();
            $affichageTable = $empRep->createEmploye($e);
        }

        public function modifController(Employe $e){
            $empRep = new EmployeRepository();
            $affichageTable = $empRep->updateEmploye($e);
        }

        public function suppController($numEmp){
            $empRep = new EmployeRepository();
            $empRep->deleteEmploye($numEmp);
        }
    }
    
    $ec = new EmployeController();
    $e = new Employe();

    try{

        if(isset($_POST['numEmp']) && isset($_POST['civilite']) && isset($_POST['nom']) && isset($_POST['prenom']) && isset($_POST['email']) && isset($_POST['poste']) && isset($_POST['idLieu'])){
        
            $e->setNumEmp($_POST['numEmp']);
            $e->setCivilite($_POST['civilite']);
            $e->setNom($_POST['nom']);
            $e->setPrenom($_POST['prenom']);
            $e->setMail($_POST['email']);
            $e->setPoste($_POST['poste']);
            $e->setIdLieu($_POST['idLieu']);
            if( isset($_POST['boutton']) && $_POST['boutton']=='modifier'){
                $ec->modifController($e);
            }
            elseif( isset( $_POST['boutton'] ) && $_POST['boutton']=='ajouter' ){
                $ec->ajoutController($e);
            }
        }
        elseif(isset($_GET['action']) && $_GET['action']=='suppression'){
            $ec->suppController($_GET['numEmp']);
        }

        $ec->index();

    }
    catch(Exception $e){
        echo "Une erreur est survenue";
    }
    
?>