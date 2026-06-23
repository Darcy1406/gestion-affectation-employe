<?php
    class AccueilController{
        public function index(){
            require('../view/AccueilPage.php');
        }   
    }

    $accueilCont = new AccueilController();
    $accueilCont->index();
?>