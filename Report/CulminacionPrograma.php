<?php
App::uses('Firma', 'Model');
App::uses('ReportesCezpdf', 'Report');
class CulminacionPrograma extends ReportesCezpdf{

    private $sFilePDF;
    private $aDatos;

    public function __construct( $aDatos = array() ) {
        parent::__construct();
        $this->aDatos = $aDatos;
    }

    public function createReport(){
        $aEstudiante = $this->aDatos['Estudiante'];
        $sNameFile = "Culminacion".$aEstudiante['cedula'].$this->aDatos['Programa']['codigo'].".pdf";
        $this->aOptions['Content-Disposition'] = $sNameFile;
        $this->checkbuffer();
		$oPdf = new Cezpdf('LETTER','portrait');
        $oPdf->tempPath = TMP;
		$oPdf->selectFont('Helvetica.afm');
		$oPdf->ezSetCmMargins(3.6,2.5,3,3);
        $this->pageHeader($oPdf);
		$oPdf->ezStartPageNumbers(540,50,6,'','',1);
        $this->culminacion($oPdf);
        $oPdf->ezStopPageNumbers(1,1);
        $this->cOutPut = $oPdf->ezOutput();
        $cFilePdf = $this->aOptions['Content-Disposition'];
        $this->savePdf( $cFilePdf );
        $cFileName = FULL_BASE_URL .DS. 'files' .DS. 'reportes' .DS. $cFilePdf;
        //$oPdf->ezStream($this->aOptions); // Mostramos el reporte
        return $this->sFilePDF = $cFileName;
    }

    function pageHeader($oPdf){

        $oImage = WWW_ROOT . "img/Site/headrep.png" ;

        $oHeader = $oPdf->openObject();
        $oPdf->saveState();

        $oPdf->addPngFromFile( $oImage, 30, 740, 540, 30 );
        $oPdf->setLineStyle(2,'round');
		$oPdf->line(30,730,570,730);

        $oPdf->addText(40,50,6,'Este documento fué generado por el usuario; ' . AuthComponent::user('name') );
        $oPdf->line(30,40,570,40);
        $oPdf->line(570,730,570,40);

        $oPdf->restoreState();
		$oPdf->closeObject();
		$oPdf->addObject($oHeader,'all');
        return;
    }
    
    private function culminacion($oPdf){
        $oModel = new Firma();
        $aFirma = $oModel->find('first',array(
            'conditions' => array('Firma.codigo' => 'DIRECTORCE')
        ));
        $sDirec = $aFirma['Firma']['nombres'];
        $sDatos  = $aFirma['Firma']['datos'];
        $sFirma  = $aFirma['Firma']['texto'];
        $nCedula = $this->FNC($this->aDatos['Estudiante']['cedula']);
        $sNombre = $this->aDatos['Estudiante']['name'];
        $sCarrera = $this->aDatos['Programa']['nombre'];
        $nWidth = $oPdf->getTextWidth(12,"CONSTANCIA DE CULMINACION");
        $nPos   = 306 - ($nWidth / 2);
        $oPdf->addText( $nPos,620,12,"<b>CONSTANCIA DE CULMINACION</b>");
        $oPdf->ezSetDy(-120);
        $sText  = "Quien suscribe, $sDatos hace constar por medio de la presente que el ciudadano ";
        $sText .= "<b>$sNombre</b>, titular de la cédula de identidad N.º <b>$nCedula</b>, culminó ";
        $sText .= "satisfactoriamente los estudios de <b>$sCarrera</b>, ";
        $sText .= "y en estos momentos se encuentra en la espera del Acto Académico .";
        $aOptions = array(
            'spacing' => 1.5,
            'justification' => 'full'
        );
        $oPdf->ezText($sText,10,$aOptions);
        $sText =  "Constancia que se expide a petición de la parte interesada en <b>Higuerote el ";
        $sText .= date('d') ." de ". $this->currentMontch( date('m') ) ." de ".date('Y') ."</b>";
        $oPdf->ezSetDy(-50);
        $oPdf->ezText($sText,10,$aOptions);
        $oPdf->ezSetDy(-50);
        $oPdf->ezText('Atentamente,',10,array('justification' => 'center'));
        $oPdf->ezSetDy(-30);
        $aOptions = array(
            'spacing' => 1.5,
            'justification' => 'center'
        );        
        $oPdf->ezText($sFirma,10,$aOptions);
        return;
    }
}