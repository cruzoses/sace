<?php
App::uses("Periodo","Model");
App::uses("ReportesCezpdf","Report");
class ReportePeriodos extends ReportesCezpdf {
    private $sFilePDF;
    public function __construct() {
        parent::__construct();
        $this->aOptions['Content-Disposition'] = 'Lista de Periodos.pdf';
    }

    public function createReport(){
        $this->checkbuffer();
		$oPdf = new Cezpdf('LETTER','portrait');
        $oPdf->tempPath = TMP;
		$oPdf->selectFont('Helvetica.afm');
		$oPdf->ezSetCmMargins(3.6,2.5,3,3);
        $this->encabezado("REPORTE DE PERIODOS ACADEMICOS",$oPdf);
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
        $oModel = new Periodo();
        $aPeriodos = $oModel->getFieldsForReport();
        $aColumns = array(
            'codigo' => '<b>CODIGO</b>',
            'nombre' => '<b>NOMBRE DE PERIODO ACADEMICO</b>',
			'inicio' => '<b>FECHA DE INICIO</b>',
			'cierre' => '<b>FECHA DE CIERRE</b>'
        );
		$nCont = 0;
		foreach ($aPeriodos as $key ) {
			$aData[ $nCont ] = array(
				'codigo' => $key['Periodo']['codigo'],
				'nombre' => $key['Periodo']['nombre'],
				'inicio' => $key['Periodo']['inicio'],
				'cierre' => $key['Periodo']['cierre']
			);
			$nCont ++;
		}
        $oPdf->ezTable( $aData, $aColumns,'', $this->aConfig);
    }
}
?>