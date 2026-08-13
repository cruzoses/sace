<?php
App::uses("Programa","Model");
App::uses("AsignaturaPrograma","Model");
App::uses("ReportesCezpdf","Report");
class ReporteMallas extends ReportesCezpdf {
    private $sFilePDF;
    private $nId;
    public function __construct($nId) {
        parent::__construct();
        $this->nId = $nId;        
        $this->aOptions['Content-Disposition'] = 'AsignaturasXPrograma.pdf';
    }
    public function createReport(){
        $this->checkbuffer();
		$oPdf = new Cezpdf('LETTER','portrait');
        $oPdf->tempPath = TMP;
		$oPdf->selectFont('Helvetica.afm');
		$oPdf->ezSetCmMargins(3.6,2.5,3,3);
        $this->encabezado("LISTA DE ASIGNATURAS POR PROGRAMA",$oPdf);
		$oPdf->ezStartPageNumbers(540,50,6,'','',1); 
        $this->showDatos($oPdf);
        $oPdf->ezStopPageNumbers(1,1);
        $this->cOutPut = $oPdf->ezOutput();
        $cFilePdf = $this->aOptions['Content-Disposition'];
        $this->savePdf( $cFilePdf );
        $cFileName = FULL_BASE_URL .DS. 'files' .DS. 'reportes' .DS. $cFilePdf;        
        //$oPdf->ezStream($this->aOptions);
        return $this->sFilePDF = $cFileName;
    }
    private function showDatos($oPdf){
        $oPrograma = new Programa();
        $aPrograma = $oPrograma->getPrograma($this->nId);
        $oModel = new AsignaturaPrograma();
        $aMaterias = $oModel->getAsignaturasEnProgramas($this->nId);
        $aColumns = array(
            'trayecto' => '<b>No.</b>',
            'codigo'   => '<b>CODIGO</b>',
            'nombre'   => '<b>NOMBRE DE LA UNIDAD CURRICULAR</b>',
            'creditos' => '<b>CREDITOS</b>',
            'convalida'=> '<b>CONVALIDA</b>'
        );
        $nCont = 0;
        $nTotalCred = 0;
        foreach ($aMaterias as $key ) {
            $aData[ $nCont ] = array(
                'trayecto' => $key['Trayecto']['codigo'],
                'codigo'   => $key['Asignatura']['codigo'],
                'nombre'   => $key['Asignatura']['nombre'],
                'creditos' => $key['Asignatura']['creditos'],
                'convalida'=> $key['Asignatura']['convalidacion']
            );
            $nCont ++;
            $nTotalCred += $key['Asignatura']['creditos'];
        }
        $oPdf->ezTable( $aData,$aColumns,'<b>'.$aPrograma['Programa']['nombre'].'</b>',$this->aConfig);        
        $aColumns = array(
            'asignaturas' => '<b>TOTAL ASIGNATURAS</b>',
            'creditos'    => '<b>TOTAL CREDITOS</b>'
        );
        $aTotales = array(
            array(
                'asignaturas' => $nCont,
                'creditos'    => $nTotalCred
            )
        );
        $this->aConfig['fontSize'] = 8;
        $this->aConfig['cols'] = array(
            'asignaturas' => array('width' => 250),
            'creditos' => array('width' => 250)
        );
        $oPdf->ezTable($aTotales,$aColumns,'',$this->aConfig);        
    }
}
?>