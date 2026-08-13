<?php

if (!defined('DIR_REPORT')) {
    define('DIR_REPORT', WWW_ROOT . "files" .DS. "reportes" .DS);
}

App::import('Vendor','TCPDF',array('file' => 'TCPDF' .DS. 'tcpdf.php'));

class ReportesTcpdf extends TCPDF{

    public $cOutPut;
    public $cOutDir = DIR_REPORT;

    function __construct( $aDatos = array() ) {
        parent::__construct();
    }

	function checkbuffer(){
		while (ob_get_level() !== 0) {
			ob_end_clean();
		}
		return true;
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

    function savePdf( $filename ){
		if(file_exists(WWW_ROOT."files".DS."reportes".DS.$filename) ){
			unlink(WWW_ROOT."files".DS."reportes".DS.$filename);
		}
        file_put_contents( $this->cOutDir . $filename, $this->cOutPut);
    }
}