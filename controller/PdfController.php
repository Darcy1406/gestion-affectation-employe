<?php
    require('../repository/AffectationRepository.php');

    class PdfController{
        public function index(){
            $affRep = new AffectationRepository();
            $afficheTable = $affRep->readAffectation();
            require('../view/PdfPage.php');
        }

        public function genererPdf($numAff, $numEmp){
            require('../lib/fpdf.php');

            // $affectation = new Affectation();
            $affectationRep = new AffectationRepository();
            $tab = $affectationRep->infoPDF($numAff, $numEmp);
        
            $nomLieu = $affectationRep->info2PDF($numAff, $numEmp);
            $pdf = new FPDF('L', 'cm', 'A4');
            $pdf->AddPage();
            // titre
            $pdf->SetFont('helvetica','B',17);
            $pdf->Cell(0, 2, utf8_decode('Arrêté N° ' . $tab['id'] . ' du ' . $tab['dateAffect']), 0, '','C');
    
            // Contenu
            $pdf->SetFont('helvetica','',17);
            $texte1 = utf8_decode('Mr ' . $tab['nom'] . ' ' . $tab['prenom'] .', qui occupe le poste de '. $tab['poste']);
            $texte2 = utf8_decode('à '. $nomLieu[0] . ' est affecté à '. $nomLieu[1] .' pour compter de la date de prise de service');
            $texte3 = utf8_decode('du ' . $tab['datePriseSevice'] . '.');
            $texte4 = utf8_decode('Le présent communiqué sera enregistré et communiqué partout ou bien sera');
            
            // Affichage du contenu
            $pdf->Cell(27.5, 5, $pdf->Text(2, 5, $texte1), $pdf->Text(2, 6, $texte2),$pdf->Text(2, 7, $texte3));
            $pdf->Cell(27.5, 3, $pdf->Text(2, 9, $texte4));
            $pdf->close();
            $pdf->output('I', 'affectation'. $tab['prenom'] .'.pdf');
        }
    }
    $pc = new PdfController();
    
    try{
        if( isset($_GET['action']) && $_GET['action']=='print'){
            $pc->genererPdf($_GET['numAffect'], $_GET['numEmp']);
        }
        $pc->index();
    }
    catch(Exception $e){
        echo "Nous avons rencontrer une sur la génération du pdf";
        echo($e);
    }
?>