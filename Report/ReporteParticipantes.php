<?php

App::uses("Curso","Model");
App::uses("Docente","Model");
App::uses("EstudianteCurso","Model");
App::uses("ReportesCezpdf","Report");

class ReporteParticipantes extends ReportesCezpdf {
	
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
        $this->encabezado("LISTA DE ESTUDIANTES PARTICIPANTES EN CURSO",$oPdf);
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
        $oModel = new Curso();
        $aCurso = $oModel->findById($this->nCurso);
        $oModel = new Docente();
        if( count( $aTemp = explode(' ',$aCurso['Curso']['docentes']) ) == 1){
            $aDocente = $oModel->findByCedula( $aCurso['Curso']['docentes']);
        } else {
            $aDocente = $aCurso['Curso']['docentes'];
        }
        $oPdf->ezSetDy(-2);
        $oPdf->ezText("<b>PROGRAMA: ".$aCurso['Programa']['name']."</b>",8);
        $oPdf->ezSetDy(-2);
        $oPdf->ezText("<b>PERIODO: ".$aCurso['Periodo']['name']."</b>",8);
        $oPdf->ezSetDy(-2);
        $oPdf->ezText("<b>ASIGNATURA: ".$aCurso['Asignatura']['name']."</b>",8);
        $oPdf->ezSetDy(-2);
        if( is_array($aDocente) ){
            $oPdf->ezText("<b>DOCENTE: ".$aDocente['Docente']['name']."</b>",8);
        }else {
            $oPdf->ezText("<b>DOCENTES: ".$aDocente."</b>",8);
        }
        return;
    }

    private function showDatos($oPdf){

        $oModel = new EstudianteCurso();
        $aDatos = $oModel->find('all',array(
            'conditions' => array('EstudianteCurso.curso_id' => $this->nCurso),
            'order' => array('Estudiante.apellidos','Estudiante.nombres'),
        ));

        $aColumns = array(
            'control'    => '<b>No.</b>',
            'cedula'     => '<b>CEDULA</b>',
            'nombres'    => '<b>NOMBRES</b>',
			'apellidos'  => '<b>APELLIDOS</b>',
			'email'      => '<b>CORREO ELECTRONICO</b>',
            'telefonos'  => '<b>TELEFONO</b>',
            'expediente' => '<b>EXPEDIENTE</b>',
            'registro'   => '<b>ID No.</b>'
        );
		$nCont = 0;
		foreach ($aDatos as $key ) {
			$aData[ $nCont ] = array(
                'control'    => $nCont + 1,
                'cedula'     => $key['Estudiante']['cedula'],
                'nombres'    => $key['Estudiante']['nombres'],
                'apellidos'  => $key['Estudiante']['apellidos'],
                'email'      => $key['Estudiante']['email'],
                'telefonos'  => $key['Estudiante']['telefonos'],
                'expediente' => $key['Estudiante']['expediente'],
                'registro'   => $key['Estudiante']['id'],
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