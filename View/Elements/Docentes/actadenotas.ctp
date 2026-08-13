<?php $nIdx = 1; $nCont = 0;?>
<?php foreach ($aNotas as $key) : ?>
    <tr>
        <td><?php echo $nIdx;?></td>
        <!--td><?php echo $this->Decorate->FNE($key['expediente']);?></td-->
        <td><?php echo $this->Decorate->FNC($key['cedula']);?></td>
        <td><?php echo $key['name'];?></td>
        <?php 
            $nPos = 0; $nDef = 0; $nSuma = 0; $nLen = 5;
            $nEvt = count($key['evaluaciones']); $nCual = 0;
        ?>
        <?php foreach( $key['evaluaciones'] as $col) : ?>
            <?php
                $nEscala = $aContenidos[$nCual]['ContenidoCurso']['escala'];
                $nDecimal = $aContenidos[$nCual]['ContenidoCurso']['decimales'];
                $sNota = trim($col['EstudianteNota']['calificacion']);
                $sNota = str_replace(',','.',$sNota);
                $nValue = 0;
                if ( $nEscala == 1 || $nEscala == 3) {
                    $sNotaMinima = 10;
                } else {
                    $sNotaMinima = $aContenidos[$nCual]['ContenidoCurso']['ponderacion'] / 2;
                }
            ?>
            <?php $sColor = ($sNota == "A" || intval($sNota) >= $sNotaMinima) ? "text-primary" : "text-danger";?>
            <td class="text-center <?php echo $sColor?>">
                <?php 
                    if ($aMateria['tipo_nota'] == 0) {
                        echo $sNota != "" ? str_pad($sNota,2,'0',STR_PAD_LEFT) : "";
                    } else {
                        echo $sNota;
                    }
                ?>                
            </td>
            <?php 
                $nPos++;
                if( strlen($sNota) > 0 && $aMateria['tipo_nota'] == 1 && $sNota == "A" )
                {
                    $nDef = "A";
                    $nSuma = "A";
                    $nCont++;

                } elseif( strlen($sNota) > 0 && $aMateria['tipo_nota'] == 1 && $sNota == "R" ){

                    $nDef = "R";
                    $nSuma = "R";
                    $nCont++;

                } elseif( strlen($sNota) > 0 && $aMateria['tipo_nota'] == 0 && $sNota != "A" ){

                    if( $nEscala == 1 )
                    {

                        $nValue = $sNota * $aContenidos[$nCual]['ContenidoCurso']['ponderacion'] / 100;
                        $nDef += $nValue;
                        $nSuma += $sNota;

                    } elseif ( $nEscala == 2 ){

                        $nDef += $sNota ; 
                        if ($nDef <= 100) 
                        {
                            $nSuma = $this->Escala->Nota($nDef);
                        } else {
                            $nSuma = "Error";
                        }                        

                    } else {

                        $nValue = $sNota ;
                        $nDef   = $sNota;
                        $nSuma  = $sNota;
                    }
                    $nCont++;
                } else {
                    //$nDef = "";
                }
                if( $nPos == $nEvt ) 
                { 
                    $sColorNota = ($sNota == "A" || intval($nDef) >= $sMinima) ? "text-primary" : "text-danger";?>
                    <td class="text-center <?php echo $sColorNota?>">
                        <?php if( $aMateria['tipo_nota'] == 0 ) : ?>
                            <?php echo $nDef != "" ? str_pad(number_format($nDef,$nDecimal),2,'0',STR_PAD_LEFT) : "" ?>
                        <?php else: ?>
                            <?php echo $nDef != "" ? $nDef : "" ?>
                        <?php endif; ?>
                    </td><?php

                    if( $nEscala == 1 )
                    {

                        if($nDef != "" )
                        {
                            $nDef = $aMateria['tipo_nota'] == 0 ? str_pad(number_format($nDef,$nDecimal),2,'0',STR_PAD_LEFT) : $nDef;                            
                        }                        

                    } elseif( $nEscala == 2 ) {

                        if ($nDef != "" ) 
                        {
                            $nDef = $this->Escala->Nota($nDef); //$sNota;
                        }

                    }else {
                        if ($nDef != "")
                        {
                            $nDef = $aMateria['tipo_nota'] == 0 ? str_pad(number_format($nDef,$nDecimal),2,'0',STR_PAD_LEFT) : $nDef;
                        }
                    }?>
                    <?php $sColorNota = ($sNota == "A" || intval($nDef) >= $sMinima) ? "text-primary" : "text-danger";?>
                    <td class="text-center <?php echo $sColorNota?>">
                        <?php if( $aMateria['tipo_nota'] == 0 && $nDef != "" ) : ?>
                            <?php $nDef = str_pad($nDef,2,'0',STR_PAD_LEFT)  ?>
                        <?php endif; ?>
                        <?php echo ($nDef != "" && $nSuma != "Error") ? $nDef : ( $nDef != "" && $nSuma == "Error" ? "Error": '' ) ?>
                        <?php $nCont = 0; ?>
                    </td>
                    <td class="text-center">
                        <?php echo $nSuma != "" ? $aDocente['Usuario']['username'] : "";?>
                    </td><?php
                }
            ?>            
            <?php $nCual++; ?>
        <?php endforeach; ?>
    </tr>
    <?php $nIdx++; ?>
<?php endforeach; ?>
