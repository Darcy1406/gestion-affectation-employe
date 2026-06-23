<?php
require('../entite/Lieu.php');
require('../config/Db.php');

    class LieuRepository{

        public function createLieu(Lieu $l){
            $db = new Db();

            $db->connexion()->exec("insert into lieu values('". $l->getIdLieu() . "', '". $l->getDesign() ."', '" . $l->getProvince() . "')");
        }   
        
        public function readLieu(){
            $db = new Db();

            $requete = "SELECT * FROM lieu";
            $clients = array();
            $resultat = $db->connexion()->query($requete);
            $l = array();
            $l = $resultat->fetchAll(PDO::FETCH_ASSOC);
            return $l;
        }
        // Update
        public function updateLieu(Lieu $l){
            $db = new Db();
            $requete = "update lieu set design='". $l->getDesign() ."', province='". $l->getProvince() ."' where idLieu='". $l->getIdLieu() ."'";
            $db->connexion()->exec($requete);
        }
        // Delete
        public function deleteLieu($idLieu){
            $db = new Db();
            $requete = "delete from lieu where idLieu = '". $idLieu . "'";
            $db->connexion()->exec($requete);
        }

        public function recupereInfoModif($idLieu){
            $db = new Db();
            $requete = "select * from lieu where idLieu ='". $idLieu ."'";
            $PdoStat = $db->connexion()->query($requete);
            $res = $PdoStat->fetchAll(PDO::FETCH_ASSOC);
            return $res;
        }
    }

?>