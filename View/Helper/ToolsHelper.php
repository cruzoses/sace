<?php
class ToolsHelper extends AppHelper {

    function getUserAlias(array $userActivo)
    {
        $aFirst = explode(' ',$userActivo['nombres']);
        $aLast  = explode(' ',$userActivo['apellidos']);
        return $aFirst[0] .' '. $aLast[0];
    }

    function showprogress($value) {
        $width = round($value / 100, 2) * 100;
        return sprintf(
            '<div class="progress-container">
                <div class="progress-bar" style="width: %s%%"></div>
            </div>', $width);
    }    
}
