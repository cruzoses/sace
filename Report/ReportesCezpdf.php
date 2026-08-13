<?php

App::uses('Configure','Core');
App::uses('CakeTime', 'Utility');
App::uses('CakeNumber', 'Utility');
App::uses('Controller','Controller');
App::import('Vendor','Cezpdf',array('file' => 'Cezpdf' .DS. 'XCezpdf.php'));

if (!defined('DIR_REPORT')) {
	define('DIR_REPORT', WWW_ROOT . "files" .DS. "reportes" .DS);
}
class ReportesCezpdf extends Cezpdf {

    public $cOutPut;
    public $cOutDir = DIR_REPORT;

    public $aOptions = array(
        'compress' => 0, 
        'download' => 1,
        'Accept-Ranges' => 1,
        'Content-Disposition' => ''
    );

    public $aConfig = array(
        'showHeadings'  => 1,        // Mostrar encabezados
        'fontSize'      => 8,        // Tamaño de Letras
        'titleFontSize' => 10,       // Tamaño de Letras de los títulos
        'showLines'     => 1,        // Mostrar Líneas
        'shaded'        => 0,        // Sombra entre líneas
        'width'         => 500,      // Ancho de la tabla
        'maxWidth'      => 500,      // Ancho Máximo de la tabla
        'xOrientation'  => 'center', // Orientación de la tabla
        'outerLineThickness' => 0.5,
        'innerLineThickness' => 0.5,
    );

    function __construct( $aDatos = array() ) {
        parent::__construct();
    }

    public function encabezado( $sTitulo, $oPdf ){

        $oImage = WWW_ROOT . "img/Site/headrep.png" ;

        $oHeader = $oPdf->openObject();
        $oPdf->saveState();

        $oPdf->addPngFromFile( $oImage, 30, 740, 540, 30 );

        $oPdf->addText( 40,720,12,"<b>".Configure::read('Universidad.Siglas')."</b>");

        if( null != $sTitulo){
            $nWidth = $oPdf->getTextWidth(11,$sTitulo);
            $nPos   = 306 - ($nWidth / 2);
            $oPdf->addText( $nPos,720,12,"<b>$sTitulo</b>");
        }
        $oPdf->addText(484,730,8,"Fecha: ".date("d-m-Y")); // Agregar la Fecha
		$oPdf->addText(484,720,8,"Hora : ".date("h:i a")); // Agregar la Hora

		$oPdf->line(40,715,570,715);

        $oPdf->addText(40,50,6,'Este documento fué generado por el usuario: ' . AuthComponent::user('name') );
        $oPdf->line(40,40,570,40);

        $oPdf->restoreState();
		$oPdf->closeObject();
		$oPdf->addObject($oHeader,'all');
        return;
    }

	function checkbuffer(){
		while (ob_get_level() !== 0) {
			ob_end_clean();
		}
		return true;
	}

    function savePdf( $filename ){
		if(file_exists(WWW_ROOT."files".DS."reportes".DS.$filename) ){
			unlink(WWW_ROOT."files".DS."reportes".DS.$filename);
		}
        file_put_contents( $this->cOutDir . $filename, $this->cOutPut);
    }

    function FNC( $nCedula ){
        $nLen = strlen($nCedula);
        switch ($nLen) {
            case 5:
                $cMask = substr($nCedula,0,1).'.'.substr($nCedula,2,3);
                break;
            case 6:
                $cMask = substr($nCedula,0,2).'.'.substr($nCedula,3,3);
                break;
            case 7:
                $cMask = substr($nCedula,0,1).'.'.substr($nCedula,1,3).'.'.substr($nCedula,4,3);
                break;
            case 8:
                $cMask = substr($nCedula,0,2).'.'.substr($nCedula,2,3).'.'.substr($nCedula,5,3);
                break;
            case 9:
                $cMask = substr($nCedula,0,3).'.'.substr($nCedula,4,3).'.'.substr($nCedula,7,3);
                break;
            default:
                $cMask = $nCedula;
                break;
        }
        return $cMask;        
    }

    function FNE( $nExpediente ){

        $nLen = strlen( $nExpediente );

        switch ( $nLen ) {
            case 2:
                $this->cMask = substr($nExpediente,0,1).'.'.substr($nExpediente,1,1);
                break;
            case 3:
                $this->cMask = substr($nExpediente,0,2).'.'.substr($nExpediente,2,1);
                break;
            case 12:
                $this->cMask = substr($nExpediente,0,3).'.'.substr($nExpediente,3,3).'.'.substr($nExpediente,-6);
                break;
            default:
               $this->cMask = substr($nExpediente,0,3).'.'.substr($nExpediente,3,5).'.'.substr($nExpediente,-1);
                break;
        }
        return $this->cMask;
    }

    function calcularEdad($fechaNacimiento) {
    	list($Y,$m,$d) = explode("-",$fechaNacimiento);
    	return( date("md") < $m.$d ? date("Y")-$Y-1 : date("Y")-$Y );
	}

    function currentMontch($monthNum){
        $sName = '';
        switch ($monthNum) {
            case 1:
                $sName = 'Enero';
                break;
            case 2:
                $sName = 'Febrero';
                break;
            case 3:
                $sName = 'Marzo';
                break;
            case 4:
                $sName = 'Abril';
                break;
            case 5:
                $sName = 'Mayo';
                break;
            case 6:
                $sName = 'Junio';
                break;
            case 7:
                $sName = 'Julio';
                break;
            case 8:
                $sName = 'Agosto'; 
                break;
            case 9:
                $sName = 'Septiembre'; 
                break;
            case 10:
                $sName = 'Octubre';
                break;
            case 11:
                $sName = 'Noviembre';
                break;
            case 12:
                $sName = 'Diciembre';
                break;
            default:                
                break;
        }
        return $sName;
    }

    function indicadores($nEscala){
        $aEscala = Configure::read('aEscala');
        return $aEscala[$nEscala];
    }

	public function formateaNota($sNota)
	{
		if (strlen($sNota) > 0 && $sNota != 'A' && $sNota != 'R' ) {
			return str_pad($sNota, 2, '0', STR_PAD_LEFT);
		}
		return $sNota;
	}

    function notaenletras($sNum = null){
        if( $sNum == "A" ){
            return "APROBADO";
        } elseif ( $sNum == "--" ){
        } elseif ( $sNum == "IN" ){
            return "CERO";
        }
        $sNum = round($sNum);
        $aLetras = array(
            '0' => 'CERO', '1' => "UNO", "DOS", "TRES", "CUATRO", "CINCO", "SEIS", "SIETE", "OCHO", "NUEVE",
            "DIEZ", "ONCE", "DOCE", "TRECE", "CATORCE", "QUINCE", "DIECISEIS", "DIECISIETE", "DIECIOCHO",
            "DIECINUEVE", "VEINTE"
        );    
        return $aLetras[intval($sNum)];
    }    
    
    function escalaNota($nValor){
        switch ($nValor) {
            case $nValor == 1 || $nValor <= 5:
                $sNota = 1;
                break;
            case $nValor == 6 || $nValor <= 10:
                $sNota = 2;
                break;
            case $nValor == 11 || $nValor <= 15:
                $sNota = 3;
                break;
            case $nValor == 16 || $nValor <= 20:
                $sNota = 4;
                break;
            case $nValor == 21 || $nValor <= 25:
                $sNota = 5;
                break;
            case $nValor == 26 || $nValor <= 30:
                $sNota = 6;
                break;
            case $nValor == 31 || $nValor <= 35:
                $sNota = 7;
                break;
            case $nValor == 36 || $nValor <= 40:
                $sNota = 8;
                break;
            case $nValor == 41 || $nValor <= 45:
                $sNota = 9;
                break;
            case $nValor == 46 || $nValor <= 50:
                $sNota = 10;
                break;
            case $nValor == 51 || $nValor <= 55:
                $sNota = 11;
                break;
            case $nValor == 56 || $nValor <= 60:                
                $sNota = 12;
                break;
            case $nValor == 61 || $nValor <= 65:
                $sNota = 13;
                break;
            case $nValor == 66 || $nValor <= 70:
                $sNota = 14;
                break;
            case $nValor == 71 || $nValor <= 75:
                $sNota = 15;
                break;
            case $nValor == 76 || $nValor <= 80:
                $sNota = 16;
                break;
            case $nValor == 81 || $nValor <= 85:
                $sNota = 17;
                break;
            case $nValor == 86 || $nValor <= 90:
                $sNota = 18;
                break;
            case $nValor == 91 || $nValor <= 95:
                $sNota = 19;
                break;
            case $nValor == 96 || $nValor <= 100:
                $sNota = 20;
                break;           
            default:
                $sNota = "";
                break;
        }
        return $sNota;
    }    
}