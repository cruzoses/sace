<?php $this->layout = 'default' ?>
<div class="box box-warning">
    <div class="box-header with-border">
        <h3 class="box-title">
            <i class="fa fa-book"></i>&nbsp;ACTA DE NOTAS&nbsp;<strong><?php echo $aCurso['Periodo']['name'];?></strong>
        </h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<?php echo $this->Html->link('<i class="fa fa-sign-out"></i>',
				array(
                    'controller' => 'Profesores',
                    'action' => 'asignaciones','?' => array('DocenteId' => $nDocenteId)
                ),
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
                <th class="bg-gray text-center" colspan="1">No.Curso</th>
            </tr>
            <tr>
                <td class="text-left" colspan="3">
                    <?php echo $this->Decorate->FNC($aCurso['Docente']['cedula']).": ".
                        $aCurso['Docente']['nombres'].' '.$aCurso['Docente']['apellidos'];
                    ?>
                </td>
                <td class="text-center" colspan="1"><?php echo $nCursoId ?></td>
            </tr>
        </table>
    </div>
</div>
<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-child"></i>&nbsp;Lista de Participantes</h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<?php echo $this->Html->link('<i class="fa fa-sign-out"></i>',
				array(
                    'controller' => 'Profesores',
                    'action' => 'asignaciones','?' => array('DocenteId' => $nDocenteId)
                ),
				array('class' => 'btn btn-box-tool', 'title' => 'cerrar', 'escape' => false));
			?>
        </div>
    </div>
    <div class="box-body no-padding">
        <?php if($userActivo['rol_id'] <= 2) : ?>
        <div class="box-header">
            <h3 class="box-title">Evaluaciones&nbsp;</h3>
            <?php for ($i=0; $i < $nContenidos ; $i++) : ?> 
                <?php echo $this->Html->link(str_pad(strval($i+1),2,"0",STR_PAD_LEFT),
                    array(
                        'controller' => 'Docentes',
                        'action' => 'carganotas',$nCursoId,$nDocenteId,$aContenidos[$i]['ContenidoCurso']['id'],$i+1
                    ),
                    array('class'=>'btn btn-default btn-xs','title' => $aContenidos[$i]['ContenidoCurso']['detalle']))
                ?>
            <?php endfor; ?>
        </div>
        <?php endif ?>
        <table class="table table-hover table-condensed">
            <thead>
                <th>No.</th>
                <th>C&eacute;dula</th>
                <th>Apellidos</th>
                <th>Nombres</th>
                <?php $nCol = 1 ?>
                <?php foreach($aContenidos as $key) : ?>
                    <th class="text-center"><?php echo "$nCol(".$key['ContenidoCurso']['ponderacion']."%)"?></th>
                    <?php $nCol++ ?>
                <?php endforeach; ?>
                <th class="text-center">Acumulado</th>
                <th class="text-center">Calificaci&oacute;n</th>
                <th>Responsable</th>
            </thead>
            <tbody>
                <?php $nFila = 1 ?>
                <?php foreach ($aEstudiantes as $key ) : ?>
                    <tr>
                        <td><?php echo $nFila ?></td>
                        <td>
                            <?php 
                            if ( $userActivo['rol_id'] == 1 ) {
                                echo $this->Html->link($this->Decorate->FNC( $key['Estudiante']['cedula'] ),
                                    array('controller' => 'EstudianteNotas','action' => 'notas','?' => array(
                                        'EstudianteId' => $key['Estudiante']['id'], 
                                        'CursoId' => $nCursoId,'DocenteId' => $nDocenteId)),
                                    array('class' => 'btn btn-default btn-xs')
                                );
                            } else {
                                echo $this->Decorate->FNC( $key['Estudiante']['cedula'] );
                            }                            
                            ?>
                        </td>
                        <td><?php echo $key['Estudiante']['apellidos'] ?></td>
                        <td><?php echo $key['Estudiante']['nombres'] ?></td>
                        <?php foreach( $key['Calificaciones'] as $value ) : ?>
                            <?php
                                $sNotaMinima = $this->Notas->notaminima($nTipoNota,$value);
                                $sColorNota = $this->Notas->colornota($nTipoNota,$value['EstudianteNota']['calificacion'],$sNotaMinima);
                            ?>
                            <td class="text-center <?php echo $sColorNota?>">
                                <?php
                                    if ( $value['EstudianteNota']['calificacion'] != "") {
                                        echo $nTipoNota == 0 ?
                                            number_format($value['EstudianteNota']['calificacion']) : 
                                            $value['EstudianteNota']['calificacion'];
                                    } else {
                                        echo "";
                                    }
                                ?>
                            </td>
                        <?php endforeach; ?>
                        <?php 
                            $nAcumulado = $this->Notas->acumulado( $nTipoNota,$key['Calificaciones'] );
                            if( $nTipoNota == 0 && $nAcumulado > 20 && $nAcumulado < 60 ){                                
                                $sColorNota = $this->Notas->colornota($nTipoNota, $nAcumulado, 60);
                            } else {
                                $sColorNota = $this->Notas->colornota($nTipoNota, $nAcumulado, $sRequisito);
                            }                            
                        ?>
                        <td class="text-center <?php echo $sColorNota?>">
                            <?php
                                echo $nTipoNota == 0 ? number_format($nAcumulado,2) : $nAcumulado;
                            ?>
                        </td>
                        <?php                             
                            if( $nTipoNota == 0 && $nAcumulado > 20){
                                $nAcumulado = $this->Notas->escala($nAcumulado);
                            }                            
                            $sColorNota = $this->Notas->colornota( $nTipoNota, $nAcumulado, $sRequisito);
                        ?>
                        <td class="text-center <?php echo $sColorNota?>">
                            <?php 
                                if ($nAcumulado != "" ) {
                                    if( $nTipoNota == 0 && $nAcumulado > 20){
                                        $nAcumulado = $this->Notas->escala($nAcumulado);
                                    }
                                    echo  $nTipoNota == 0 ? 
                                        number_format(round($nAcumulado,0,PHP_ROUND_HALF_UP),2) : 
                                            $nAcumulado ;
                                }
                            ?>
                        </td>
                        <td><?php echo $nAcumulado != "" ? $sResponsable: "" ?></td>
                    </tr>
                    <?php $nFila++ ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="box-footer">
        <?php echo $this->Html->link('<i class="fa fa-print"></i>&nbsp;Imprimir Acta',
            array('action' => 'asignaciones','?' => array('DocenteId' =>$nDocenteId)),
            array('class' => 'btn bg-orange pull-left','escape' => false)) 
        ?>
        <?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Regresar',
            array('action' => 'asignaciones','?' => array('DocenteId' =>$nDocenteId)),
            array('class' => 'btn bg-maroon pull-right','escape' => false)) 
        ?>
    </div>
</div>
