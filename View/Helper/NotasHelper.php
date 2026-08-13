<?php
class NotasHelper extends AppHelper {

    public function notaminima($nTipoNota,$aValues)
    {
        if ( $nTipoNota == 0 ) {
            if ( $aValues['ContenidoCurso']['escala'] == 1 ) {
                return 10;
            } elseif ( $aValues['ContenidoCurso']['escala'] == 2 ) {
                return $aValues['ContenidoCurso']['ponderacion'] / 2;
            } elseif ( $aValues['ContenidoCurso']['escala'] == 3 ) {
                return 55;
            } else {
                return 50;
            }
        } else {
            return "A";
        }
    }

    public function acumulado($nTipoNota, $aValues)
    {
        if ( $nTipoNota == 0 ) {

            $nTotal = 0; $nValor = 0;
            foreach ( $aValues as $key ) {
                if (strlen( $key['EstudianteNota']['calificacion'] ) > 0) {
                    if ( $key['ContenidoCurso']['escala'] == 1 ) {
                        $nTotal += ( str_replace(",",".",$key['EstudianteNota']['calificacion']) * $key['ContenidoCurso']['ponderacion'] / 100 );
                    } elseif ( $key['ContenidoCurso']['escala'] == 2 ) {
                        $nValor += str_replace(",",".",$key['EstudianteNota']['calificacion']);
                    } elseif ( $key['ContenidoCurso']['escala'] == 3 ) {
                        $nTotal += $key['EstudianteNota']['calificacion'];
                    } else {
                        $nTotal += $key['EstudianteNota']['calificacion'];
                    }
                }
            }
            if ( $nValor > 0 ) {
                $nTotal = $nValor ; // $this->escala($nValor);
            }

        } else {

            $nTotal = ""; $nTotalApr = 0; $nTotalApl = 0;
            foreach ($aValues as $key ) {
                if ( $key['EstudianteNota']['calificacion'] == "A" ) {
                    $nTotalApr++;
                }
                if( $key['EstudianteNota']['calificacion'] == "R" ) {
                    $nTotalApl++;
                }                
            }

            if ( $nTotalApr > 0 || $nTotalApl > 0 ) {
                $nTotal = ( $nTotalApr > $nTotalApl ) ? "A" : "R";
            }            
        }

        return $nTotal;

    }

    public function colornota($nTipoNota,$sCalificacion,$sNotaMinima)
    {
        if ( $nTipoNota == 0 && $sCalificacion >= $sNotaMinima ) {
            return "text-primary";
        } elseif ( $nTipoNota == 0 && $sCalificacion < $sNotaMinima ) {
            return "text-danger";
        } elseif ( $nTipoNota == 1 && $sCalificacion == "A" ) {
            return "text-primary";
        } elseif ( $nTipoNota == 1 && $sCalificacion == "R" ) {
            return "text-danger";
        } else {
            return "text-danger";
        }
    }

    function escala( $nValor )
    {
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