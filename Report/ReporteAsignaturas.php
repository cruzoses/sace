<?php

App::uses('Asignatura','Model');
App::uses('ReportesCezpdf','Report');

class ReporteAsignaturas extends ReportesCezpdf{

    private $sFilePDF;

    public function __construct() {
        parent::__construct();
        $this->aOptions['Content-Disposition'] = 'Lista de Asignaturas.pdf';
    }

    public function createReport(){
        $this->checkbuffer();
		$oPdf = new Cezpdf('LETTER','portrait');
        $oPdf->tempPath = TMP;
		$oPdf->selectFont('Helvetica.afm');
		$oPdf->ezSetCmMargins(3.6,2.5,3,3);
        $this->encabezado("LISTA DE ASIGNATURAS",$oPdf);
		$oPdf->ezStartPageNumbers(540,50,6,'','',1); 
        $this->showDatos($oPdf);
        $oPdf->ezStopPageNumbers(1,1);
        $this->cOutPut = $oPdf->ezOutput();
        $cFilePdf = $this->aOptions['Content-Disposition'];
        $this->savePdf( $cFilePdf );
        $cFileName = FULL_BASE_URL .DS. 'files' .DS. 'reportes' .DS. $cFilePdf;        
        //$oPdf->ezStream($this->aOptions); // Mostramos el reporte
        return $this->sFilePDF = $cFileName;
    }

    private function pageHeader( $oPdf ){

        $oImage = WWW_ROOT . "img/Site/headrep.png" ;

        $oHeader = $oPdf->openObject();
        $oPdf->saveState();

        $oPdf->addPngFromFile( $oImage, 30, 740, 540, 30 );

        $oPdf->addText( 40,720,12,"<b>".Configure::read('Universidad.Siglas')."</b>");

        $nWidth = $oPdf->getTextWidth(11,"LISTA DE ASIGNATURAS");
        $nPos   = 306 - ($nWidth / 2);
        $oPdf->addText( $nPos,720,12,"<b>LISTA DE ASIGNATURAS</b>");
        
        $oPdf->addText(500,730,8,"Fecha: ".date("d-m-Y")); // Agregar la Fecha
		$oPdf->addText(500,720,8,"Hora : ".date("h:i a")); // Agregar la Hora

		$oPdf->line(40,715,570,715);

        $oPdf->addText(40,50,6,'Este documento fué generado por el usuario; ' . AuthComponent::user('name') );
        $oPdf->line(40,40,570,40);

        $oPdf->restoreState();
		$oPdf->closeObject();
		$oPdf->addObject($oHeader,'all');
        return;
    }
    
    private function showDatos($oPdf){
        $oModel = new Asignatura();
        $aMaterias = $oModel->getFieldsForReport();
        $aColumns = array(
            'codigo'    => '<b>CODIGO</b>',
            'nombre'    => '<b>NOMBRE DE LA UNIDAD CURRICULAR</b>',
			'creditos'  => '<b>CREDITOS</b>',
			'condicion' => '<b>CONDICION</b>'
        );
		$nCont = 0;
		foreach ( $aMaterias as $key ) {
			$aData[ $nCont ] = array(
				'codigo'    => $key['Asignatura']['codigo'],
				'nombre'    => $key['Asignatura']['nombre'],
				'creditos'  => $key['Asignatura']['creditos'],
				'condicion' => $key['Asignatura']['activa'] ? 'ACTIVA' : 'INACTIVA'
			);
			$nCont ++;
		}
        $oPdf->ezTable( $aData, $aColumns,'', $this->aConfig);
    }
}