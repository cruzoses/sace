<?php 
App::uses("Curso","Model");
App::uses("ContenidoCurso","Model");
App::uses("ReportesCezpdf","Report");
class PlanEvaluacion extends ReportesCezpdf{

    private $sFilePDF;
    private $nCurso;
    public function __construct($nCurso) {
        parent::__construct();
        $this->nCurso = $nCurso;
        $this->aOptions['Content-Disposition'] = 'Plan de Evaluacion.pdf';
    }

    public function createReport(){
        $this->checkbuffer();
		$oPdf = new Cezpdf('LETTER','portrait');
        $oPdf->tempPath = TMP;
		$oPdf->selectFont('Helvetica.afm');
		$oPdf->ezSetCmMargins(3.6,2.5,3,3);
        $this->encabezado("PLAN DE EVALUACION",$oPdf);
		$oPdf->ezStartPageNumbers(540,50,6,'','',1); 
        $this->infoCurso($oPdf);
        $this->showDatos($oPdf);
        $oPdf->ezStopPageNumbers(1,1);
        //$this->cOutPut = $oPdf->ezOutput();
        $cFilePdf = $this->aOptions['Content-Disposition'];
        $this->savePdf( $cFilePdf );
        $cFileName = FULL_BASE_URL .DS. 'files' .DS. 'reportes' .DS. $cFilePdf;
        $oPdf->ezStream($this->aOptions);
        return $this->sFilePDF = $cFileName;
    }

    public function infoCurso($oPdf){
        $oModel = new Curso();
        $aResult = $oModel->find('all',array(
            'conditions' => array('Curso.id' => $this->nCurso))
        );
        $aColumns = array(
            //'periodo'  => "<b>PERIODO</b>",
            'codigo'   => "<b>CODIGO</b>",
            'nombre'   => "<b>NOMBRE DE LA ASIGNATURA</b>",
            'creditos' => "<b>CREDITOS</b>",
        );
        $nCont = 0;
		foreach ($aResult as $key ) {
			$aData[ $nCont ] = array(
                //'periodo'  => $key['Periodo']['codigo'],
                'codigo'   => $key['Asignatura']['codigo'],
                'nombre'   => $key['Asignatura']['nombre'],
                'creditos' => $key['Asignatura']['creditos'],
			);
			$nCont ++;
		}
        $oPdf->ezText("<b>PROGRAMA: ".$aResult[0]['Programa']['name']."</b>",8);
        $oPdf->ezSetDy(-2);
        $oPdf->ezText("<b>TRAYECTO: ".$aResult[0]['Trayecto']['nombre']."</b>",8);
        $oPdf->ezSetDy(-2);
        $oPdf->ezText("<b>PERIODO: ".$aResult[0]['Periodo']['name']."</b>",8);
        $oPdf->ezSetDy(-2);
        $this->aConfig['cols'] = array(
            'codigo'   => array('justification' => 'center', 'width' => 80),
            'nombre'   => array('justification' => 'left'),
            'creditos' => array('justification' => 'center', 'width' => 60)
        );
        $oPdf->ezTable( $aData, $aColumns,'', $this->aConfig);
        unset($this->aConfig['cols']);
        return;
    }

    public function showDatos($oPdf){
        $oModel = new ContenidoCurso();
        $aResult = $oModel->find('all',array(
            'conditions' => array('ContenidoCurso.curso_id' => $this->nCurso))
        );
        $aColumns = array(
            'control'    => "<b>No.</b>",
            'fecha'      => "<b>FECHA</b>",
            'contenido'  => "<b>DETALLE DE LA EVALUACION</b>",
			'escala'     => "<b>ESCALA\nDE NOTA</b>",
			'porcentaje' => "<b>PORCENTAJE</b>",
        );
		$nCont = 0;
		foreach ($aResult as $key ) {
			$aData[ $nCont ] = array(
                'control'    => $nCont+1,
                'fecha'      => $key['ContenidoCurso']['fecha'],
                'contenido'  => trim($key['ContenidoCurso']['detalle']),
                'escala'     => $key['ContenidoCurso']['escala'] == 1 ? '1 - 20' : '1 - 100',
                'porcentaje' => $key['ContenidoCurso']['ponderacion'] .'%'
			);
			$nCont ++;
		}
        $this->aConfig['cols'] = array(
            'control'    => array('justification' => 'center', 'width' => 25),
            'fecha'      => array('justification' => 'center', 'width' => 60),
            'escala'     => array('justification' => 'center', 'width' => 50),
            'porcentaje' => array('justification' => 'center', 'width' => 80)
        );
        $oPdf->ezSetDy(-4);
        $oPdf->ezTable( $aData, $aColumns,'', $this->aConfig);
        unset($this->aConfig['cols']);
        return;
    }
}
?>