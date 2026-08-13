<?php

App::uses('Firma', 'Model');
App::uses('ReportesCezpdf', 'Report');
App::import('Vendor','Barcode39',array('file' => 'Barcode39' .DS. 'Barcode39.php'));

class NotasCertificadas extends ReportesCezpdf{

    private $sFilePDF, $sFilePNG;    
    private $aDatos;
    private $oFirmas;
    private $aFirma2, $aFirma3;    

    public function __construct( $aDatos = array() ) {
        parent::__construct();
        $this->aDatos = $aDatos;
        $this->oFirmas = new Firma();
        $this->generateQR();
        //pr($aDatos);exit();
    }

    public function createReport(){
        $aEstudiante = $this->aDatos['Estudiante'];
        $sNameFile = "Certificacion".$aEstudiante['cedula'].$this->aDatos['Programa']['codigo'].".pdf";
        $this->aOptions['Content-Disposition'] = $sNameFile;
        $this->checkbuffer();
		$oPdf = new Cezpdf('LETTER','portrait'); // Instancia de la clase PDF
        $oPdf->tempPath = TMP;
		$oPdf->selectFont('Helvetica.afm');      // Seleccionamos el tipo de letra
		$oPdf->ezSetCmMargins(3.6,2.5,3,3);      // Configuración de los margenes en centímetros
        $this->encabezado("CONSTANCIA DE CERTIFICACION DE NOTAS",$oPdf);
		$oPdf->ezStartPageNumbers(540,50,6,'','',1); // Insertar el número de página
        $this->certificacion($aEstudiante,$oPdf);
        $oPdf->ezNewPage();
        $this->muestranotas($aEstudiante,$oPdf);
        $this->indiceacademico($oPdf);
        $oPdf->ezNewPage();
        $this->condiciones($aEstudiante,$oPdf);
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

    private function certificacion($aEstudiante = array(),$oPdf){
        $oPdf->addPngFromFile( $this->sFilePNG, 30, 670, 50, 50 );
        $oPdf->addPngFromFile( $this->sFilePNG, 500, 670, 50, 50 );
        $aFirma = $this->oFirmas->find('first',array(
            'conditions' => array('Firma.codigo' => 'RECTOR')
        ));
        $sRector = $aFirma['Firma']['nombres'];
        $sDatos  = $aFirma['Firma']['datos'];
        $sFirma  = $aFirma['Firma']['texto'];
        $nCedula = $this->FNC($aEstudiante['cedula']);
        $sNombre = $aEstudiante['name'];
        $sCarrera = $this->aDatos['Programa']['credencial'];

        $nWidth = $oPdf->getTextWidth(12,"CONSTANCIA DE CERTIFICACION DE NOTAS");
        $nPos   = 306 - ($nWidth / 2);
        $oPdf->addText( $nPos,640,12,"<b>CONSTANCIA DE CERTIFICACION DE NOTAS</b>");

        $oPdf->ezSetDy(-90);
        $sText  = "         Quien suscribe, $sDatos certifica que el (la) ciudadano (a) ";
        $sText .= "<b>$sNombre</b>, titular de la cédula de identidad N.º <b>$nCedula</b>, cuyo registro ";
        $sText .= "académico consta que obtuvo las calificaciones anexas en el presente documento ";

        if ( $this->aDatos['Programa']['subsistema_id'] == 1) {
            $sText .= "en la carrera de: \n";
            $sText .= "<b>$sCarrera</b>.";
        } else {
            $sText .= "en el Programa Nacional de Formación: \n";
            $sText .= "<b>$sCarrera</b>.";
        }

        $nWidthArea = $oPdf->ez['pageWidth'] - $oPdf->ez['rightMargin'] - $oPdf->ez['leftMargin'];

        $aOptions = array(            
            'width'    => $nWidthArea,
            'fontSize' => 10,
            'spacing'  => 1.5,
            'justification' => 'full'
        );

        $oPdf->ezText($sText,10,$aOptions);

        $sText =  "Constancia que se expide a petición de la parte interesada en <b>Higuerote el ";
        $sText .= date('d') ." de ". $this->currentMontch( date('m') ) ." de ".date('Y') ."</b> ";

        $aOptionsDate = array(
            'justification' => 'full',
            'width' => $nWidthArea, 
            'fontSize' => 10,
            'spacing' => 1.5,
        );

        $oPdf->ezSetDy(-30);
        $oPdf->ezText($sText,10,$aOptionsDate);
        
        $oPdf->ezSetDy(-50);
        $oPdf->ezText('Atentamente,',10,array('justification' => 'center'));
        $oPdf->ezSetDy(-30);
        $aOptions = array(
            'spacing' => 1.5,
            'justification' => 'center'
        );

        $oPdf->ezText($sFirma,10,$aOptions);
        if ( $this->aDatos['Programa']['subsistema_id'] == 1 ) {
            $sText = "";
            if ( $this->aDatos['Estudiante']['sexo'] == 'F' ) {
                $sText .= "La ";
            } elseif( $this->aDatos['Estudiante']['sexo'] == 'M' ){
                $sText .= "El ";
            } else {
                $sText .= "EL (la) ";
            }
            $sText .= "estudiante cursó estudios en el Instituto Universitario de Barlovento transformado en la Universidad ";
            $sText .= "Politécnica Territorial de Barlovento Argelia Laya, mediante Decreto No.7.568 de fecha 16-07-2010 publicada ";
            $sText .= "en la Gaceta Oficial de la República Bolivariana de Venezuela Extraordinario No. 5.987 de fecha 16-07-2010 ";
            $aOptions = array(
                'spacing' => 1.5,
                'justification' => 'full'
            );
            $oPdf->ezSetDy(-30);
            $oPdf->ezText($sText,10,$aOptions);
        }
        return;
    }

    private function muestranotas($aEstudiante = array(),$oPdf){
        $oPdf->addPngFromFile( $this->sFilePNG, 30, 670, 50, 50 );
        $oPdf->addPngFromFile( $this->sFilePNG, 500, 670, 50, 50 );        
        $nCedula = $this->FNC($aEstudiante['cedula']);
        $sNombre = $aEstudiante['name'];
        $sCarrera = $this->aDatos['Programa']['credencial'];
        $aColumns = array(
            'trayecto'   => '<b>No.</b>',
            'codigo'     => '<b>Código</b>',
            'asignatura' => '<b>Unidad Curricular</b>',
            'creditos'   => '<b>CR</b>',            
            'nota'       => '<b>Nota</b>',
            'letras'     => '<b>Letras</b>',
            'cursada'    => '<b>Cur</b>',
            'periodo'    => '<b>Período</b>',
            'lapso'      => '<b>Lapso</b>'
        );        
        $nWidth = $oPdf->getTextWidth(10,"CONSTANCIA DE CERTIFICACION DE NOTAS");
        $nPos   = 306 - ($nWidth / 2);
        $oPdf->addText( $nPos,710,10,"<b>CONSTANCIA DE CERTIFICACION DE NOTAS</b>");
        $oPdf->addText( 100,690,8,"<b>CEDULA</b>");
        $oPdf->addText( 150,690,8,"<b>NOMBRES Y APELLIDOS</b>");
        $oPdf->addText( 100,680,8,"<b>$nCedula</b>");
        $oPdf->addText( 150,680,8,"<b>$sNombre</b>");
        if ( $this->aDatos['Programa']['subsistema_id'] == 1 ) {
            $oPdf->addText( 40,660,8,"<b>CARRERA: $sCarrera</b>");
        } else {
            $oPdf->addText( 40,660,8,"<b>P.N.F.: $sCarrera</b>");
        }
        $nCont = 0;
        foreach ($this->aDatos['Asignatura'] as $key ) {
            $aData[ $nCont ] = array(
                'trayecto'   => $key['trayecto'],
                'codigo'     => $key['codigo'],
                'asignatura' => $key['nombre'],
                'creditos'   => $key['creditos'],
                'nota'       => $key['nota'] == 'A' ? $key['nota'] : round($key['nota']),
                'letras'     => $key['enletras'],
                'cursada'    => $key['cursada'],
                'periodo'    => $key['periodo'],
                'lapso'      => $key['lapso'],
            );
            $nCont++;
        }
        $aConfig = array(
            'showHeadings' => 1,   // Mostrar encabezados
            'fontSize' => 6,       // Tamaño de Letras
            'titleFontSize' => 10, // Tamaño de Letras de los títulos
            'showLines' => 0,      // Mostrar Líneas
            'shaded'    => 0,      // Sombra entre líneas
            'width'     => 580,    // Ancho de la tabla
            'maxWidth'  => 580,    // Ancho Máximo de la tabla
            'xOrientation' =>'center', // Orientación de la tabla
            'outerLineThickness' => 0.5,
            'innerLineThickness' => 0.5,
            'cols' => array(
                'trayecto'   => array('justification' =>'center','width'=> 22),
                'codigo'     => array('justification' =>'left','width'=> 60),
                'asignatura' => array('justification' =>'left','width'=> 160),
                'creditos'   => array('justification' =>'center','width'=> 25),
                'nota'       => array('justification' =>'center','width'=> 30),
                'letras'     => array('justification' =>'left','width'=> 50),
                'cursada'    => array('justification' =>'center','width'=> 23),
                'periodo'    => array('justification' =>'left','width'=> 50),
                'lapso'      => array('justification' =>'left','width'=> 110),
            )
        );
        $oPdf->ezSetDy(-40);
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
        $nEfi = $this->aDatos['Resultado']['indpro'] * 100 / 20;
        $aResult[] = array(
            0 => $this->aDatos['Programa']['creditos'],
            1 => $this->aDatos['Resultado']['totasi'],
            2 => $this->aDatos['Resultado']['creapr'],
            3 => $this->aDatos['Resultado']['asiapr'],
            4 => number_format($this->aDatos['Resultado']['indpro'],4),
            5 => number_format($nEfi,2)."%",
            6 => number_format($this->aDatos['Resultado']['porapr'],2)."%",
        );
        $aConfig = array(
            'showHeadings' => 1,   // Mostrar encabezados
            'fontSize' => 8,       // Tamaño de Letras
            'titleFontSize' => 8, // Tamaño de Letras de los títulos
            'showLines' => 0,      // Mostrar Líneas
            'shaded'    => 0,      // Sombra entre líneas
            'width'     => 490,    // Ancho de la tabla
            'maxWidth'  => 490,    // Ancho Máximo de la tabla
            'xOrientation' =>'center', // Orientación de la tabla
            'outerLineThickness' => 0.5,
            'innerLineThickness' => 0.5,
            'cols' => array(
                0 => array('justification' => 'center', 'width' => 70),
                1 => array('justification' => 'center', 'width' => 70),
                2 => array('justification' => 'center', 'width' => 70),
                3 => array('justification' => 'center', 'width' => 70),
                4 => array('justification' => 'center', 'width' => 70),
                5 => array('justification' => 'center', 'width' => 70),
                6 => array('justification' => 'center', 'width' => 70)
            )
        );
        $oPdf->ezSetDy(-20);
        $oPdf->ezTable( $aResult, $aTitles,"<b>RESUMEN ACADEMICO</b>",$aConfig);
        return;
    }
    
    private function condiciones($aEstudiante = array(),$oPdf){
        $oPdf->addPngFromFile( $this->sFilePNG, 30, 670, 50, 50 );
        $oPdf->addPngFromFile( $this->sFilePNG, 500, 670, 50, 50 );        
        $aFirma2 = $this->oFirmas->find('first',array(
            'conditions' => array('Firma.codigo' => 'SECRETARIA')
        ));        
        $aFirma3 = $this->oFirmas->find('first',array(
            'conditions' => array('Firma.codigo' => 'DIRECTORCE')
        ));
        $sFirma2 = $aFirma2['Firma']['texto'];
        $sFirma3 = $aFirma3['Firma']['texto'];
        $nCedula = $this->FNC($aEstudiante['cedula']);
        $sNombre = $aEstudiante['name'];
        $sCarrera = $this->aDatos['Programa']['credencial'];
        $sNotaMinima = $this->aDatos['Programa']['nota_minima'];
        $nWidth = $oPdf->getTextWidth(12,"CONSTANCIA DE CERTIFICACION DE NOTAS");
        $nPos   = 306 - ($nWidth / 2);
        $oPdf->addText( $nPos,660,12,"<b>CONSTANCIA DE CERTIFICACION DE NOTAS</b>");
        $oPdf->addText( 40,630,10,"<b>CEDULA</b>");
        $oPdf->addText( 100,630,10,"<b>NOMBRES Y APELLIDOS</b>");
        $oPdf->addText( 40,620,10,"<b>$nCedula</b>");
        $oPdf->addText( 100,620,10,"<b>$sNombre</b>");
        if ( $this->aDatos['Programa']['subsistema_id'] == 1 ) {
            $oPdf->addText( 40,610,10,"<b>CARRERA: $sCarrera</b>");
        } else {
            $oPdf->addText( 40,610,10,"<b>P.N.F.: $sCarrera</b>");
        }
        $oPdf->addText( 40,580,10,"<b>NORMAS:</b>");
        $oPdf->addText( 40,570,10,"A) La escala de calificaciones es del 1 al 20.");
        $oPdf->addText( 40,560,10,"B) La calificación mínima para aprobar de $sNotaMinima puntos.");
        $oPdf->addText( 40,550,10,"C) Esta constancia sólo muestra la última nota obtenida en cada asignatura.");

        $oPdf->addText( 40,530,10,"<b>NOTA:</b>");
        $oPdf->addText( 40,520,10,"CUALQUIER DISCREPANCIA ENCONTRADA ENTRE ESTE DOCUMENTO Y LAS ACTAS ORIGINALES, SE");
        $oPdf->addText( 40,510,10,"TOMARA COMO VALIDA LA NOTA QUE INDIQUE EL ACTA");

        $oPdf->addText( 40,490,10,"<b>OBSERVACIONES:</b>");
        $oPdf->addText( 40,480,10,"<b>No</b>: Semestre / Trayecto. <b>CR</b>: Unidades de Créditos. <b>Cur</b>: Veces Cursadas.");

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

    private function generateQR(){
        $sValue = $this->aDatos['Estudiante']['cedula'];
        $this->sFilePNG = WWW_ROOT ."files". DS ."qr". DS. $sValue .".png";
        App::import("Vendor", "phpqrcode/qrlib");
        $sText = Security::cipher($sValue, Configure::read('Security.salt'));
        QRcode::png($sText, $this->sFilePNG, 4, 4, TRUE);
    }
}