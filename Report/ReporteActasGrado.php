<?php

App::uses('Acto', 'Model');
App::uses('Firma', 'Model');
App::uses('Carrera', 'Model');
App::uses('Estudiante', 'Model');
App::uses('Programa', 'Model');
App::uses('Graduando', 'Model');
App::uses('ReportesCezpdf', 'Report');

class ReporteActasGrado extends ReportesCezpdf
{

    private $nId;
    private $dFecha;
    private $nCarrera;
    private $lUseName;
    private $nIntitucion;    

    public function __construct( $aData = array() ) 
    {
        parent::__construct();
        $this->nId = $aData['promocion'];
        $this->dFecha = $aData['fecha'];
        $this->nCarrera = $aData['carrera'];
        $this->lUseName = $aData['credencial'];
        $this->nIntitucion = $aData['institucion'];        
    }

    public function createReport()
    {
        $sNameFile = "Libro de Actas".time().".pdf";
        $this->aOptions['Content-Disposition'] = $sNameFile;
        $this->checkbuffer();
		$oPdf = new Cezpdf('LETTER','portrait'); 
        $oPdf->tempPath = TMP;
		$oPdf->selectFont('Times-Roman.afm');
		$oPdf->ezSetCmMargins(3,3,4,3);
        $this->showContenido($oPdf);        
        $this->cOutPut = $oPdf->ezOutput();
        $cFilePdf = $this->aOptions['Content-Disposition'];
        $this->savePdf( $cFilePdf );
        $cFileName = FULL_BASE_URL .DS. 'files' .DS. 'reportes' .DS. $cFilePdf;
        //$oPdf->ezStream($this->aOptions); // Mostramos el reporte
        //return $this->sFilePDF = $cFileName;
        return $cFileName;
    }

    private function showContenido($oPdf)
    {
        $oModel = new Firma();
        $aFirma1 = $oModel->find('first',array('conditions' => array('Firma.codigo' => 'RECTOR')));
        $aFirma2 = $oModel->find('first',array('conditions' => array('Firma.codigo' => 'SECRETARIA')));
        $sFirma1 = $aFirma1['Firma']['rubrica'];
        $sFirma2 = $aFirma2['Firma']['rubrica'];
        $oModel = new Acto();
        $aPromo = $oModel->getPromocion($this->nId);
        $sNombre = $aPromo['Acto']['nombre'];
        $oModel = new Graduando();
        $aCarreras = $oModel->getCarrerasInActo($this->nIntitucion,$this->nId,$this->nCarrera);
        $nCont = 0;
        $nTotal = count($aCarreras);
        if ($nTotal == 0) 
        {
            return;
        }
        $nWidthArea = $oPdf->ez['pageWidth'] - $oPdf->ez['rightMargin'] - $oPdf->ez['leftMargin'];
        while ( $nCont < $nTotal ) 
        {
            $nCarrera  = $aCarreras[$nCont]['Graduando']['carrera_id'];
            //$nPrograma = $aCarreras[$nCont]['Graduando']['programa_id'];

            $oModel = new Carrera();
            $aCarrera = $oModel->getCarrera($nCarrera);
            
            //$oModel = new Programa();
            //$aPrograma = $oModel->getPrograma($nPrograma);

            $oModel = new Graduando();
            $aGraduandos = $oModel->getActoAndCarrera($this->nIntitucion,$this->nId,$nCarrera);

            $nRow = 0;
            //echo "<pre>";print_r($aGraduandos); echo "</pre>";exit;
            foreach ($aGraduandos as $key ) 
            {
                $oHeader = $oPdf->openObject();
                $this->cabezera($oPdf, $oHeader);

                $oPdf->ezSetDy(-30);

                $aData = array(
                    array(
                        'Col1' => '<b>No. ' . $aGraduandos[$nRow]['Graduando']['control'] . '</b>', // Texto Izquierda
                        'Col2' => '<b>FOLIO No. ' . $aGraduandos[$nRow]['Graduando']['control'] . '</b>' // Texto Derecha
                    )
                );

                $aOptions = array(
                    'fontSize' => 12,
                    'width'     => 400,  // Ancho de la tabla
                    'maxWidth'  => 400,  // Ancho Máximo de la tabla
                    'xOrientation' => 'center', // Orientación de la tabla
                    'showHeadings' => 0, // No mostrar encabezados de columna
                    'showLines' => 0,    // No mostrar líneas (bordes) de la tabla
                    'cols' => array(
                        'Col1' => array('justification' => 'left'),  // Alineación para la columna 1
                        'Col2' => array('justification' => 'right') // Alineación para la columna 2
                    )
                );                
                $oPdf->ezTable($aData, null, null, $aOptions);

                $dFecha = explode('-',$this->dFecha);                

                $sTexto  = "        Hoy " .$dFecha[0] ." de ". $this->currentMontch( $dFecha[1] ) ." de ". $dFecha[2] ." , en la ciudad ";
                $sTexto .= "de Higuerote, Estado Bolivariano de Miranda, quienes suscriben, Rectora y Secretaria General de la Universidad Politécnica Territorial de Barlovento ";
                $sTexto .= "Argelia Laya, de conformidad con designación efectuada por el Ministerio del Poder Popular para la Educación Universitaria a través de la Resolución ";
                $sTexto .= "No. 055, de fecha 21/05/2025 y publicada en Gaceta Oficial No. 43.136, en uso de las atribuciones conferidas en el Reglamento de Organización y ";
                $sTexto .= "Funcionamiento de la UPTBAL, publicado en Gaceta Extraordinaria No. 6.321 de fecha 04/08/2017 Expiden el Título en:";

                $aOptions = array(
                    'justification' => 'full',
                    'width' => $nWidthArea, 
                    'fontSize' => 12,
                    'spacing' => 1.5,
                );

                $oPdf->ezSetDy(-10);
                $oPdf->ezText($sTexto,12,$aOptions);

                $oPdf->ezSetDy(-10);
                if ($this->lUseName) {
                    $oPdf->ezText("<b>".$key['Programa']['credencial']."</b>",12,array('justification' => 'center','width' => $nWidthArea));
                } else {
                    $oPdf->ezText("<b>".$key['Carrera']['titulo']."</b>",12,array('justification' => 'center','width' => $nWidthArea));
                }                

                $sTexto  = "A: <b>".$key['Estudiante']['apellidos']."  ".$key['Estudiante']['nombres']."</b>,  titular  de  la ";
                $sTexto .= " Cédula  de  Identidad  No. <b> ".$this->FNC($key['Estudiante']['cedula'])."</b>, por haber aprobado satisfactoriamente el plan de estudios ";
                $sTexto .= "en tal opción y cumplido los requisitos de Ley que rigen la materia.";

                $oPdf->ezSetDy(-10);
                $oPdf->ezText($sTexto,12,$aOptions);

                $aFirmas = array(
                    array('rector' => $sFirma1, 'secretaria' => $sFirma2)
                );
                $aColumnas = array('rector' => '', 'secretaria' => '');
                $aConfig = array(
                    'showHeadings' => 1,   // Mostrar encabezados
                    'fontSize' => 10,       // Tamaño de Letras
                    'titleFontSize' => 10, // Tamaño de Letras de los títulos
                    'rowGap' => 2,
                    'showLines' => 0,      // Mostrar Líneas
                    'shaded'    => 0,      // Sombra entre líneas
                    'width'     => 420,    // Ancho de la tabla
                    'maxWidth'  => 420,    // Ancho Máximo de la tabla
                    'xOrientation' =>'center', // Orientación de la tabla
                    'outerLineThickness' => 0.5,
                    'innerLineThickness' => 0.5,
                    'cols' => array(
                        'rector' => array('justification' => 'center'),
                        'secretaria' => array('justification' => 'center')
                    )
                );

                $oPdf->ezSetDy(-20);
                $oPdf->ezTable($aFirmas,$aColumnas,'',$aConfig);

                $oPdf->ezSetDy(-50);
                $nLen = strlen($key['Estudiante']['name']) + 14 ;
                $sTexto = str_repeat("_", $nLen);
                $nWidth = $oPdf->getTextWidth(11,$sTexto);
                $nPosX  = ( $oPdf->ez['pageWidth'] / 2 ) - ($nWidth / 2);
                //$nPosX  = 306 - ($nWidth / 2);
                $nPosY = $oPdf->y;
                $oPdf->line($nPosX+24, $nPosY, $nPosX + $nWidth, $nPosY);
                
                $oPdf->ezText("<b>".$key['Estudiante']['name']."</b>",10,array('justification' => 'center','width' => $nWidthArea, 'fontSize' => 10));
                $oPdf->ezText($this->FNC($key['Estudiante']['cedula']),10,array('justification' => 'center','width' => $nWidthArea, 'fontSize' => 10));
                $oPdf->ezText("GRADUANDO",10,array('justification' => 'center','width' => $nWidthArea, 'fontSize' => 12));

                $oPdf->ezSetDy(-10);
                $oPdf->ezText("<b>".$sNombre."</b>",12,array('justification' => 'center','width' => $nWidthArea, 'fontSize' => 12,));
                        
                $nRow++;
                $oPdf->stopObject($oHeader);
                if ($nRow < count($aGraduandos) ) {
                    $oPdf->ezNewPage();
                }                
            }

            if ($nCont < $nTotal-1 ) {
                $oPdf->ezNewPage();
            }

            $nCont++;
        }
        return;        
    }

    private function cabezera($oPdf, $oHeader)
    {
		$oPdf->saveState();
        $oPdf->setColor(0.9,0.9,0.9);
        $oPdf->setColor(0,0,0);

        $oImage = WWW_ROOT . "img/Site/headrep.png" ;
        $oPdf->addPngFromFile( $oImage, 90, 740, 480, 30 );

        $nWidthArea = $oPdf->ez['pageWidth'] - $oPdf->ez['rightMargin'] - $oPdf->ez['leftMargin'];

        $oPdf->ezText("REPÚBLICA BOLIVARIANA DE VENEZUELA",11,array('justification'=>'center','spacing'=>1));
        $oPdf->ezText("MINISTERIO DEL PODER POPULAR PARA LA EDUCACION UNIVERSITARIA",11,array('justification'=>'center','spacing'=>1));
        $oPdf->ezText("<b>UNIVERSIDAD POLITÉCNICA TERRITORIAL</b>",11,array('justification'=>'center','spacing'=>1));
        $oPdf->ezText("<b>DE BARLOVENTO \"ARGELIA LAYA\"</b>",11,array('justification'=>'center','spacing'=>1));
        $oPdf->ezText("SECRETARÍA GENERAL",11,array('justification'=>'center','spacing'=>1.5));
        $oPdf->ezText("HIGUEROTE ESTADO MIRANDA",11,array('justification'=>'center','spacing'=>1));
		$oPdf->restoreState();
		$oPdf->closeObject();
		$oPdf->addObject($oHeader,'all');        
    }

    private function detalle($sCarrera, $aDatos, $oPdf)
    {
		//$oPdf->ezSetDy(-2);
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
		$oPdf->ezTable($aDatos,$aColumnas,'<b>'.$sCarrera.'</b>',$aConfig);
        return;
    }
}