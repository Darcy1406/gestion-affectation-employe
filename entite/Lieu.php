<?php

    class Lieu{
        private $idLieu;
        private $design;
        private $province;

            // Publique
            
            // idLieu
        public function getIdLieu(){
            return $this->idLieu;
        }
        public function setIdLieu($idLieu){
            return $this->idLieu = $idLieu; 
        }
            // Design
        public function getDesign(){
            return $this->design;
        }
        public function setDesign($design){
            return $this->design = $design; 
        }
            // Province
        public function getProvince(){
            return $this->province;
        }
        public function setProvince($province){
            return $this->province = $province; 
        }


    }

?>