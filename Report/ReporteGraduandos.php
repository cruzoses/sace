<?php

App::uses('Acto', 'Model');
App::uses('Carrera', 'Model');
App::uses('Estudiante', 'Model');
App::uses('Programa', 'Model');
App::uses('Graduando', 'Model');
App::uses('ReportesCezpdf', 'Report');

class ReporteGraduandos extends ReportesCezpdf{

    private $nId;
    private $nRango;
    private $nReporte;
    private $nCarrera;
    private $sGraduandos;
    private $nIntitucion;
    private $sIntitucion;
    private $aCarrerasTSU = array(76,78,87,80,82,85,89);
	private $aCarrerasING = array(77,79,88,81,83,86,84,90);

    public function __construct( $aData = array() ) 
    {
        parent::__construct();    
        $this->nId = $aData['promocion'];
        $this->nReporte = $aData['reporte'];
        $this->nRango   = $aData['rango'];
        $this->nCarrera = $aData['carrera'];
        $this->nIntitucion = $aData['institucion'];
        $this->sInstitucion = Configure::read('aInstituciones')[$this->nIntitucion];
        $aRangos = array( 1 => 'TECNICOS SUPERIORES', 2=> 'LICENCIADOS / INGENIEROS');
        $this->sGraduandos = $aRangos[$this->nRango];
    }

    public function createReport()
    {        
        switch ($this->nReporte) {
            case 1:
                $sTitulo = "LISTA DE GRADUANDOS ".$this->sInstitucion." POR INDICE";
                break;
            case 2:
                $sTitulo = "LISTA DE GRADUANDOS ".$this->sInstitucion." POR CARRERA E INDICE";
                break;            
            default:
                $sTitulo = "LISTA DE GRADUANDOS";
                break;
        }
        $sNameFile = "Lista de Graduandos".time().".pdf";
        $this->aOptions['Content-Disposition'] = $sNameFile;
        $this->checkbuffer();
		$oPdf = new Cezpdf('LETTER','portrait'); // Instancia de la clase PDF
        $oPdf->tempPath = TMP;
		$oPdf->selectFont('Helvetica.afm');      // Seleccionamos el tipo de letra
		$oPdf->ezSetCmMargins(3.6,2.5,3,3);      // Configuración de los margenes en centímetros        
        $this->encabezado($sTitulo,$oPdf);
		$oPdf->ezStartPageNumbers(540,50,6,'','',1); // Insertar el número de página

        if ($this->nReporte == 1) {
            $this->listaPorIndices($oPdf);            
        } else {
            $this->listaPorCarrera($oPdf);
        }

        $oPdf->ezStopPageNumbers(1,1);    // Detenemos la impresión de los números de página
        $this->cOutPut = $oPdf->ezOutput();
        $cFilePdf = $this->aOptions['Content-Disposition'];
        $this->savePdf( $cFilePdf );
        $cFileName = FULL_BASE_URL .DS. 'files' .DS. 'reportes' .DS. $cFilePdf;
        $oPdf->ezStream($this->aOptions); // Mostramos el reporte
        return $this->sFilePDF = $cFileName;
    }

    private function listaPorCarrera($oPdf)
    {
        $oModel = new Acto();
        $aPromo = $oModel->getPromocion($this->nId);
        $sNombre = $aPromo['Acto']['nombre'];

        $oModel = new Graduando();
        $aCarreras  = $oModel->getCarrerasInActo($this->nIntitucion,$this->nId,$this->nCarrera);        
        $nCont = 0;
        $nTotal = count($aCarreras);
        if ($nTotal == 0) {
            return;
        }
        while ( $nCont < $nTotal ) {
            $nCarrera  = $aCarreras[$nCont]['Graduando']['carrera_id'];
            $oModel = new Carrera();
            $aCarrera = $oModel->getCarrera($nCarrera);
            $sCarrera = $aCarrera['Carrera']['nombre'];
            $oModel = new Graduando();
            $aGraduandos = $oModel->getActoAndCarrera($this->nIntitucion,$this->nId,$nCarrera);
            $oHeader = $oPdf->openObject();
            $this->cabezera($sNombre, $oHeader, $oPdf);
            $nRow = 0;
            $aDatos = array();
            foreach ($aGraduandos as $key ) {
                $aDatos[$nRow] = array(
                    'control'    => $nRow + 1,
                    'cedula'     => $this->FNC($key['Estudiante']['cedula']),
                    'nombres'    => $key['Estudiante']['name'],
                    'expediente' => $this->FNE($key['Estudiante']['expediente']),
                    'programa'   => $key['Programa']['codigo'],
                    'indice'     => number_format($key['Graduando']['indice'],4),
                );
                $nRow++;
                if ($nRow < count($aGraduandos) ) {
                    //$oPdf->ezNewPage();
                }                
            }
            $this->detalle($oPdf, $aDatos, $sCarrera);
            $oPdf->stopObject($oHeader);
            if ($nCont < $nTotal-1 ) {
                $oPdf->ezNewPage();
            }
            $nCont++;
        }
        return;        
    }

    private function listaPorIndices($oPdf)
    {
        $oModel = new Acto();
        $aPromo = $oModel->getPromocion($this->nId);
        $sNombre = trim( $aPromo['Acto']['nombre'] ) ;
        $sCarrera = "";
        if ($this->nCarrera != "") {
            $oModel = new Carrera();
            $aCarrera = $oModel->getCarrera($this->nCarrera);
            $sCarrera = $aCarrera['Carrera']['nombre'];
        }
        $aGraduandos = $this->selectGraduandos(); //$oModel->getActoAndIndice($this->nIntitucion,$this->nId,$this->nCarrera);
        $oHeader = $oPdf->openObject();
        $this->cabezera($sNombre, $oHeader, $oPdf);
        $nRow = 0;
        $aDatos = array();
        //echo "<pre>"; print_r($aGraduandos); echo "</pre>"; die();
        foreach ($aGraduandos as $key ) 
        {
            $aDatos[$nRow] = array(
                'control'    => $nRow + 1,
                'cedula'     => $this->FNC($key['Estudiante']['cedula']),
                'nombres'    => $key['Estudiante']['name'],
                'expediente' => $this->FNE($key['Estudiante']['expediente']),
                'programa'   => $key['Programa']['codigo'],
                'indice'     => number_format($key['Graduando']['indice'],4),
            );
            $nRow++;
        }
        $this->detalle($oPdf, $aDatos, $sCarrera);
        $oPdf->stopObject($oHeader);
        return;        
    }    

    private function cabezera($sNombre, $oHeader, $oPdf)
    {
		$oPdf->saveState();
        $oPdf->setColor(0.9,0.9,0.9);
        $oPdf->setColor(0,0,0);

        $nWidth = $oPdf->getTextWidth(10,$this->sGraduandos);
        $nPos   = 306 - ($nWidth / 2);
        $oPdf->addText($nPos,702,10,'<b>'.$this->sGraduandos.'</b>');

        $nWidth = $oPdf->getTextWidth(10,$sNombre);
        $nPos   = 306 - ($nWidth / 2);
        $oPdf->addText($nPos,690,10,'<b>'.$sNombre.'</b>');
		$oPdf->restoreState();
		$oPdf->closeObject();
		$oPdf->addObject($oHeader,'all');        
    }

    private function detalle($oPdf, $aDatos, $sCarrera)
    {
		$aColumnas = array(
            'control'    => '<b>No.</b>',
			'cedula'     => '<b>Cédula</b>',
			'nombres'    => '<b>Apellidos y Nombres</b>',
			'expediente' => '<b>Expediente</b>',
            'programa'   => '<b>Programa</b>',
			'indice'     => '<b>Indice</b>'
        );
		$aConfig = array(
            'showHeadings' => 1, 
			'fontSize' => 8, 
			'titleFontSize' => 10,
			'showLines' => 1,
			'shaded' => 0,
			'width'  => 500,
			'maxWidth' =>500,
			'xOrientation' => 'center',
			'outerLineThickness' => 0.5,
			'innerLineThickness' => 0.5,
			/*'cols' => array(
                'control'    => array('justification' =>' center','width' => 30),
				'cedula'     => array('justification' => 'center','width' => 60),
				'nombres'    => array('justification' => 'left','width' => 230),
				'expediente' => array('justification' => 'left','width' => 90),
                'programa'   => array('justification' => 'left','width' => 90),
				'indice'     => array('justification' => 'right','width' => 90)
            )*/
        );
        
        if ( $sCarrera != "" ) 
        {
            $oPdf->ezTable($aDatos,$aColumnas,'<b>'.$sCarrera.'</b>',$aConfig);
        } else {
            $oPdf->ezTable($aDatos,$aColumnas,'',$aConfig);
        }
        return;
    }

    private function selectGraduandos()
    {
        $oModel = new Graduando();
        $aConditions = array( 'Graduando.acto_id' => $this->nId );
        if ( $this->nCarrera != "" ) {
            $aConditions['Graduando.carrera_id'] = $this->nCarrera;
        }else{
            $aConditions['Graduando.carrera_id IN'] = ($this->nRango == 1) ? $this->aCarrerasTSU :  $this->aCarrerasING;
        }
        return $oModel->find('all', array(
            'conditions' => $aConditions,
            'order'      => array( 'Graduando.indice DESC' ),
            'recursive'  => 0
        ));        
    }
}