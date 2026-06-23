<?php

    class EmailController{

        public function index(){
            require('../view/EmailPage.php');
        }
        
    }

    require('../lib/PHPMailer/src/Exception.php');
    require('../lib/PHPMailer/src/PHPMailer.php');
    require('../lib/PHPMailer/src/SMTP.php');

    use PHPMailer\PHPMailer\Exception;
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;

    $email = new PHPMailer(true);

    $email->isSMTP();
    $email->SMTPAuth =true;
    $email->Host = 'smtp.gmail.com';
    $email->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $email->Port = 587;
    $email->Username = 'darcyfranklin14@gmail.com';
    $email->Password= 'kpjmpfnsemqtzrvi';

    $email->setFrom('darcyfranklin14@gmail.com');

    $isRes= false;

    try {
        if( isset($_POST['emailTo']) && isset($_POST['sujet']) && isset($_POST['message']) ){

            $email->addAddress($_POST['emailTo']);
            $email->Subject = $_POST['sujet'];
            $email->Body = $_POST['message'];

            $isRes = $email->Send();

            if( $isRes ){
                header('location:http://localhost/Real_php_project/controller/EmailController.php?resultat=success');
            }

        }
    }
    catch (Exception $e) {
        header('location:http://localhost/Real_php_project/controller/EmailController.php?resultat=error');
        return "Erreur sur l'envoie motif : {$email->ErrorInfo}";
    }




    $ec = new EmailController();
    $ec->index();

    // if( isset($_POST['emailTo']) && isset($_POST['sujet']) && isset($_POST['message'])){
    //     $to = $_POST['emailTo'];
    //     $subject = $_POST['sujet'];
    //     $message = $_POST['message'];
    //     $headers = "Content-Type: text/plain; charset=utf-8\r\n";
    //     $headers .= "From: darcyfranklin14@gmail.com\r\n";

    //     if( mail($to, $subject, $message, $headers) ){
    //         echo "Envoie avec succès";
    //     }else{
    //         echo" Erreur sur l'envoie";
    //     }
    // }



?>