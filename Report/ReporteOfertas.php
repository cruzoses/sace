<?php

App::uses('Sede', 'Model');
App::uses('Curso', 'Model');
App::uses('Oferta', 'Model');
App::uses('Periodo', 'Model');
App::uses('Programa', 'Model');
App::uses('EstudianteCurso', 'Model');
App::uses('ReportesCezpdf', 'Report');

class ReporteOfertas extends ReportesCezpdf{

    private $nSede;
    private $sSede;
    private $aOferta;
    private $nOferta;
    private $sPeriodo;

    public function __construct( $aDatos = array() ) {
        parent::__construct();
        $this->nOferta = $aDatos['Oferta']['id'];
        $this->nSede   = $aDatos['Oferta']['sede_id'];
        $this->aOferta = $this->getOferta();
        $this->sSede   = $this->getSede();
        $this->sPeriodo = $this->getPeriodo();
        $this->aOptions['Content-Disposition'] = 'OfertaAcademica.pdf';
    }

    public function createReport(){
        $this->checkbuffer();
		$oPdf = new Cezpdf('LETTER','portrait');
        $oPdf->tempPath = TMP;
		$oPdf->selectFont('Helvetica.afm');
		$oPdf->ezSetCmMargins(3.6,2.5,3,3);
        $this->encabezado("REPORTE DE OFERTAS ACADEMICAS $this->sSede",$oPdf);
		$oPdf->ezStartPageNumbers(540,50,6,'','',1); 
        $this->showResumen($oPdf);
        $oPdf->ezNewPage();
        $this->showOfertas($oPdf);
        $oPdf->ezStopPageNumbers(1,1);
        $this->cOutPut = $oPdf->ezOutput();
        $cFilePdf = $this->aOptions['Content-Disposition'];
        $this->savePdf( $cFilePdf );
        $cFileName = FULL_BASE_URL .DS. 'files' .DS. 'reportes' .DS. $cFilePdf;        
        $oPdf->ezStream($this->aOptions);
        //return $this->sFilePDF = $cFileName;
    }

    private function showResumen($oPdf){
        $aColumns = array(
            'control'  => '<b>No.</b>',
            'programa' => '<b>Código</b>',
            'codigo'   => '<b>Código</b>',
            'nombre'   => '<b>Nombre de la Aignatura</b>',
            'cantidad' => '<b>Inscritos</b>',
        );
        $nCont = 0;
        $aDatos = $this->loadOfertas();
        foreach ( $aDatos as $key ) {
			$aData[ $nCont ] = array(
                'control'  => $nCont + 1,
                'programa' => trim($key['Programa']['codigo']),
				'codigo'   => trim($key['Asignatura']['codigo']),                
				'nombre'   => trim($key['Asignatura']['nombre']),
                'cantidad' => $this->totalInscritos($key['Curso']['id'])
			);
			$nCont ++;
        }
        $this->aConfig['cols'] = array(
            'control'  => array('justification' => 'center', 'width' => 30),
            'programa' => array('justification' => 'left', 'width' => 70),
            'codigo'   => array('justification' => 'left', 'width' => 70),
            'nombre'   => array('justification' => 'left', 'width' => 280),
            'cantidad' => array('justification' => 'center', 'width' => 50),
        );
        $oPdf->ezTable( $aData, $aColumns,"<b>RESUMEN GENERAL $this->sPeriodo</b>",$this->aConfig);        
    }

    private function showOfertas($oPdf){

        $aProgramas = $this->loadProgramas();
        $nTotal = count($aProgramas) -1;
        $nRow = 0;
        if ($nTotal > 0) {

            while ($nRow <= $nTotal) {
                $sName = $this->getPrograma($aProgramas[$nRow]['Curso']['programa_id']);                
                $aDatos = $this->loadAsignaturas($aProgramas[$nRow]['Curso']['programa_id']);
                if (count($aDatos) > 0) {
                    $this->showAsignaturas( $aDatos, $sName, $oPdf );
                }
                $nRow++;
                if( $nRow <= $nTotal ){
                    //$oPdf->ezNewPage();
                }
            }
        }
    }

    private function showAsignaturas( $aDatos, $sPrograma ,$oPdf){
        $aColumns = array(
            'control' => '<b>No.</b>',
            'codigo'  => '<b>Código</b>',
            'nombre'  => '<b>Nombre de la Aignatura</b>',
            'docente' => '<b>Cédula</b>',
        );
        $nCont = 0;
        foreach ($aDatos as $key ) {
			$aData[ $nCont ] = array(
                'control' => $nCont + 1,
				'codigo' => trim($key['Asignatura']['codigo']),
				'nombre' => trim($key['Asignatura']['nombre']),
                'docente' => $this->FNC( $key['Docente']['cedula'] ), 
			);
			$nCont ++;
        }
        $this->aConfig['cols'] = array(
            'control' => array('justification' => 'center', 'width' => 30),
            'codigo'  => array('justification' => 'left', 'width' => 70),
            'nombre'  => array('justification' => 'left', 'width' => 340),
            'docente' => array('justification' => 'left', 'width' => 60),
        );
        $oPdf->ezTable( $aData, $aColumns,"<b>".$sPrograma.' '.$this->sPeriodo."</b>",$this->aConfig);
    }

    private function loadOfertas(){
        $oModel = new Curso();
        $aResult = $oModel->find('all',array(
            'conditions' => array(
                'Curso.oferta_id' => $this->nOferta,
                'Curso.sede_id' => $this->nSede
            ),
        ));
        return $aResult;
    }    

    private function loadProgramas(){
        $oModel = new Curso();
        $aResult = $oModel->find('all',array(
            'conditions' => array(
                'Curso.oferta_id' => $this->nOferta,
                'Curso.sede_id' => $this->nSede
            ),
            'recursive' => -1,
            'fields' => array('Curso.programa_id'),
            'group' => array('Curso.programa_id'),
            'oder'  => array('Curso.programa_id')
        ));
        return $aResult;
    }

    private function getPrograma($nPrograma){
        $oModel = new Programa();
        $aPrograma = $oModel->getPrograma($nPrograma);
        return $aPrograma['Programa']['nombre'];
    }

    private function loadAsignaturas($nPrograma){
        $oModel = new Curso();
        $aResult = $oModel->find('all',array(
            'conditions' => array(
                'Curso.oferta_id' => $this->nOferta,
                'Curso.sede_id' => $this->nSede,
                'Curso.programa_id' => $nPrograma
            ),
            'oder'  => array('Curso.trayecto_id','Curso.asignatura_id')
        ));
        return $aResult;
    }

    private function getOferta(){
        $oModel = new Oferta();
        $aResult = $oModel->getDatos($this->nOferta, -1);
        return $aResult;
    }

    private function getPeriodo(){
        $oModel = new Periodo();
        $aResult = $oModel->getPeriodo($this->aOferta['Oferta']['periodo_id']);
        return trim($aResult['Periodo']['nombre']);
    }


    private function getSede(){
        $oModel = new Sede();
        $aResult = $oModel->getDatos($this->nSede);
        return trim($aResult['Sede']['nombre']);
    }

    private function totalInscritos($nCurso){
        $oModel = new EstudianteCurso();
        return $oModel->find('count',array(
            'conditions' => array(
                'EstudianteCurso.curso_id' => $nCurso
            )
        ));
    }

}