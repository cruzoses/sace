<?php

App::uses('Postgrado','Model');
App::uses('Participant','Model');
App::uses('ReportesCezpdf', 'Report');

class SituacionPostgrado extends ReportesCezpdf{

    private $sFilePDF;    
    private $nPostgradoId;
    Private $nParticipanteId;

    public function __construct( $nPostgradoId = null, $nParticipanteId = null ) {
        parent::__construct();
        $this->nPostgradoId     = $nPostgradoId;
        $this->nParticipanteId = $nParticipanteId;
    }

    public function createReport(){
        $sNameFile = "SituacionAcademica.pdf";
        $this->aOptions['Content-Disposition'] = $sNameFile;
        $this->checkbuffer();
		$oPdf = new Cezpdf('LETTER','portrait');
        $oPdf->tempPath = TMP;
		$oPdf->selectFont('Courier.afm');
		$oPdf->ezSetCmMargins(3.6,2.5,3,3);
        $this->encabezado("SITUACION ACADEMICA",$oPdf);
		$oPdf->ezStartPageNumbers(540,50,6,'','',1);
        $this->showParticipante($oPdf);
        $this->showSituacion($oPdf);
        $oPdf->ezStopPageNumbers(1,1);
        $this->cOutPut = $oPdf->ezOutput();
        $cFilePdf = $this->aOptions['Content-Disposition'];
        $this->savePdf( $cFilePdf );
        $cFileName = FULL_BASE_URL .DS. 'files' .DS. 'reportes' .DS. $cFilePdf;
        $oPdf->ezStream($this->aOptions); // Mostramos el reporte        
    }

    private function showParticipante($oPdf){
        $oModel = new Participante();
        $aParticipante = $oModel->getDatos($this->nParticipanteId);
        $aCampos = array(
            'cedula'     => '<b>CEDULA</b>',
            'nombres'    => '<b>NOMBRES</b>',
            'apellidos'  => '<b>APELLIDOS</b>',
            'expediente' => '<b>EXPEDIENTE</b>',
        );
        $aDatos[] = array(
            'cedula'     => $this->FNC( $aParticipante['Participante']['cedula'] ),
            'nombres'    => $aParticipante['Participante']['nombres'],
            'apellidos'  => $aParticipante['Participante']['apellidos'],
            'expediente' => $this->FNE($aParticipante['Participante']['expediente'])
        );
        $oPdf->ezTable( $aDatos, $aCampos,"<b>DATOS DEL ESTUDIANTE</b>",$this->aConfig);
        return;
    }

    private function showSituacion($oPdf){
        $oPdf->ezSetDy(-10);
        $aColumns = array(
            'trayecto'   => '<b>No.</b>',
            'codigo'     => '<b>CODIGO</b>',
            'asignatura' => '<b>NOMBRE DE LA UNIDAD CURRICULAR</b>',
            'creditos'   => '<b>CR</b>',
            'nota'       => '<b>NOTA</b>',
            'periodo'    => '<b>PERIODO</b>',
            'seccion'    => '<b>SECCION</b>'
        );
        $nCont = 0;
        $aDatos = $this->loadData();
        foreach ( $aDatos as $key ) {
            $aData[ $nCont ] = array(
                'trayecto'   => $key['SituacionParticipante']['postgrado_trayecto_id'],
                'codigo'     => $key['PostgradoAsignatura']['codigo'],
                'asignatura' => $key['PostgradoAsignatura']['nombre'],
                'creditos'   => $key['PostgradoAsignatura']['creditos'],
                'nota'       => $key['SituacionParticipante']['calificacion'],
                'periodo'    => $key['PostgradoPeriodo']['codigo'],
                'seccion'    => $key['SituacionParticipante']['seccion']
            );
            $nCont++;
        }
        $sTitle = trim( $this->infoPostgrado() );
        $oPdf->ezTable( $aData, $aColumns,"<b>$sTitle</b>",$this->aConfig);
    }

    public function loadData(){
        $oModel = new Participante();
        $aResult = $oModel->getSituacion($this->nPostgradoId,$this->nParticipanteId);
        return $aResult;
    }

    private function infoPostgrado(){
        $oModel = new Postgrado();
        $aResult = $oModel->getDatos($this->nPostgradoId);
        return $aResult['Postgrado']['nombre'];
    }

}