<?php
    require('../entite/Employe.php');
    require('../config/Db.php');

    class EmployeRepository{
        // Create
        public function createEmploye(Employe $e){
            $db = new Db();
            $db->connexion()->exec("insert into employe values('". $e->getNumEmp() ."', '". $e->getCivilite() ."', '". $e->getNom() ."', '". $e->getPrenom() ."', '". $e->getMail() ."', '". htmlentities($e->getPoste()) ."', '". $e->getIdLieu() ."')");

        }
        // Read
        public function readEmploye(){
            $db = new Db();
            $requete = "select employe.numEmp, employe.civilite, employe.nom, employe.prenom, employe.mail, employe.poste, lieu.design from employe join lieu on employe.idLieu = lieu.idLieu order by employe.numEmp asc";
            $PDOStat = $db->connexion()->query($requete);
            $e = array();
            $e = $PDOStat->fetchAll(PDO::FETCH_ASSOC);
            return $e;
        }

        // Update
        public function updateEmploye(Employe $e){
            // Instance de classe Db
            $db = new Db();
            // Requete sql
            $requete = "update employe set civilite='". $e->getCivilite() ."', nom='". $e->getNom() ."', prenom='". $e->getPrenom() ."', mail='". $e->getMail() ."', poste='". $e->getPoste() ."', idLieu='". $e->getIdLieu() ."' where numEmp='". $e->getNumEmp() ."'";
            // Execution de la requete sql
            $db->connexion()->exec($requete);

        }

        // Delete
        public function deleteEmploye($numEmp){
            $db = new Db();
            $requete = "delete from employe where numEmp='". $numEmp ."'";
            $db->connexion()->exec($requete);
        }

        // Research
        public function rechercheEmploye($chaine){
            $db = new Db();
            $requete = "select employe.numEmp, employe.civilite, employe.nom, employe.prenom, employe.mail, employe.poste, lieu.design from employe join lieu on employe.idLieu = lieu.idLieu where nom like '%". $chaine ."%' or prenom like '%". $chaine ."%' ";
            $PDOStat = $db->connexion()->query($requete);
            $e = array();
            $e = $PDOStat->fetchAll(PDO::FETCH_ASSOC);
            return $e;
        }

        // Pour afficher les informations de la table lieu dans un formulaire de l'employé
        public function afficheInfoLieu(){
            $db = new Db();
            $requete = "SELECT * FROM lieu";
            $clients = array();
            $resultat = $db->connexion()->query($requete);
            $c = array();
            $c = $resultat->fetchAll(PDO::FETCH_ASSOC); 
            return $c;
        }

    }
?>