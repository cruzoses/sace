<?php
class DecorateHelper extends AppHelper {

    private $cMask;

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
}
?>