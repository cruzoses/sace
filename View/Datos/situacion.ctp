<?php App::uses('CakeSession', 'Model/Datasource'); ?>

<?php echo $this->element('Datos/ficha',array('estudiante' => $estudiante, 'showOptions' => true)); ?>

<?php if( count($aSituacion) > 0) : ?>
    <?php
        $nIdx = 0;
        $aResult = array();
        $nTotal  = count($aSituacion);
        while ($nIdx < $nTotal) {
            $nPrograma          = $aProgramas[$nIdx]['id'];
            $aName[$nIdx]       = $aProgramas[$nIdx]['name'];
            $aNotaMinima[$nIdx] = $aProgramas[$nIdx]['nota_minima'];
            $nProgramaCreditos  = $aProgramas[$nIdx]['creditos'];
            if( isset( $aSituacion[$nIdx]['Asignatura'] ) ) { ?>
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-cog"></i>&nbsp;<?php echo $aName[$nIdx];?></h3>
                        <div class="box-tools pull-right">
                            <?php if( isset( $aSituacion[$nIdx]['Asignatura'] ) ) : ?>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-default btn-xs">Imprimir</button>
                                    <button type="button" class="btn btn-default btn-xs dropdown-toggle" data-toggle="dropdown">
                                        <span class="caret"></span>
                                        <span class="sr-only">Toggle Dropdown</span>
                                    </button>
                                    <ul class="dropdown-menu" role="menu">
                                        <li>
                                            <?php echo $this->Html->link('Situación Académica',
                                                array('controller'=>'reportes','action'=>'situacion',$nIdx,$estudiante['Estudiante']['id']));
                                            ?>
                                        </li>
                                        <li>
                                            <?php echo $this->Html->link('Certificacón de Notas',
                                                array('controller'=>'reportes','action'=>'certificacion',$nIdx,$estudiante['Estudiante']['id']));
                                            ?>
                                        </li>
                                        <li>
                                            <?php echo $this->Html->link('Constancia de Culminación',
                                                array('controller'=>'reportes','action'=>'culminacion',$nIdx,$estudiante['Estudiante']['id']));
                                            ?>
                                        </li>
                                        <li class="divider"></li>
                                        <?php if($aProgramas[$nIdx]['pasantia']) : ?>                                
                                            <li>
                                                <?php echo $this->Html->link('Solvencia Para Practica',
                                                    array('controller'=>'reportes','action'=>'solvencia',$nIdx,$estudiante['Estudiante']['id']));
                                                ?>
                                            </li>                                
                                        <?php endif; ?>
                                        <li><a href="#">Exportar a Excel</a></li>s
                                    </ul>
                                </div>
                            <?php endif; ?>
                            <button type="button" class="btn btn-box-tool" data-widget="collapse">
                                <i class="fa fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="box-body table-responsive no-padding">
                        <table class="table table-bordered table-condensed" id="Tabla<?php echo $nIdx;?>">
                            <thead>
                                <tr>
                                    <th class="text-center">No</th>
                                    <th class="text-center">Tra</th>
                                    <th>Grupo</th>
                                    <th>C&oacute;digo</th>
                                    <th class="text-center">Cr&eacute;ditos</th>
                                    <th>Unidad Curricular</th>
                                    <th class="text-center">Nota</th>
                                    <th class="text-center">Per&iacute;odo</th>
                                    <th class="text-center">Secci&oacute;n</th>
                                    <th>Responsable</th>
                                    <th class="oculto"></th>
                                    <th class="oculto"></th>
                                    <th class="oculto"></th>
                                </tr>
                            </thead>
                            <tbody id="Situacion<?php echo $nIdx;?>">
                                <?php
                                    $nCont = 0; $nTotCre = 0; $nTotCreA = 0;                                    
                                    $nAprobadas = 0; $nReprobadas = 0; $nIdxSA = 0; $nIdxPR = 0;
                                    $nRows = count($aSituacion[$nIdx]['Asignatura']);
                                    while ($nCont < $nRows) {
                                        $sColor  = 'text-muted';
                                        $sNota   = $aSituacion[$nIdx]['Asignatura'][$nCont]['nota'];
                                        $sRegla  = $aSituacion[$nIdx]['Programa']['nota_minima'];
                                        $sMinima = $aSituacion[$nIdx]['Asignatura'][$nCont]['nota_minima'];
                                        $nCreditos = $aSituacion[$nIdx]['Asignatura'][$nCont]['creditos'];
                                        $nLargo = strlen($sMinima);
                                        if ($nLargo == 0 && $sNota === 'A') {
                                            $sColor = "text-primary";
                                            $nTotCre += $nCreditos;                                            
                                            $nAprobadas++;
                                        } elseif( $nLargo == 0 && is_numeric($sNota) && intval($sNota) >= intval($sRegla)) {
                                            $sColor = "text-primary";
                                            $nIdxSA += $sNota * $aSituacion[$nIdx]['Asignatura'][$nCont]['creditos'];
                                            $nIdxPR += $sNota * $aSituacion[$nIdx]['Asignatura'][$nCont]['creditos'];
                                            $nTotCre += $aSituacion[$nIdx]['Asignatura'][$nCont]['creditos'];
                                            $nAprobadas++;
                                        } elseif( $nLargo == 0 && is_numeric($sNota) && $nCreditos == 0 && intval($sNota) >= 10) {
                                            $sColor = "text-primary";
                                            $nIdxSA += $sNota * $aSituacion[$nIdx]['Asignatura'][$nCont]['creditos'];
                                            $nIdxPR += $sNota * $aSituacion[$nIdx]['Asignatura'][$nCont]['creditos'];
                                            $nTotCre += $aSituacion[$nIdx]['Asignatura'][$nCont]['creditos'];
                                            $nAprobadas++;
                                        } elseif( $nLargo > 0  && is_numeric($sNota) && $nCreditos > 0 && intval($sNota) >= intval($sMinima) ) {
                                            $sColor = "text-primary";
                                            $nIdxSA += $sNota * $aSituacion[$nIdx]['Asignatura'][$nCont]['creditos'];
                                            $nIdxPR += $sNota * $aSituacion[$nIdx]['Asignatura'][$nCont]['creditos'];
                                            $nTotCreA += $aSituacion[$nIdx]['Asignatura'][$nCont]['creditos'];
                                            $nTotCre += $aSituacion[$nIdx]['Asignatura'][$nCont]['creditos'];
                                            $nAprobadas++;
                                        } elseif( $nLargo == 0 && is_numeric($sNota) && $nCreditos > 0 && intval($sNota) >= 10 && $aSituacion[$nIdx]['Asignatura'][$nCont]['perido_actual'] == false) {
                                            $sColor = "text-primary";
                                            $nIdxSA += $sNota * $aSituacion[$nIdx]['Asignatura'][$nCont]['creditos'];
                                            $nIdxPR += $sNota * $aSituacion[$nIdx]['Asignatura'][$nCont]['creditos'];
                                            $nTotCre += $aSituacion[$nIdx]['Asignatura'][$nCont]['creditos'];
                                            $nAprobadas++;
                                            } else {
                                            $nReprobadas++;
                                            $aReprobadas[$nIdx] = $aSituacion[$nIdx]['Asignatura'][$nCont]['codigo'];
                                            $sColor = "text-danger";
                                        }
                                        $nTotCreA = $nTotCre;
                                    ?>                                    
                                    <tr>
                                        <td class="text-center"><?php echo $nCont+1 ?></td>
                                        <td class="text-center"><?php echo $aSituacion[$nIdx]['Asignatura'][$nCont]['trayecto']?></td>
                                        <td><?php echo $aSituacion[$nIdx]['Asignatura'][$nCont]['grupo']?></td>
                                        <td><?php echo $aSituacion[$nIdx]['Asignatura'][$nCont]['codigo']?></td>
                                        <td class="text-center"><?php echo $aSituacion[$nIdx]['Asignatura'][$nCont]['creditos']?></td>
                                        <td><?php echo $aSituacion[$nIdx]['Asignatura'][$nCont]['nombre']?></td>
                                        <td class="<?php echo $sColor?> text-center">
                                            <?php if($aSituacion[$nIdx]['Asignatura'][$nCont]['tipo_nota'] == 0) : ?>
                                                <?php if( $aSituacion[$nIdx]['Asignatura'][$nCont]['nota'] != "") : ?>
                                                    <?php echo str_pad($aSituacion[$nIdx]['Asignatura'][$nCont]['nota'],2,'0',STR_PAD_LEFT) ?>
                                                <?php endif; ?>
                                            <?php else : ?>
                                                <?php echo $aSituacion[$nIdx]['Asignatura'][$nCont]['nota'] ?>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $aSituacion[$nIdx]['Asignatura'][$nCont]['periodo']?></td>
                                        <td class="text-center">
                                            <?php echo $aSituacion[$nIdx]['Asignatura'][$nCont]['seccion']?>
                                        </td>
                                        <td><?php echo $aSituacion[$nIdx]['Asignatura'][$nCont]['responsable']?></td>
                                    </tr><?php
                                        $nCont++;
                                    }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="box-footer">
                        <table class="table table-bordered table-condensed">
                            <?php 
                                $aResult['totcre'][$nIdx] = $aSituacion[$nIdx]['Resultado']['totcre'];                                                                 
                            ?>
                            <tr>                        
                                <td class="text-right" style colspan="1">Total Cr&eacute;ditos </td>
                                <td class="text-center" style=" width:10%" colspan="1"><?php echo $nProgramaCreditos ;?></td>                                
                            </tr>
                            <?php 
                                $aResult['totasi'][$nIdx] = $nCont;
                                $aSituacion[$nIdx]['Resultado']['totasi'] = $nCont;
                            ?>
                            <tr>
                                <td class="text-right" style colspan="1">Total Asignaturas </td>
                                <td class="text-center" style=" width:10%" colspan="1"><?php echo $nCont;?></td>
                            </tr>
                            <?php 
                                $aResult['creapr'][$nIdx] = $nTotCre;
                                $aSituacion[$nIdx]['Resultado']['creapr'] = $nTotCre;
                            ?>
                            <tr>
                                <td class="text-right" style colspan="1">Total Cr&eacute;ditos Aprobados </td>
                                <td class="text-center" style=" width:10%" colspan="1"><?php echo $nTotCreA ?></td>
                            </tr>
                            <?php 
                                $aResult['asiapr'][$nIdx] = $nAprobadas;
                                $aSituacion[$nIdx]['Resultado']['asiapr'] = $nAprobadas;
                            ?>
                            <tr>
                                <td class="text-right" style colspan="1">Total Asignaturas Aprobadas </td>
                                <td class="text-center" style=" width:10%" colspan="1"><?php echo $nAprobadas;?></td>
                            </tr>
                            <tr>
                                <td class="text-right" style colspan="1">Total Asignaturas Reprobadas </td>
                                <td class="text-center" style=" width:10%" colspan="1"><?php echo $nReprobadas;?></td>
                            </tr>
                            <tr>
                                <?php $ISA = $nIdxSA > 0 ? $nIdxSA / $nTotCreA : 0 ?>
                                <td class="text-right" style colspan="1">Indice de Situaci&oacute;n Acad&eacute;mica</td>
                                <td class="text-center" style=" width:10%" colspan="1"><?php echo number_format($ISA,4);?></td>
                            </tr>
                            <?php 
                                $IRA = $aIndices[$nIdx][1]; $aResult['indpro'][$nIdx] = $aIndices[$nIdx][1];
                                $aSituacion[$nIdx]['Resultado']['indpro'] = $aIndices[$nIdx][1]
                            ?>
                            <tr>                        
                                <td class="text-right" style colspan="1">Indice de Proceso</td>
                                <td class="text-center" style=" width:10%" colspan="1"><?php echo number_format($IRA,4);?></td>
                            </tr>
                            <?php 
                                $nPorcentaje = ($nAprobadas * 100) / $nCont; 
                                $aResult['porapr'][$nIdx] = $nPorcentaje;
                                $aSituacion[$nIdx]['Resultado']['porapr'] = $nPorcentaje;
                            ?>
                            <tr>                        
                                <td class="text-right" style colspan="1">Porcentaje Aprobado</td>
                                <td class="text-center" style=" width:10%" colspan="1"><?php echo number_format($nPorcentaje,2)."%";?></td>
                            </tr>
                            <?php if( $nPorcentaje == 100 && $aCarreras[$nIdx]['culminado'] == 0 && $nTotCreA >= $nProgramaCreditos ) : ?>
                                <tr>
                                    <td colspan="2">
                                        <?php echo $this->Html->link('Registrar En Acto de Grado',
                                            array('controller' => 'graduandos', 'action' => 'registro',$nPrograma,$estudiante['Estudiante']['id'],$IRA),
                                            array('class' => 'btn btn-success pull-right'))?>
                                    </td>
                            </tr>                                
                            <?php endif; ?>
                        </table>
                    </div>
                </div><?php
            } else { ?>
                <div class="box box-danger">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-cog"></i>&nbsp;<?php echo $aName[$nIdx];?></h3>
                        <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse">
                            <i class="fa fa-minus"></i>
                        </button>
                    </div>                    
                    </div>
                    <div class="box-body">
                        <h4 class="text-center">Programa No tiene asignaturas asociadas</h4>
                    </div>
                </div><?php
            }
            $nIdx++;
        }        
        //SessionComponent::write('aSituacion', $aSituacion);
        CakeSession::write('aSituacion', $aSituacion);
    ?>
<?php endif; ?>

<script type="text/javascript">
    $(document).ready(function () {
        $('#Indicador').show();
        $('#Indicador').hide(1000);
    });
</script>