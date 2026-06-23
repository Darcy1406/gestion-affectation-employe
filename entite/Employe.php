<?php
    class Employe{
        private $numEmp;
        private $civilite;
        private $nom;
        private $prenom;
        private $mail;
        private $poste;
        private $idLieu;

            // Fonction numEmp
        public function getNumEmp(){
            return $this->numEmp;
        }
        public function setNumEmp($numEmp){
            return $this->numEmp = $numEmp;
        }
        // Fonction civilite
        public function getCivilite(){
            return $this->civilite;
        }
        public function setCivilite($civilite){
            return $this->civilite = $civilite;
        }
        // Fonction nom
        public function getNom(){
            return $this->nom;
        }
        public function setNom($nom){
            return $this->nom = $nom;
        }
        // Fonction prenom
        public function getPrenom(){
            return $this->prenom;
        }
        public function setPrenom($prenom){
            return $this->prenom = $prenom;
        }
        // Fonction mail
        public function getMail(){
            return $this->mail;
        }
        public function setMail($mail){
            return $this->mail = $mail;
        }
        // Fonction poste
        public function getPoste(){
            return $this->poste;
        }
        public function setPoste($poste){
            return $this->poste = $poste;
        }
        // Fonction lieu
        public function getIdLieu(){
            return $this->idLieu;
        }
        public function setIdLieu($idLieu){
            return $this->idLieu = $idLieu;
        }
    }
?>