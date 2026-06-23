<?php
    /*
        $dns = 'SGBD:host=url;dbname = name_db';
    */

    // $pdo = new PDO($dns, $username, $password);

    class Db{
        private const HOST = "localhost";
        private const DBNAME = "gesaffectation";
        private const USER = "root";
        private const PASSWORD = "";
        private const DNS = "mysql:host=". Db::HOST . ";dbname=". Db::DBNAME;

        public function __construct(){
            
        }

        function connexion(){
            $pdo = new PDO(Db::DNS, Db::USER, Db::PASSWORD);
            if(!($pdo)){
                echo("Connexion échouée");
            }

            return $pdo;

        }
    }

?>