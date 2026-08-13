<?php

App::uses("Curso","Model");
App::uses("Docente","Model");
App::uses("Contenido","Model");
App::uses("ContenidoCurso","Model");
App::uses("EstudianteCurso","Model");
App::uses("EstudianteNota","Model");
App::uses("ReportesCezpdf","Report");
App::uses("SessionHelper","View/Helper");
class CursosNotas extends ReportesCezpdf {

    private $nModo;
    private $nCurso;
    private $aDocente;
    private $sFilePDF;
	
    public function __construct($nCurso=null,$nDocente=null){
        parent::__construct();
		$this->nCurso = $nCurso;
        if(null != $nDocente){
            $oModel = new Docente();
            $this->aDocente = $oModel->getDatos($nDocente,0);
        } else {
            $this->aDocente['Docente'] = SessionHelper::read('UsuarioActivo.Docente.0');
        }
        $this->nModo = $this->selectModo();
        $this->aOptions['Content-Disposition'] = 'Acta de Notas.pdf';
    }

    public function createReport(){
        $this->checkbuffer();
        if ($this->nModo > 6) {
            $oPdf = new Cezpdf('LETTER','landscape');
        } else {
            $oPdf = new Cezpdf('LETTER','portrait');
        }        
        $oPdf->tempPath = TMP;
		$oPdf->selectFont('Helvetica.afm');
        if ( $this->nModo > 6) {
            $oPdf->ezSetCmMargins(4,2.5,3,3);
            $oPdf->ezStartPageNumbers(720,50,6,'','',1);
            $this->pageHeader("ACTA DE NOTAS",$oPdf);
        }else{
            $oPdf->ezSetCmMargins(3,3,3,3);
            $oPdf->ezStartPageNumbers(540,50,6,'','',1);
            $this->encabezado("ACTA DE NOTAS",$oPdf);
        }
        $this->infoCurso($oPdf);
        $this->showDatos($oPdf);
        $oPdf->ezStopPageNumbers(1,1);
        //$this->cOutPut = $oPdf->ezOutput();
        $cFilePdf = $this->aOptions['Content-Disposition'];
        $this->savePdf( $cFilePdf );
        $cFileName = FULL_BASE_URL .DS. 'files' .DS. 'reportes' .DS. $cFilePdf;        
        $oPdf->ezStream($this->aOptions);
        return $this->sFilePDF = $cFileName;
    }

    private function pageHeader( $sTitle, $oPdf ){

        $oImage = WWW_ROOT . "img/Site/headrep.png" ;

        $oHeader = $oPdf->openObject();
        $oPdf->saveState();

        $oPdf->addPngFromFile( $oImage, 40, 560, 720, 30 );

        $oPdf->addText(680,550,8,"Fecha: ".date("d-m-Y")); // Agregar la Fecha
		$oPdf->addText(680,540,8,"Hora : ".date("h:i a")); // Agregar la Hora

        $oPdf->addText( 50,540,12,"<b>".Configure::read('Universidad.Siglas')."</b>");

        $nWidth = $oPdf->getTextWidth(12,$sTitle);
        $nPos   = 406 - ($nWidth / 2);
        $oPdf->addText( $nPos,540,12,"<b>$sTitle</b>");

		$oPdf->line(40,530,750,530);

        $oPdf->addText(40,50,6,'Este documento fué generado por el usuario; ' . AuthComponent::user('name') );
        $oPdf->line(40,40,750,40);

        $oPdf->restoreState();
		$oPdf->closeObject();
		$oPdf->addObject($oHeader,'all');
        return;
    }    

    private function infoCurso($oPdf){
        $oModel = new Curso();
        $aCurso = $oModel->find('first',array(
            'conditions' => array(
                'Curso.id' => $this->nCurso
            )
        ));
        $oModel = new Docente();
        if( count( $aTemp = explode(' ',$aCurso['Curso']['docentes']) ) == 1){
            $aDocente = $oModel->findByCedula( $aCurso['Curso']['docentes']);
        } else {
            $aDocente = $aCurso['Curso']['docentes'];
        }
        $oPdf->ezSetDy(-2);
        $oPdf->ezText("<b>PROGRAMA: ".$aCurso['Programa']['name']."</b>",8);
        $oPdf->ezSetDy(-2);
        $oPdf->ezText("<b>PERIODO: ".$aCurso['Periodo']['name']."</b>",8);
        $oPdf->ezSetDy(-2);
        $oPdf->ezText("<b>ASIGNATURA: ".$aCurso['Asignatura']['name']."</b>",8);
        $oPdf->ezSetDy(-2);
        if( is_array($aDocente) ){
            $oPdf->ezText("<b>DOCENTE: ".$aDocente['Docente']['name']."</b>",8);
        }else {
            $oPdf->ezText("<b>DOCENTES: ".$aDocente."</b>",8);
        }
        return;
    }

    private function showDatos($oPdf){
        $aContenidos = $this->getContenidos();
        if( empty($aContenidos) ){
            return $this->sinContenido($oPdf);
        }
        $oModel = new Contenido();
        $aIndica = $oModel->getIndicadores($this->nCurso);
        $nIndicadores = $oModel->getTotalIndicadores($this->nCurso);
        $nEscala = $aIndica['Contenido']['escala'];
        $sEscala = $this->indicadores($nEscala);
        $oModel = new EstudianteCurso();
        $aLista = $oModel->getParticipantes($this->nCurso);
        $oModel = new EstudianteNota();
        $nIdx = 0;
        foreach ( $aLista as $key )
        {
            $aEstudiante['Estudiante'][$nIdx] = $key['Estudiante'];            
            $aTemp = $oModel->getEvaluaciones($this->nCurso, $key['Estudiante']['id']);
            $aEstudiante['Estudiante'][$nIdx] += array('notas' => $aTemp);
            $nIdx++;
        }
        $aColumns = array(
            'sCol0' => "<b>No</b>",
            'sCol1' => "<b>Cédula</b>",
            'sCol2' => "<b>Nombres Y Apellidos</b>",
        );
        for ($i=0; $i < count($aContenidos); $i++)
        {
            $nPos = $i + 1;
            $nCol = $i + 3;
            $sCol = "<b>$nPos (" .$aContenidos[$i]['ContenidoCurso']['ponderacion']. "%)</b>";
            $aColumns += array("sCol$nCol" => $sCol );
        }
        $nCol++;
        $aColumns += array("sCol$nCol" => "<b>Total</b>");
        $nCol++;
        $aColumns += array("sCol$nCol" => "<b>Final</b>");
        $nIdx = 0;
        $aData = array();        
        foreach ( $aEstudiante['Estudiante'] as $key )
        {
            $aData[$nIdx] = array(
                'sCol0' => $nIdx+1,
                'sCol1' => $this->FNC($key['cedula']),
                'sCol2' => $key['name'],
            );
            $nCol = 3;
            $nDef = 0;
            foreach ( $key['notas'] as $value ) 
            {
                $sCol = "sCol$nCol";
                $nVal = 0;
                $sNota = trim( $value['EstudianteNota']['calificacion'] );
                $sNota = str_replace(',','.',$sNota);
                $nEscala = $aContenidos[$nCol-3]['ContenidoCurso']['escala'];
                if( $sNota != "" && $sNota == "A" )
                {
                    $nDef = "A";
                } elseif( $sNota != "" && $sNota != "A" ){
                    if($nEscala == 1){
                        $nVal = $sNota * $aContenidos[$nCol-3]['ContenidoCurso']['ponderacion'] / 100;
                        $nDef += $nVal; //Round($nVal);
                    }elseif($nEscala == 2){                        
                        $nDef += floatval($sNota);
                        //$nDef += $this->escalanota(floatval($sNota));
                        //$nDef += $sNota;
                    }else{
                        $nDef = $sNota;
                    }
                }                
                $aData[$nIdx] += array( $sCol => $value['EstudianteNota']['calificacion'] );
                $nCol++;
            }
            //$nDef = ( $nEscala == 2 ) ? Round($nDef/$nIndicadores) : $nDef ;
            $nDef = ( $nEscala == 2 ) ? Round($nDef) : $nDef ;
            $sCol = "sCol$nCol";
            $aData[$nIdx] += array( "$sCol" => $nDef != "" ? $nDef : "" );
            $nCol++;
            $sCol = "sCol$nCol";
            if($nEscala == 1)
            {
                $nDef == "A" ? $nDef : ( $nDef != "" ? $nDef : "" ) ;
            }elseif($nEscala == 2){
                $nDef = $this->escalaNota($nDef);
            } else {
                $nDef = $sNota;
            }
            $aData[$nIdx] += array( "$sCol" => $nDef != "" ? $nDef : "");
            $nIdx++;
        }
        $this->aConfig['cols'] = array(
            'sCol0' => array('justification' => 'center'),
            'sCol1' => array('justification' => 'center'),
            'sCol2' => array('justification' => 'left'),
        );
        for( $nCol=3; $nCol <= count($aColumns); $nCol++)
        {
            $this->aConfig["cols"]["sCol$nCol"] = array('justification' => 'center');
        }
        $oPdf->ezSetDy(-4);
        if( $this->nModo > 6)
        {
            $this->aConfig['fontSize'] = 6;
            $this->aConfig['titleFontSize'] = 8;
            $this->aConfig['width'] = 710;
            $this->aConfig['maxWidth'] = 710;
        } else {
            $this->aConfig['width'] = 510;
            $this->aConfig['maxWidth'] = 510;
        }
        $oPdf->ezTable( $aData, $aColumns,"<b>Escala de Calificación $sEscala</b>", $this->aConfig);
        unset($this->aConfig['cols']);
        return true;
    }

    private function getContenidos(){
        $nId = $this->nCurso;
        $nDocente = $this->aDocente['Docente']['id'];
        $oModel = new ContenidoCurso();
        $aTemp = $oModel->getContenidos($nId,$nDocente);
        return $aTemp;
    }

    private function sinContenido($oPdf){
        $oPdf->ezSetDy(-2);
        $oPdf->ezText("<b>NO TIENE PLAN DE EVALUACION DEFINIDO</b>",12);
        return;
    }

    private function selectModo(){
        $oModel = new ContenidoCurso();
        return $oModel->find('count',array(
            'conditions' => array('ContenidoCurso.curso_id' => $this->nCurso)
        )) + 2;
    }
}
?>