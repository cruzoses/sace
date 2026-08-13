<?php 

App::uses('Estudiante', 'Model');
App::uses('ReportesCezpdf', 'Report');

class HistorialAcademico extends ReportesCezpdf{

    private $id;
    private $aDatos;
    private $sFilePDF;    

    public function __construct( $id, $aDatos ) {
        parent::__construct();
        $this->id = $id;
        $this->aDatos = $aDatos;
    }

    public function createReport(){
        $this->checkbuffer();
		$oPdf = new Cezpdf('LETTER','portrait');
        $oPdf->tempPath = TMP;
		$oPdf->selectFont('Helvetica.afm');
		$oPdf->ezSetCmMargins(3.6,2.5,3,3);
        $this->encabezado('HISTORIAL ACADEMICO',$oPdf);
		$oPdf->ezStartPageNumbers(540,50,6,'','',1);
        $nCont = 0;
        $oModel = new Estudiante();
        $aPeriodos = $this->loadPeriodos();
        $aResultado = $this->loadRendimiento();
        $aEstudiante = $oModel->getDatos($this->id,-1);
        $sNameFile = "Historico".$aEstudiante['Estudiante']['cedula'].".pdf";
        $this->aOptions['Content-Disposition'] = $sNameFile;
        while ($nCont < count($aPeriodos) ) {
            $nId = $aPeriodos[$nCont]['id'];
            $sCodigo = $aPeriodos[$nCont]['codigo'];
            $sNombre = $aPeriodos[$nCont]['nombre'];
            $this->showEstudiante($aEstudiante, $oPdf);
            $this->showPeriodo($sCodigo,$sNombre,$aEstudiante,$oPdf);
            $aDatos = array_filter($aResultado, function($v) use ($nId) {
                return $v['Historico']['periodo_id'] == $nId;
            });
            $this->detalle($sCodigo,$sNombre,$aDatos,$oPdf);
            if( $nCont < count($aPeriodos) -1 ){
                $oPdf->ezNewPage(); 
            }
            unset($oHeader);
            unset($aDatos);
            $nCont++;
        }
        $oPdf->ezStopPageNumbers(1,1);
        $this->cOutPut = $oPdf->ezOutput();
        $cFilePdf = $this->aOptions['Content-Disposition'];
        $this->savePdf( $cFilePdf );
        $cFileName = FULL_BASE_URL .DS. 'files' .DS. 'reportes' .DS. $cFilePdf;
        //$oPdf->ezStream($this->aOptions);
        return $this->sFilePDF = $cFileName;
    }

    private function pageHeader( $sTitulo, $oPdf ){

        $oImage = WWW_ROOT . "img/Site/headrep.png" ;

        $oHeader = $oPdf->openObject();
        $oPdf->saveState();

        $oPdf->addPngFromFile( $oImage, 30, 740, 540, 30 );

        $oPdf->addText( 40,720,12,"<b>".Configure::read('Universidad.Siglas')."</b>");

        $nWidth = $oPdf->getTextWidth(11,$sTitulo);
        $nPos   = 306 - ($nWidth / 2);
        $oPdf->addText( $nPos,720,12,"<b>".$sTitulo."</b>");
        
        $oPdf->addText(500,730,8,"Fecha: ".date("d-m-Y")); // Agregar la Fecha
		$oPdf->addText(500,720,8,"Hora : ".date("h:i a")); // Agregar la Hora

		$oPdf->line(30,715,570,715);

        $oPdf->addText(40,50,6,'Este documento fué generado por el usuario; ' . AuthComponent::user('name') );
        $oPdf->line(30,40,570,40);

        $oPdf->restoreState();
		$oPdf->closeObject();
		$oPdf->addObject($oHeader,'all');
        return;
    }

    private function showEstudiante($aEstudiante, $oPdf){
        $aCampos = array(
            'cedula'     => '<b>CEDULA</b>',
            'nombres'    => '<b>NOMBRES</b>',
            'apellidos'  => '<b>APELLIDOS</b>',
            'expediente' => '<b>EXPEDIENTE</b>',
        );
        $aDatos[] = array(
            'cedula'     => $this->FNC($aEstudiante['Estudiante']['cedula']),
            'nombres'    => $aEstudiante['Estudiante']['nombres'],
            'apellidos'  => $aEstudiante['Estudiante']['apellidos'],
            'expediente' => $this->FNE($aEstudiante['Estudiante']['expediente'])
        );
        $oPdf->ezTable( $aDatos, $aCampos,"<b>DATOS DEL ESTUDIANTE</b>",$this->aConfig);
        return;
    }
    private function showPeriodo($sCodigo,$sNombre,$aEstudiante,$oPdf){
        return;
    }

	private function detalle($sCodigo,$sNombre,$aDatos,&$oPdf){
		$oPdf->ezSetDy(-12);
		$aColumnas = array(
            'codigo'   => '<b>Código</b>',
			'nombre'   => '<b>Nombre de la Asignatura</b>',
            'creditos' => '<b>Créditos</b>',
			'nota'     =>'<b>Nota</b>',
			'seccion'  =>'<b>Sección</b>'
        );
		$aConfig = array(
            'showHeadings' => 1,   // Mostrar encabezados
			'fontSize' => 8,       // Tamaño de Letras
			'titleFontSize' => 10, // Tamaño de Letras de los títulos
			'showLines' => 1,      // Mostrar Líneas
			'shaded'    => 0,      // Sombra entre líneas
			'width'     => 500,    // Ancho de la tabla
			'maxWidth'  => 500,    // Ancho Máximo de la tabla
			'xOrientation' =>'center', // Orientación de la tabla
			'outerLineThickness' => 0.5,
			'innerLineThickness' => 0.5,
			'cols' => array(
                'codigo'   => array('justification' =>'left','width'=>60),
				'nombre'   => array('justification' =>'left','width'=>260),
				'creditos' => array('justification' =>'center','width'=>60),
				'nota'     => array('justification' =>'center','width'=>60),
				'seccion'  => array('justification' =>'center','width'=>60)
            )
        );
        $nPos = 0;
        $nTotalCre = 0; $nTotalCreA = 0; $nTotalAsi = 0; $nTotalAsiA = 0;
        foreach ($aDatos as $key ) {
            $aData[$nPos] = array(
                'codigo'   => $key['Asignatura']['codigo'],
                'nombre'   => $key['Asignatura']['nombre'],
                'creditos' => $key['Asignatura']['creditos'],
                'nota'     => $key['Historico']['calificacion'],
                'seccion'  => $key['Historico']['seccion']
            );
            if( $key['Historico']['calificacion'] == 'A' ){
                $nTotalAsiA ++;
                $nTotalCreA += $key['Asignatura']['creditos'];
            } elseif( $key['Historico']['calificacion'] >= $key['Periodo']['nota_minima']){
                $nTotalAsiA ++;
                $nTotalCreA += $key['Asignatura']['creditos'];
            }
            $nTotalAsi++;
            $nTotalCre += $key['Asignatura']['creditos'];
            $nPos++;
        }        
		$oPdf->ezTable($aData,$aColumnas,"<b>PERIODO: $sCodigo - $sNombre</b>",$aConfig);
        $aData = array(
            array(
                'totcre' => '<b>Total Créditos:</b>'.' '.$nTotalCre.'',
                'totasi' => '<b>Total Asignaturas:</b>'.' '.$nTotalAsi.'',
                'creapr' => '<b>Créditos Aprobados:</b>'.' '.$nTotalCreA.'',
                'asiapr' => '<b>Asignaturas Aprobadas:</b>'.' '.$nTotalAsiA.''
            )
        );
        $aColumna = array('totcre' => '', 'totasi' => '', 'creapr' => '', 'asiapr' => '');
		$aConfig = array(
            'showHeadings'=>0, // Mostrar encabezados
			'fontSize' => 8, // Tamaño de Letras
			'titleFontSize' => 10,  // Tamaño de Letras de los títulos
			'showLines'=>1, // Mostrar Líneas
			'shaded'=>2, // Sombra entre líneas
			'shadeCol'=>array((249/255),(249/255),(249/255)), // Color de la sombra
			'shadeCol2'=>array((249/255),(249/255),(249/255)), // Color de la sombra
			'outerLineThickness'=>0.5,
			'innerLineThickness' =>0.5,
			'width'=>500, // Ancho de la tabla
			'maxWidth'=>500, // Ancho Máximo de la tabla
			'xOrientation'=>'center', // Orientación de la tabla
			'cols'=>array(
                'totcre'=>array('justification'=>'center','width'=>125), // Justificación y ancho de la columna
				'totasi'=>array('justification'=>'center','width'=>125),
                'creapr'=>array('justification'=>'center','width'=>125),
                'asiapr'=>array('justification'=>'center','width'=>125)
            )
        );
        $oPdf->ezSetDy(-12);
        $oPdf->ezTable($aData, $aColumna,"<b>Resumen Académico</b>",$aConfig);
	}

    private function resumen($nTotalCre, $nTotalCreA, $nTotalAsi, $nTotalAsiA, $oPdf){
        $aData = array(
            array(
                'totcre' => '<b>Total Créditos:</b>'.' '.$nTotalCre.'',
                'totasi' => '<b>Total Asignaturas:</b>'.' '.$nTotalAsi.'',
                'creapr' => '<b>Créditos Aprobados:</b>'.' '.$nTotalCreA.'',
                'asiapr' => '<b>Asignaturas Aprobadas:</b>'.' '.$nTotalAsiA.''
            )
        );
        $aColumna = array('totcre' => '', 'totasi' => '', 'creapr' => '', 'asiapr' => '');
		$aConfig = array(
            'showHeadings'=>0, // Mostrar encabezados
			'fontSize' => 8, // Tamaño de Letras
			'titleFontSize' => 10,  // Tamaño de Letras de los títulos
			'showLines'=>1, // Mostrar Líneas
			'shaded'=>2, // Sombra entre líneas
			'shadeCol'=>array((249/255),(249/255),(249/255)), // Color de la sombra
			'shadeCol2'=>array((249/255),(249/255),(249/255)), // Color de la sombra
			'outerLineThickness'=>0.5,
			'innerLineThickness' =>0.5,
			'width'=>500, // Ancho de la tabla
			'maxWidth'=>500, // Ancho Máximo de la tabla
			'xOrientation'=>'center', // Orientación de la tabla
			'cols'=>array(
                'totcre'=>array('justification'=>'center','width'=>125), // Justificación y ancho de la columna
				'totasi'=>array('justification'=>'center','width'=>125),
                'creapr'=>array('justification'=>'center','width'=>125),
                'asiapr'=>array('justification'=>'center','width'=>125)
            )
        );
        $oPdf->ezTable($aData, $aColumna,'Resumen Académico',$aConfig);
    }

    private function loadPeriodos(){
		$nCont = 0;
		$aTemp = array();
		foreach ($this->aDatos as $key) {
			$nId = $key['Periodo']['id'];
			if( false === array_search($nId,array_column($aTemp,'id'))) {
				$aTemp[$nCont] = $key['Periodo'];
				$nCont++;
			}
		}
		return $aTemp;
    }
    
    private function loadRendimiento(){
		$nCont = 0;
		$aTemp = array();
		foreach ($this->aDatos as $key) {
			$nId = $key['Historico']['id'];
			if( false === array_search($nId,array_column($aTemp,'id'))) {
				$aTemp[$nCont]['Asignatura'] = $key['Asignatura'];
                $aTemp[$nCont]['Historico'] = $key['Historico'];
                $aTemp[$nCont]['Periodo'] = $key['Periodo'];
				$nCont++;
			}
		}
		return $aTemp;
    }
}
