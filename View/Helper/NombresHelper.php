<?php
class NombresHelper extends AppHelper {

    function docente($sValues = '', $aDatos = array()){

        $sCedulas = '';

        if( empty($sValues) || empty($aDatos) ){
            return '';
        }

        $aValues = explode(',',$sValues);

        foreach ($aValues as $key) {
            $aSearch[] = $aDatos[$key];
        }
        foreach ($aSearch as $key => $value) {
            $aTemp[] = $value;
        }
        foreach ($aTemp as $key => $value) {
            $aResult[] = explode(':',$value);
        }
        pr($aResult);exit;
        foreach ($aResult as $key => $value) {
            echo $value;
        }

        var_dump($sCedulas);exit;

        /*

        foreach ($aValues as $key) {
            $aSearch[] = array_filter($aDatos, function($k) use($key) {
                return $k == $key;
            }, ARRAY_FILTER_USE_KEY);
            //$aSearch[] = $aDatos[$key];
        }
        foreach($aSearch as $key => $value) {
            foreach ($value as $key ) {
                $aTemp[] = explode(':',$key) ;
            }
        }
        */
        pr($aTemp);exit;
        $sNombres = implode(':',$aTemp);
        var_dump($sNombres);exit;
        return implode(' : ',$aTemp);
    }
}
?>