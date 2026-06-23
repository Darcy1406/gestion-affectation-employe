<?php
    require('../entite/Affectation.php');
    require('../config/Db.php');

    class AffectationRepository{
        // Create
        public function createAffectation(Affectation $a){
            $db = new Db();
            $requete = "insert into affectation(numAffect, numEmp, ancienLieu, nouveauLieu, dateAffect, datePriseSevice) values('". $a->getNumAffect() ."', '". $a->getNumEmp() ."', '". $a->getAncienLieu() ."', '". $a->getNouveauLieu() ."', '". $a->getDateAffect() ."', '". $a->getDatePriseService() ."')";
            $db->connexion()->exec($requete);
        }
        // Read
        public function readAffectation(){

            $db = new Db();
            $requete = "select numAffect, numEmp, LA, LN, dateAffect, datePriseSevice from affectation join(select lieu.idLieu ida, l.idLieu idn, lieu.design LA, l.design LN from lieu cross join lieu as l)as lieux on ancienLieu = ida AND nouveauLieu = idn";
            $PDOStat = $db->connexion()->query($requete);
            $tab = array();
            $tab = $PDOStat->fetchAll(PDO::FETCH_ASSOC);
            return $tab;
        }
        // Update
        public function updateAffectation(Affectation $a){
            $db = new Db();
            $requete = "update affectation set AncienLieu='". $a->getAncienLieu() ."', NouveauLieu='". $a->getNouveauLieu() ."', dateAffect='". $a->getDateAffect() ."', datePriseSevice='". $a->getDatePriseService() ."' where numAffect='". $a->getNumAffect() ."' and numEmp='". $a->getNumEmp() ."'";
            $db->connexion()->exec($requete);
        }
        // Delete
        public function deleteAffectation($numAff, $numEmp, $dateAffect){
            $db = new Db();
            $requete = "delete from affectation where numAffect='". $numAff ."' and numEmp='". $numEmp ."' and dateAffect ='". $dateAffect . "'";
            $db->connexion()->exec($requete);
        }

        // Voir la liste des affectations entre deux dates
        public function rechercheAffectation($dateDeb, $dateFin){

            $db = new Db();
            $requete = "select numAffect, numEmp, LA, LN, dateAffect, datePriseSevice from affectation join(select lieu.idLieu ida, l.idLieu idn, lieu.design LA, l.design LN from lieu cross join lieu as l)as lieux on ancienLieu = ida AND nouveauLieu = idn where dateAffect between '". $dateDeb ."' and '". $dateFin ."'";
            $PDOStat = $db->connexion()->query($requete);
            $tab = array();
            $tab = $PDOStat->fetchAll(PDO::FETCH_ASSOC);
            return $tab;
        }

        // Voir la listes des employés pas encore affectés
        public function nonAffecter(){

            $db = new Db();
            $requete = "select employe.numEmp, employe.nom, employe.prenom from employe left outer join affectation on employe.numEmp = affectation.numEmp where numAffect is null";
            $PDOStat = $PDOStat = $db->connexion()->query($requete);
            $tab = array();
            $tab = $PDOStat->fetchAll(PDO::FETCH_ASSOC);
            return $tab;
        }

        // Historique d'affectation d'un employé
        public function voirEmployeAffecter($prenom){
            $db = new Db();

            $tab1 = array();
            $tab2 = array();
            // Récupérer le numéro de l'employé
            $requete1 = "select NumEmp from employe where Prenom = '". $prenom ."'";
            $PDOStat1 = $db->connexion()->query($requete1);

            foreach($PDOStat1->fetchAll(PDO::FETCH_ASSOC) as $key1){
                $tab1[] = $key1['NumEmp'];
            }
            //Afficher l'historique d'affectation de l'employé
            if( !(empty($tab1)) ){
                $requete2 = "select numAffect, numEmp, LA, LN, dateAffect, datePriseSevice from affectation join(select lieu.idLieu ida, l.idLieu idn, lieu.design LA, l.design LN from lieu cross join lieu as l)as lieux on ancienLieu = ida AND nouveauLieu = idn where numEmp='". $tab1[0] ."'";
                $PDOStat2 = $db->connexion()->query($requete2);
                $tab2 = $PDOStat2->fetchAll(PDO::FETCH_ASSOC);
            }
            return $tab2;
        }

        // Pour afficher les informations de la table lieu dans un formulaire de l'employé
        public function afficheInfoLieu(){
            $db = new Db();
            $requete = "SELECT * FROM lieu ORDER BY idLieu ASC";
            $clients = array();
            $resultat = $db->connexion()->query($requete);
            $c = array();
            $c = $resultat->fetchAll(PDO::FETCH_ASSOC);
            return $c;
        }

        // Les requetes pour avoir les info utiles dans la génération du PDF
        public function infoPDF($numAff, $numEmp){
            $db = new Db();
            $requete = "select employe.nom, employe.prenom, employe.poste, affectation.ancienLieu, affectation.nouveauLieu, affectation.dateAffect, affectation.datePriseSevice, affectation.id from affectation join employe on affectation.numEmp = employe.numEmp where affectation.numAffect='". $numAff ."' and affectation.numEmp='". $numEmp ."'";

            $PDOStat = $db->connexion()->query($requete);
            return $PDOStat->fetch(PDO::FETCH_ASSOC);
        }
        public function info2PDF($numAff, $numEmp){
            $db = new Db();
            $requete = "select LA, LN from affectation join(select lieu.idLieu ida, l.idLieu idn, lieu.design LA, l.design LN from lieu cross join lieu as l)as lieux on ancienLieu = ida AND nouveauLieu = idn where affectation.numAffect='". $numAff ."' and affectation.numEmp='". $numEmp ."'";
            $PDOStat = $db->connexion()->query($requete);
            $tab = array();
            foreach( $PDOStat->fetchAll(PDO::FETCH_ASSOC) as $key){
                $tab = array($key['LA'], $key['LN']);
            }
            return $tab;

        }
        // --- --- --- ---
    }
?>