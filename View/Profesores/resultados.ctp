<?php $this->layout = 'admin' ?>

<div class="box box-default">
    <div class="box-header with-border">
        <h3 class="box-title">
            <i class="fa fa-book"></i>&nbsp;ACTA DE NOTAS&nbsp;<strong><?php echo $aCurso['Periodo']['name'];?></strong>
        </h3>
        <div class="box-tools pull-right">
            <?php echo $this->Html->link('<i class="fa fa-sign-out"></i>',
                array('action' => 'asignaciones','?' => array('DocenteId' => $nDocente)),
                array('class' => 'btn btn-box-tool', 'title' => 'cerrar', 'escape' => false));
            ?>
        </div>
    </div>
    <div class="box-body table-responsive">
        <table class="table table-bordered table-condensed">
            <tr>
                <th class="bg-gray text-center">C&oacute;digo</th>
                <th class="bg-gray text-center">Asignatura</th>
                <th class="bg-gray text-center">Trayecto</th>
                <th class="bg-gray text-center">Secci&oacute;n</th>
            </tr>
            <tr>                
                <td class="text-center"><?php echo $aCurso['Asignatura']['codigo'] ?></td>
                <td class="text-center"><?php echo $aCurso['Asignatura']['nombre'] ?></td>
                <td class="text-center"><?php echo $aCurso['Trayecto']['codigo'] ?></td>
                <td class="text-center"><?php echo $aCurso['Curso']['seccion'] ?></td>
            </tr>
            <tr>
                <th class="bg-gray text-left" colspan="3">Profesor</th>
                <th class="bg-gray text-center" colspan="1">Asignaci&oacute;n</th>
            </tr>
            <tr>
                <td class="text-left" colspan="3">
                    <?php 
                    // Acceso a los datos del Docente correctamente cargados
                    echo $this->Decorate->FNC($aDocente['Docente']['cedula']).": ".
                    $aDocente['Docente']['nombres'].' '.$aDocente['Docente']['apellidos'];
                    ?>
                </td>
                <td class="text-center" colspan="1"><?php echo $aCurso['Curso']['id'] ?></td>
            </tr>
        </table>
    </div>
</div>

<div class="box box-default box-solid">
    <div class="box-header with-border">
        <h3 class="box-title">
            <i class="fa fa-info"></i>&nbsp;Lista de Participantes
        </h3>
    </div>
    <div class="box-body table-responsive no-padding">
        <div class="box-header">
            <h3 class="box-title">Evaluaciones&nbsp;</h3>
            <?php if($userActivo['rol_id'] == 1) : ?>
                <?php for ($i=0; $i < $nCols ; $i++) : ?> 
                    <?php echo $this->Html->link(str_pad(strval($i+1),2,"0",STR_PAD_LEFT),
                        '#',
                        array(
                            'class'=>'btn btn-default btn-xs btn-evaluacion',
                            'data-eval-index' => $i,
                            'data-eval-id' => $aContenidos[$i]['ContenidoCurso']['id'],
                            'data-ponderacion' => $aContenidos[$i]['ContenidoCurso']['ponderacion'],
                            'data-escala' => $aContenidos[$i]['ContenidoCurso']['escala'],
                            'data-tipo-nota' => $nTipoNota,
                            'title' => $aContenidos[$i]['ContenidoCurso']['detalle']
                        )
                    )
                    ?>
                <?php endfor;?>&nbsp;
                <?php echo $this->Html->link('Cerrar Acta','#', array(
                    'class' => 'btn bg-orange btn-xs pull-right', 'title' => 'Cerrar Acta',
                    'escape' => false))
                ?>
            <?php endif ?>
        </div>
        <?php $nIdx = 1 ?>
        <table class="table table-bordered table-hover table-condensed">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>C&eacute;dula</th>
                    <th>Nombres Y Apelidos</th>
                    <?php for ($i=0; $i < $nCols ; $i++) : ?>
                        <th class="text-center">
                            <?php echo $nIdx.' ('.$aContenidos[$i]['ContenidoCurso']['ponderacion'].'%)'?>
                        </th>
                        <?php $nIdx++; ?>
                        <?php if( $i == $nCols-1) : ?>
                            <th class="text-center">Total</th>
                            <th class="text-center">Nota</th>
                            <th class="text-center">Responsable</th>
                        <?php endif; ?>
                    <?php endfor; ?> 
                </tr>
            </thead>
            <tbody>
                <?php $nRow = 1; ?>
                <?php $nValor = 0; $nAcumulado = 0;?>
                <?php foreach($aParticipantes as $key) : ?>
                    <?php
                        $nValor = 0; $nAcumulado = 0; $nTotal = 0;
                    ?>
                    <tr>
                        <td><?php echo $nRow ?></td>
                        <td><?php echo $this->Decorate->FNC($key['Estudiante']['cedula']) ?></td>
                        <td><?php echo $key['Estudiante']['name'] ?></td>
                        <?php for($i = 0; $i < $nCols; $i++) : ?>
                            <?php 
                                //  Acceso directo al mapa de notas
                                $contenidoCursoId = $aContenidos[$i]['ContenidoCurso']['id'];
                                $notaData = $key['NotasMap'][$contenidoCursoId] ?? null; 
                                
                                $sRawValue = $notaData['calificacion'] ?? "";
                                $nEscala = $aContenidos[$i]['ContenidoCurso']['escala'];
                                $sValue = $sRawValue; 

                                //if (($nEscala == 1 || $nEscala == 2) && $sValue !== "" && is_numeric($sValue)) {
                                if (($nTipoNota == 0) && $sValue !== "" && is_numeric($sValue)) {
                                    $sValue = number_format(floatval($sValue), 2, '.', '');
                                }
                            ?>                            
                            <?php if( !empty($notaData) ) : ?>
                                <?php                                    
                                    if ($nTipoNota == 0) { // Cuantitativa
                                        if($nEscala == 1) { 
                                            $nMinima = 10;
                                        } elseif($nEscala == 2){ 
                                            $nMinima = $aContenidos[$i]['ContenidoCurso']['ponderacion'] / 2;
                                        } elseif($nEscala == 3){ 
                                            $nMinima = $sRequisito;
                                        } else { 
                                            $nMinima = $sRequisito; // Nota mínima del programa
                                        }
                                    } else { // Cualitativa
                                        $nMinima = "A"; 
                                    }

                                    // AZUL para Aprobado, ROJO para Reprobado
                                    $esAprobada = ($sRawValue != "" && (is_numeric($sRawValue) ? $sRawValue >= $nMinima : $sRawValue == $nMinima));
                                    
                                    if ($esAprobada)
                                    {
                                        $sColorNota = "text-primary"; // AZUL: Aprobado
                                    }elseif($sRawValue != ""){
                                        $sColorNota = "text-danger"; // ROJO: Reprobado
                                    }else{
                                        $sColorNota = "";
                                    }
                                    
                                    // --- CÁLCULO DEL ACUMULADO ---
                                    if ($sRawValue != "")
                                    {
                                        if ($nTipoNota == 0)
                                        {
                                            if ($nEscala == 1) 
                                            {
                                                $nValor = ( floatval($sRawValue) * floatval($aContenidos[$i]['ContenidoCurso']['ponderacion'])) / 100;
                                                $nAcumulado += $nValor;
                                            } elseif($nEscala == 2 ) {
                                                $nAcumulado += floatval($sRawValue);
                                            } elseif($nEscala == 3 ) {
                                                $nAcumulado += floatval($sRawValue);
                                            }else{
                                                $nAcumulado += floatval($sRawValue);
                                            }                                           
                                        } else {
                                            $nAcumulado = $sValue; 
                                        }                                        
                                    } 
                                ?>
                                <td class="text-center <?php echo $sColorNota ?> celda-nota-editable"
                                    data-student-id="<?php echo $key['Estudiante']['id'] ?>" 
                                    data-eval-id="<?php echo $contenidoCursoId ?>"
                                    data-col-index="<?php echo $i + 3; ?>" 
                                    data-current-grade="<?php echo $sValue ?>"
                                    data-escala="<?php echo $nEscala ?>" 
                                    data-tipo-nota="<?php echo $nTipoNota ?>"
                                    >
                                    <?php echo $sValue; ?>
                                </td>
                            <?php else : ?>
                                <td class="text-center celda-nota-editable"
                                    data-student-id="<?php echo $key['Estudiante']['id'] ?>" 
                                    data-eval-id="<?php echo $contenidoCursoId ?>"
                                    data-col-index="<?php echo $i + 3; ?>" 
                                    data-current-grade=""
                                    data-escala="<?php echo $nEscala ?>"
                                    data-tipo-nota="<?php echo $nTipoNota ?>"
                                    >
                                </td>
                            <?php endif; ?>
                        <?php endfor; ?>
                        
                        <?php 
                            // --- CÁLCULO DE TOTAL Y NOTA FINAL ---
                            if ($nTipoNota == 0) 
                            {
                                if ($nAcumulado > 100) {
                                    $nAcumulado = $nAcumulado / $nIndicadores;
                                }                                
                                $nTotal = round($nAcumulado, 0, PHP_ROUND_HALF_UP);
                                if ( isset($nEscala) && $nEscala > 1) {
                                    //$nTotal = floatval($this->Notas->escala($nTotal));
                                }
                                if (isset($nEscala) && $nEscala == 2) 
                                {
                                    $nTotal = floatval($this->Notas->escala($nAcumulado));
                                } elseif( isset($nEscala) && $nEscala == 3 ) {
                                    if ($nTotal > 20) {
                                        $nTotal = floatval($this->Notas->escala($nTotal));
                                    }
                                } else {
                                    $sColorNotaTotal = $nTotal >= $sRequisito ?
                                    'text-primary' : 'text-danger';
                                }
                                $sColorNotaTotal = $nTotal < $nMinima ? 'text-danger' : 'text-primary';
                            } else {
                                $nTotal = $nAcumulado;
                                $sColorNotaTotal = $nTotal == "A" ? 'text-primary' : 'text-danger';
                            }
                            if (empty($nAcumulado) || (is_numeric($nAcumulado) && $nAcumulado == 0 && count($key['NotasMap']) == 0)) {
                                $sColorNotaTotal = "";
                            }
                        ?>
                        <td class="text-center <?php echo $sColorNotaTotal ?>">
                            <?php 
                                if (!empty($nAcumulado) && (is_numeric($nAcumulado) || in_array($nAcumulado, ['A', 'R']))) 
                                {
                                    echo $nTipoNota == 0 ?
                                    number_format($nAcumulado, 2) : $nAcumulado;
                                }
                            ?>
                        </td>
                        <td class="text-center <?php echo $sColorNotaTotal ?>">
                            <?php 
                                if (!empty($nTotal) && (is_numeric($nTotal) || in_array($nTotal, ['A', 'R']))) 
                                {
                                    echo $nTipoNota == 0 ?
                                    str_pad($nTotal,2,"0",STR_PAD_LEFT) : $nTotal;
                                }
                            ?>
                        </td>
                        <td class="text-center">
                            <?php if( !empty($nTotal) && (is_numeric($nTotal) || in_array($nTotal, ['A', 'R']))) : ?>
                                <?php echo $aDocente['Usuario']['username'] ?? 'N/A'; // Acceso al username ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php $nRow++; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="box-footer">
        <?php echo $this->Html->link('<i class="fa fa-print"></i>&nbsp;Imprimir Lista', 
            array('controller' => 'reportes','action' => 'notasdecurso',$nCurso,$nDocente),
            array('class' => 'btn bg-orange btn-flat pull-left btn-imprimir-lista', 'escape' => false));
        ?>        
        <?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Volver',
            array('action' => 'asignaciones','?' => array('DocenteId' => $nDocente)),
            array('class' => 'btn bg-maroon btn-flat pull-right', 'escape' => false));
        ?>
    </div>
</div>
