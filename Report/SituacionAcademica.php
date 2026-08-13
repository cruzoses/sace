<?php
App::uses('ReportesCezpdf', 'Report');
class SituacionAcademica extends ReportesCezpdf{

    private $sFilePDF;    
    private $aDatos;

    public function __construct( $aDatos = array() ) {
        parent::__construct();
        $this->aDatos = $aDatos;
    }
    
    public function createReport(){        
        $aEstudiante = $this->aDatos['Estudiante'];
        $sNameFile = "Situacion".$aEstudiante['cedula'].$this->aDatos['Programa']['codigo'].".pdf";
        $this->aOptions['Content-Disposition'] = $sNameFile;
        $this->checkbuffer();
		$oPdf = new Cezpdf('LETTER','portrait');
        $oPdf->tempPath = TMP;
		$oPdf->selectFont('Courier.afm');
		$oPdf->ezSetCmMargins(3.6,2.5,3,3);
        $this->encabezado("SITUACION ACADEMICA",$oPdf);
		$oPdf->ezStartPageNumbers(540,50,6,'','',1);
        $this->datosEstudiante($oPdf);
        $this->notasSituacionA($oPdf);
        $this->resumenSituacion($oPdf);
        $oPdf->ezStopPageNumbers(1,1);
        $this->cOutPut = $oPdf->ezOutput();
        $cFilePdf = $this->aOptions['Content-Disposition'];
        $this->savePdf( $cFilePdf );
        $cFileName = FULL_BASE_URL .DS. 'files' .DS. 'reportes' .DS. $cFilePdf;
        //$oPdf->ezStream($this->aOptions); // Mostramos el reporte
        return $this->sFilePDF = $cFileName;
    }

    function pageHeader( $sTitulo,$oPdf ){

        $oImage = WWW_ROOT . "img/Site/headrep.png" ;

        $oHeader = $oPdf->openObject();
        $oPdf->saveState();

        $oPdf->addPngFromFile( $oImage, 30, 740, 540, 30 );
        $oPdf->setLineStyle(2,'round');
		$oPdf->line(30,730,570,730);

        $oPdf->addText(40,50,6,'Este documento fué generado por el usuario; ' . AuthComponent::user('name') );
        $oPdf->line(30,40,570,40);
        $oPdf->line(570,730,570,40);

        $oPdf->restoreState();
		$oPdf->closeObject();
		$oPdf->addObject($oHeader,'all');
        return;
    }

    private function datosEstudiante($oPdf){
        $aEstudiante = $this->aDatos['Estudiante'];
        $aCampos = array(
            'cedula'     => '<b>CEDULA</b>',
            'nombres'    => '<b>NOMBRES</b>',
            'apellidos'  => '<b>APELLIDOS</b>',
            'expediente' => '<b>EXPEDIENTE</b>',
        );
        $aDatos[] = array(
            'cedula'     => $this->FNC($aEstudiante['cedula']),
            'nombres'    => $aEstudiante['nombres'],
            'apellidos'  => $aEstudiante['apellidos'],
            'expediente' => $this->FNE($aEstudiante['expediente'])
        );
        $oPdf->ezTable( $aDatos, $aCampos,"<b>DATOS DEL ESTUDIANTE</b>",$this->aConfig);
        return;
    }

    private function notasSituacionA($oPdf){
        $oPdf->ezSetDy(-10);
        $aColumns = array(
            'trayecto'   => '<b>No.</b>',
            'grupo'      => '<b>GRUPO</b>',
            'creditos'   => '<b>CR</b>',
            'asignatura' => '<b>UNIDAD CURRICULAR</b>',
            'nota'       => '<b>NOTA</b>',
            'periodo'    => '<b>PERIODO</b>',
            'seccion'    => '<b>SECCION</b>'
        );
        $nCont = 0;
        foreach ( $this->aDatos['Asignatura'] as $key ) {
            $aData[ $nCont ] = array(
                'trayecto'   => $key['trayecto'],
                'grupo'      => trim($key['grupo']),
                'creditos'   => $key['creditos'],
                'asignatura' => trim($key['nombre']),
                'nota'       => $this->formateaNota(trim($key['nota'])),
                'periodo'    => trim($key['lapso']),
                'seccion'    => trim($key['seccion']),
            );
            $nCont++;
        }
        $sTitle = trim($this->aDatos['Programa']['nombre']);
        $oPdf->ezTable($aData,$aColumns,"<b>$sTitle</b>",$this->aConfig);
        return;
    }

    private function resumenSituacion($oPdf){
        $oPdf->ezSetDy(-10);
        $aColumns = array(
            0 => "<b>Total\nCréditos</b>",
            1 => "<b>Total\nAsignaturas</b>",
            2 => "<b>Créditos Aprobados</b>",
            3 => "<b>Asignaturas Aprobadas</b>",
            4 => "<b>Indice del Proceso</b>",
            5 => "<b>Porcentaje Aprobado</b>"
        );
        $aDatos = array(
            array(
                0 => $this->aDatos['Resultado']['totcre'],
                1 => $this->aDatos['Resultado']['totasi'],
                2 => $this->aDatos['Resultado']['creapr'],
                3 => $this->aDatos['Resultado']['asiapr'],
                4 => number_format($this->aDatos['Resultado']['indpro'],4),
                5 => number_format($this->aDatos['Resultado']['porapr'],2)."%"
            )
        );
        $this->aConfig['cols'] = array(
            0 => array('justification' => 'center', 'width' => 80),
            1 => array('justification' => 'center', 'width' => 80),
            2 => array('justification' => 'center', 'width' => 80),
            3 => array('justification' => 'center', 'width' => 80),
            4 => array('justification' => 'center', 'width' => 80),
            5 => array('justification' => 'center', 'width' => 80)
        );
        $oPdf->ezTable( $aDatos, $aColumns,"<b>RESUMEN</b>",$this->aConfig);
        return;
    }
}