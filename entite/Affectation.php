<?php

    class Affectation{
        private $numAffect;
        private $numEmp;
        private $ancienLieu;
        private $nouveauLieu;
        private $dateAffect;
        private $datePriseService;

        // NumAffect
        public function getNumAffect(){
            return $this->numAffect;
        }
        public function setNumAffect($numAffect){
            return $this->numAffect = $numAffect;
        }
        // NumEmp
        public function getNumEmp(){
            return $this->numEmp;
        }
        public function setNumEmp($numEmp){
            return $this->numEmp = $numEmp;
        }
        // AncienLieu
        public function getAncienLieu(){
            return $this->ancienLieu;
        }
        public function setAncienLieu($ancienLieu){
            return $this->ancienLieu = $ancienLieu;
        }
        // NouveauLieu
        public function getNouveauLieu(){
            return $this->nouveauLieu;
        }
        public function setNouveauLieu($nouveauLieu){
            return $this->nouveauLieu = $nouveauLieu;
        }
        // dateAffect
        public function getDateAffect(){
            return $this->dateAffect;
        }
        public function setDateAffect($dateAffect){
            return $this->dateAffect = $dateAffect;
        }
        // datePriseService
        public function getDatePriseService(){
            return $this->datePriseService;
        }
        public function setDatePriseService($datePriseService){
            return $this->datePriseService = $datePriseService;
        }
    }

?>