<?php
class NotaMinimaHelper extends AppHelper {

    public function getNotaMinima( $aPrograma = array(), $aAsignatura = array()){
        if (empty($aPrograma) || empty($aAsignatura)) {
            return 0;
        }
        
    }
}