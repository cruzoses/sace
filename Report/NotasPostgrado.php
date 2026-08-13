<?php

App::uses('Firma','Model');
App::uses('Postgrado','Model');
App::uses('Participante','Model');
App::uses('Security', 'Utility');
App::uses('ReportesCezpdf', 'Report');
App::import('Vendor','Barcode39',array('file' => 'Barcode39' .DS. 'Barcode39.php'));

class NotasPostgrado extends ReportesCezpdf{

    private $sTitulo, $sFilePDF, $sFilePNG;
    private $nIndice, $nCreditos;
    private $nPostgradoId, $nParticipanteId;
    private $aPostgrado, $aParticipante, $aSituacion, $aFirma;

    public function __construct( $nPostgradoId = null, $nParticipanteId = null ) {
        parent::__construct();
        $this->nPostgradoId    = $nPostgradoId;
        $this->nParticipanteId = $nParticipanteId;
        $this->loadData();
        $this->generateQR();
    }

    public function createReport(){
        
        $sNameFile = "Notas".$this->aParticipante['Participante']['cedula']."Certificadas.pdf";
        $this->aOptions['Content-Disposition'] = $sNameFile;
        $this->checkbuffer();
		$oPdf = new Cezpdf('LETTER','portrait');
        $oPdf->tempPath = TMP;
		$oPdf->selectFont('Helvetica.afm');
		$oPdf->ezSetCmMargins(3.6,2.5,3,3);
        $this->encabezado("CONSTANCIA DE CERTIFICACION DE NOTAS",$oPdf);
		$oPdf->ezStartPageNumbers(540,50,6,'','',1);        
        $this->certificacion($oPdf);
        $oPdf->ezNewPage();
        $this->sHowNotas($oPdf);
        $this->indiceacademico($oPdf);
        $oPdf->ezNewPage();
        $this->condiciones($oPdf);
        $oPdf->ezStopPageNumbers(1,1);
        $this->cOutPut = $oPdf->ezOutput();
        $cFilePdf = $this->aOptions['Content-Disposition'];
        $this->savePdf( $cFilePdf );
        $cFileName = FULL_BASE_URL .DS. 'files' .DS. 'reportes' .DS. $cFilePdf;
        //$oPdf->ezStream($this->aOptions); // Mostramos el reporte
        return $this->sFilePDF = $cFileName;
    }

    function encabezado( $sTitulo,$oPdf ){

        $oImage = WWW_ROOT . "img/Site/headrep.png" ;

        $oHeader = $oPdf->openObject();
        $oPdf->saveState();

        $oPdf->addPngFromFile( $oImage, 30, 740, 540, 30 );
        $oPdf->setLineStyle(2,'round');
		$oPdf->line(30,730,570,730);

        $oPdf->addText(40,50,6,'Este documento fué generado por el usuario: ' . AuthComponent::user('name') );
        $oPdf->line(30,40,570,40);
        $oPdf->line(570,730,570,40);

        $oPdf->restoreState();
		$oPdf->closeObject();
		$oPdf->addObject($oHeader,'all');
        return;
    }

    private function certificacion($oPdf){
        $oPdf->addPngFromFile( $this->sFilePNG, 30, 670, 50, 50 );
        $oPdf->addPngFromFile( $this->sFilePNG, 500, 670, 50, 50 );
        $sRector = $this->aFirma['Firma']['nombres'];
        $sDatos  = $this->aFirma['Firma']['datos'];
        $sFirma  = $this->aFirma['Firma']['texto'];
        $nCedula = $this->FNC($this->aParticipante['Participante']['cedula']);
        $sNombre = $this->aParticipante['Participante']['full'];        
        $sPostgrado = $this->aPostgrado['Postgrado']['nombre'];
        $nWidth = $oPdf->getTextWidth(12,"CONSTANCIA DE CERTIFICACION DE NOTAS");
        $nPos   = 306 - ($nWidth / 2);
        $oPdf->addText( $nPos,620,12,"<b>CONSTANCIA DE CERTIFICACION DE NOTAS</b>");
        $oPdf->ezSetDy(-120);
        $sText  = "Quien suscribe, $sDatos certifica que el (la) ciudadano (a) ";
        $sText .= "<b>$sNombre</b>, titular de la cédula de identidad N.º <b>$nCedula</b>, cuyo registro ";
        $sText .= "académico consta que obtuvo las calificaciones anexas en el presente documento ";
        $sText .= "en el Programa Nacional de Formación Avanzado <b>$sPostgrado</b>.";
        $aOptions = array(
            'spacing' => 1.5,
            'justification' => 'full'
        );
        $oPdf->ezText($sText,10,$aOptions);
        $sText =  "Constancia que se expide a petición de la parte interesada en <b>Higuerote el ";
        $sText .= date('d') ." de ". $this->currentMontch( date('m') ) ." de ".date('Y') ."</b>";
        $oPdf->ezSetDy(-50);
        $oPdf->ezText($sText,10,$aOptions);
        $oPdf->ezSetDy(-50);
        $oPdf->ezText('Atentamente,',10,array('justification' => 'center'));
        $oPdf->ezSetDy(-30);
        $aOptions = array(
            'spacing' => 1.5,
            'justification' => 'center'
        );
        $oBc = new Barcode39($this->aParticipante['Participante']);
        $oPdf->ezText($sFirma,10,$aOptions);
        return;
    }

    private function showNotas($oPdf){
        $nCedula = $this->FNC($this->aParticipante['Participante']['cedula']);
        $sNombre = $this->aParticipante['Participante']['full'];
        $sPostgrado = $this->aPostgrado['Postgrado']['nombre'];
        $aColumns = array(
            'trayecto'   => '<b>No</b>',
            'codigo'     => '<b>Código</b>',
            'asignatura' => '<b>Unidad Curricular</b>',
            'creditos'   => '<b>CR</b>',            
            'nota'       => '<b>Nota</b>',
            'letras'     => '<b>En Letras</b>',
            //'cursada'    => '<b>Cur</b>',
            'periodo'    => '<b>Período</b>',
            //'lapso'      => '<b>Lapso</b>'
        );        
        $nCont = 0;
        $sNota = 0;
        $this->nCreditos = 0;
        foreach ( $this->aSituacion as $key ) {
            $aData[ $nCont ] = array(
                'trayecto'   => $key['SituacionParticipante']['postgrado_trayecto_id'],
                'codigo'     => $key['PostgradoAsignatura']['codigo'],
                'asignatura' => $key['PostgradoAsignatura']['nombre'],
                'creditos'   => $key['PostgradoAsignatura']['creditos'],
                'nota'       => $key['SituacionParticipante']['calificacion'],
                'letras'     => $this->notaenletras($key['SituacionParticipante']['calificacion']),
                //'cursada'    => '', //$key['cursada'],
                'periodo'    => $key['PostgradoPeriodo']['codigo'],
                //'lapso'      => '', //$key['lapso'],
            );
            $sNota += $aData[ $nCont ]['nota'];
            $this->nCreditos += $aData[ $nCont ]['creditos'];
            $nCont++;
        }
        $this->nIndice = $sNota / count($this->aSituacion);
        $oPdf->addPngFromFile( $this->sFilePNG, 30, 670, 50, 50 );
        $oPdf->addPngFromFile( $this->sFilePNG, 500, 670, 50, 50 );
        $this->sTitulo = $this->tituloObtenido();
        $nWidth = $oPdf->getTextWidth(12,"CONSTANCIA DE CERTIFICACION DE NOTAS");
        $nPos   = 306 - ($nWidth / 2);
        $oPdf->addText( $nPos,680,12,"<b>CONSTANCIA DE CERTIFICACION DE NOTAS</b>");
        $oPdf->addText( 30,655,10,"<b>CEDULA: $nCedula</b>");
        $oPdf->addText( 30,645,10,"<b>NOMBRES Y APELLIDOS: $sNombre</b>");
        $oPdf->addText( 30,635,10,"<b>$this->sTitulo $sPostgrado</b>");        
        $aConfig = array(
            'showHeadings' => 1,   // Mostrar encabezados
            'fontSize' => 7,       // Tamaño de Letras
            'titleFontSize' => 10, // Tamaño de Letras de los títulos
            'showLines' => 0,      // Mostrar Líneas
            'shaded'    => 0,      // Sombra entre líneas
            'width'     => 550,    // Ancho de la tabla
            'maxWidth'  => 550,    // Ancho Máximo de la tabla
            'xOrientation' =>'center', // Orientación de la tabla
            'outerLineThickness' => 0.5,
            'innerLineThickness' => 0.5,
            'cols' => array(
                'trayecto'   => array('justification' =>'center','width'=> 20),
                'codigo'     => array('justification' =>'left','width'=> 60),
                'asignatura' => array('justification' =>'left','width'=> 280),
                'creditos'   => array('justification' =>'center','width'=> 30),
                'nota'       => array('justification' =>'center','width'=> 30),
                'letras'     => array('justification' =>'left','width'=> 60),
                //'cursada'    => array('justification' =>'center','width'=> 23),
                'periodo'    => array('justification' =>'left','width'=> 70),
                //'lapso'      => array('justification' =>'left','width'=> 110),
            )
        );
        $oPdf->ezSetDy(-70);
        $oPdf->ezTable($aData, $aColumns,"",$aConfig);
        unset($aData);
        return;
    }

    private function indiceacademico($oPdf){
        $aTitles = array(
            0 => "<b>Total\n Créditos</b>",
            1 => "<b>Total\n Asignaturas</b>",
            2 => "<b>Créditos\n Aprobados</b>",
            3 => "<b>Asignaturas\n Aprobadas</b>",
            4 => "<b>Indice\n del Proceso</b>",
            5 => "<b>Eficiencia\n del Proceso</b>",
            6 => "<b>Porcentaje\n Aprobado</b>",
        );
        $nEfi = $this->nIndice * 100 / 20;
        $aResult[] = array(
            0 => $this->nCreditos,
            1 => count($this->aSituacion),
            2 => $this->nCreditos,
            3 => count($this->aSituacion),
            4 => number_format($this->nIndice,4),
            5 => number_format($nEfi,2)."%",
            6 => number_format(100,2)."%",
        );
        $aConfig = array(
            'showHeadings' => 1,   // Mostrar encabezados
            'fontSize' => 8,       // Tamaño de Letras
            'titleFontSize' => 8, // Tamaño de Letras de los títulos
            'showLines' => 0,      // Mostrar Líneas
            'shaded'    => 0,      // Sombra entre líneas
            'width'     => 525,    // Ancho de la tabla
            'maxWidth'  => 525,    // Ancho Máximo de la tabla
            'xOrientation' =>'center', // Orientación de la tabla
            'outerLineThickness' => 0.5,
            'innerLineThickness' => 0.5,
            'cols' => array(
                0 => array('justification' => 'center', 'width' => 75),
                1 => array('justification' => 'center', 'width' => 75),
                2 => array('justification' => 'center', 'width' => 75),
                3 => array('justification' => 'center', 'width' => 75),
                4 => array('justification' => 'center', 'width' => 75),
                5 => array('justification' => 'center', 'width' => 75),
                6 => array('justification' => 'center', 'width' => 75)
            )
        );
        $oPdf->ezSetDy(-20);
        $oPdf->ezTable( $aResult, $aTitles,"<b>RESUMEN ACADEMICO</b>",$aConfig);
        return;
    }

    private function condiciones($oPdf){
        $oModel = new Firma();
        $aFirma2 = $oModel->find('first',array(
            'conditions' => array('Firma.codigo' => 'SECRETARIA')
        ));        
        $aFirma3 = $oModel->find('first',array(
            'conditions' => array('Firma.codigo' => 'DIRECTORCE')
        ));
        $sFirma2 = $aFirma2['Firma']['texto'];
        $sFirma3 = $aFirma3['Firma']['texto'];
        $nCedula = $this->FNC($this->aParticipante['Participante']['cedula']);
        $sNombre = $this->aParticipante['Participante']['full'];
        $sPostgrado = $this->aPostgrado['Postgrado']['nombre'];
        $sNotaMinima = $this->aPostgrado['Postgrado']['nota_minima'];
        $oPdf->addPngFromFile( $this->sFilePNG, 30, 670, 50, 50 );
        $oPdf->addPngFromFile( $this->sFilePNG, 500, 670, 50, 50 );
        $nWidth = $oPdf->getTextWidth(12,"CONSTANCIA DE CERTIFICACION DE NOTAS");
        $nPos   = 306 - ($nWidth / 2);
        $oPdf->addText( $nPos,660,12,"<b>CONSTANCIA DE CERTIFICACION DE NOTAS</b>");
        $oPdf->addText( 40,630,10,"<b>CEDULA</b>");
        $oPdf->addText( 100,630,10,"<b>NOMBRES Y APELLIDOS</b>");
        $oPdf->addText( 40,620,10,"<b>$nCedula</b>");
        $oPdf->addText( 100,620,10,"<b>$sNombre</b>");
        $oPdf->addText( 40,610,10,"<b>$this->sTitulo $sPostgrado</b>");

        $oPdf->addText( 40,580,10,"<b>NORMAS:</b>");
        $oPdf->addText( 40,570,10,"A) La escala de calificaciones es del 1 al 20.");
        $oPdf->addText( 40,560,10,"B) La calificación mínima para aprobar de $sNotaMinima puntos.");
        $oPdf->addText( 40,550,10,"B) Esta constancia sólo muestra la última nota obtenida en cada asignatura.");

        $oPdf->addText( 40,530,10,"<b>NOTA:</b>");
        $oPdf->addText( 40,520,10,"CUALQUIER DISCREPANCIA ENCONTRADA ENTRE ESTE DOCUMENTO Y LAS ACTAS ORIGINALES, SE");
        $oPdf->addText( 40,510,10,"TOMARA COMO VALIDA LA NOTA QUE INDIQUE EL ACTA");

        $oPdf->addText( 40,490,10,"<b>OBSERVACIONES:</b>");
        $oPdf->addText( 40,480,10,"<b>No</b>: Semestre / Trayecto. <b>CR</b>: Unidades de Créditos.");

        $sText  = "Constancia que se expide a petición de la parte interesada en <b>Higuerote el ";
        $sText .= date('d') ." de ". $this->currentMontch( date('m') ) ." de ".date('Y') ."</b>";
        $oPdf->addText(40,460,10,$sText);

        $nWidth = $oPdf->getTextWidth(10,"Atentamente,");
        $nPos   = 306 - ($nWidth / 2);
        $oPdf->addText( $nPos,400,10,"Atentamente,");
        $aFirmas = array(
            array('secretaria'  => $sFirma2,'coordinador' => $sFirma3)
        );
        $aColumnas = array('secretaria' => '', 'coordinador' => '');
        $aConfig = array(
            'showHeadings' => 1,   // Mostrar encabezados
            'fontSize' => 8,       // Tamaño de Letras
            'titleFontSize' => 10, // Tamaño de Letras de los títulos
            'rowGap' => 2,
            'showLines' => 0,      // Mostrar Líneas
            'shaded'    => 0,      // Sombra entre líneas
            'width'     => 500,    // Ancho de la tabla
            'maxWidth'  => 500,    // Ancho Máximo de la tabla
            'xOrientation' =>'center', // Orientación de la tabla
            'outerLineThickness' => 0.5,
            'innerLineThickness' => 0.5,
            'cols' => array(
                'secretaria' => array('justification' => 'center'),
                'coordinador' => array('justification' => 'center')
            )
        );        
        $oPdf->ezSetDy(-340);
        $oPdf->ezTable($aFirmas,$aColumnas,'',$aConfig);
        return;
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

    private function loadData(){
        $oModel = new Firma();
        $this->aFirma = $oModel->find('first',array(
            'conditions' => array('Firma.codigo' => 'RECTOR')
        ));
        $oModel = new Postgrado();
        $this->aPostgrado = $oModel->getDatos($this->nPostgradoId);
        $oModel = new Participante();
        $this->aParticipante = $oModel->getDatos($this->nParticipanteId);
        $this->aSituacion = $oModel->getSituacion($this->nPostgradoId,$this->nParticipanteId);
    }

    private function tituloObtenido(){
        $sResult = '';
        switch ($this->nCreditos) {
            case $this->nCreditos == 26:
                $sResult = 'ESPECIALISTA EN';
                break;
            case $this->nCreditos > 26 || $this->nCreditos <= 45:
                $sResult = 'MAGISTER EN';
                break;
            case $this->nCreditos >= 46:
                $sResult = 'DOCTORADO EN';
                break;
            default:
                $sResult = '';
                break;
        }
        return $sResult;
    }

    private function generateQR(){
        $sValue = $this->aParticipante['Participante']['cedula'];
        $this->sFilePNG = WWW_ROOT ."files". DS ."qr". DS. $sValue .".png";
        App::import("Vendor", "phpqrcode/qrlib");
        $sText = Security::cipher($sValue, Configure::read('Security.salt'));
        QRcode::png($sText, $this->sFilePNG, 4, 4, TRUE);
    }

}