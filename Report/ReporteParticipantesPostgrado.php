<?php

App::uses("Postgrado","Model");
App::uses("PostgradoCurso","Model");
App::uses("PostgradoCursoParticipante","Model");
App::uses("ReportesCezpdf","Report");

class ReporteParticipantesPostgrado extends ReportesCezpdf {
	
	private $nCurso;
    private $sFilePDF;
	
    public function __construct($nCurso) {
        parent::__construct();
		$this->nCurso = $nCurso;
        $this->aOptions['Content-Disposition'] = 'Participantes.pdf';
    }
	
    public function createReport(){
        $this->checkbuffer();
		$oPdf = new Cezpdf('LETTER','portrait');
        $oPdf->tempPath = TMP;
		$oPdf->selectFont('Helvetica.afm');
		$oPdf->ezSetCmMargins(3,3,3,3);
        $this->encabezado("LISTA DE PARTICIPANTES EN POSTGRADO",$oPdf);
        $this->infoCurso($oPdf);
		$oPdf->ezStartPageNumbers(540,50,6,'','',1); 
        $this->showDatos($oPdf);
        $oPdf->ezStopPageNumbers(1,1);
        //$this->cOutPut = $oPdf->ezOutput();
        $cFilePdf = $this->aOptions['Content-Disposition'];
        $this->savePdf( $cFilePdf );
        $cFileName = FULL_BASE_URL .DS. 'files' .DS. 'reportes' .DS. $cFilePdf;        
        $oPdf->ezStream($this->aOptions);
        return $this->sFilePDF = $cFileName;
    }
    
    private function infoCurso($oPdf){
        $oModel = new PostgradoCurso();
        $aCurso = $oModel->findById($this->nCurso);
        $oModel = new Postgrado();
        $aPostgrado = $oModel->find('first',array(
            'conditions' => array(
                'Postgrado.id' => $aCurso['PostgradoOferta']['postgrado_id']
            ),
            'recursive' => -1
        ));
        $oPdf->ezSetDy(-2);
        $oPdf->ezText("<b>PROGRAMA: ".$aPostgrado['Postgrado']['name']."</b>",8);
        $oPdf->ezSetDy(-2);
        $oPdf->ezText("<b>PERIODO: ".$aCurso['PostgradoPeriodo']['name']."</b>",8);
        $oPdf->ezSetDy(-2);
        $oPdf->ezText("<b>ASIGNATURA: ".$aCurso['PostgradoAsignatura']['name']."</b>",8);
        $oPdf->ezSetDy(-2);
        $oPdf->ezText("<b>DOCENTE: ".$aCurso['Docente']['name']."</b>",8);
        return;
    }

    private function showDatos($oPdf){

        $oModel = new PostgradoCursoParticipante();
        $aDatos = $oModel->find('all',array(
            'conditions' => array('PostgradoCursoParticipante.postgrado_curso_id' => $this->nCurso),
            'order' => array('Participante.apellidos','Participante.nombres'),
        ));

        //echo "<pre>" ; print_r($aDatos); echo "</pre>"; exit;

        $aColumns = array(
            'control'    => '<b>No.</b>',
            'cedula'     => '<b>CEDULA</b>',
            'nombres'    => '<b>NOMBRES</b>',
			'apellidos'  => '<b>APELLIDOS</b>',
			'email'      => '<b>CORREO ELECTRONICO</b>',
            'telefonos'  => '<b>TELEFONO</b>',
            'expediente' => '<b>EXPEDIENTE</b>',
            'calificacion' => '<b>NOTA</b>',
        );
		$nCont = 0;
		foreach ($aDatos as $key ) {
			$aData[ $nCont ] = array(
                'control'    => $nCont + 1,
                'cedula'     => $key['Participante']['cedula'],
                'nombres'    => $key['Participante']['nombres'],
                'apellidos'  => $key['Participante']['apellidos'],
                'email'      => $key['Participante']['email'],
                'telefonos'  => $key['Participante']['telefonos'],
                'expediente' => $key['Participante']['expediente'],
                'calificacion' => $key['PostgradoCursoParticipante']['calificacion'],
			);
			$nCont ++;
		}
        $this->aConfig['fontSize'] = 7;
        $this->aConfig['titleFontSize'] = 8;
        $oPdf->ezSetDy(-2);
        $oPdf->ezTable( $aData, $aColumns,'', $this->aConfig);
        return;
    }
}
?>