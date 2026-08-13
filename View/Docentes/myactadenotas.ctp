<div class="box box-default">
    <div class="box-header with-border">
        <h3 class="box-title">
            <i class="fa fa-book"></i>&nbsp;ACTA DE NOTAS&nbsp;<strong><?php echo $aCurso['Periodo']['name'];?></strong>
        </h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<?php echo $this->Html->link('<i class="fa fa-sign-out"></i>',
				array('action' => 'listadeclase',$nDocente,$nCurso),
				array('class' => 'btn btn-box-tool', 'title' => 'cerrar', 'escape' => false));
			?>
        </div>
    </div>
    <div class="box-body table-responsive">
        <table class="table table-bordered table-condensed">
            <tr>
                <th class="bg-gray text-center">No.Curso</th>
                <th class="bg-gray text-center">C&oacute;digo</th>
                <th class="bg-gray text-center">Asignatura</th>
                <th class="bg-gray text-center">Trayecto</th>
                <th class="bg-gray text-center">Secci&oacute;n</th>
            </tr>
            <tr>
                <td class="text-center"><?php echo $nCurso ?></td>
                <td class="text-center"><?php echo $aCurso['Asignatura']['codigo'] ?></td>
                <td class="text-center"><?php echo $aCurso['Asignatura']['nombre'] ?></td>
                <td class="text-center"><?php echo $aCurso['Trayecto']['codigo'] ?></td>
                <td class="text-center"><?php echo $aCurso['Curso']['seccion'] ?></td>
            </tr>
            <tr>
                <th class="bg-gray text-left" colspan="4">Profesor</th>
                <th class="bg-gray text-center" colspan="1">Asignaci&oacute;n</th>
            </tr>
            <tr>
                <td class="text-left" colspan="4">
                    <?php echo $this->Decorate->FNC($aDocente['Docente']['cedula']).": ".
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
            <?php //echo 'CALIFICACIONES ' .$aCurso['Asignatura']['nombre']. ' TRAYECTO '.$aCurso['Trayecto']['codigo'] ?>
        </h3>
    </div>
    <div class="box-body table-responsive no-padding">
        <div class="box-header">
            <h3 class="box-title">Evaluaciones&nbsp;</h3>
            <?php for ($i=0; $i < $nCols ; $i++) : ?> 
                <?php echo $this->Html->link(str_pad(strval($i+1),2,"0",STR_PAD_LEFT),
                    '#',
                    array('class'=>'btn btn-default btn-xs','title' => $aContenidos[$i]['ContenidoCurso']['detalle']))
                ?>
            <?php endfor; ?>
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
                <?php $nRow = 1; $nValor = 0; $nAcumulado = 0;?>
                <?php foreach($aParticipantes as $key) : ?>
                    <?php $nValor = 0; $nAcumulado = 0; $nTotal = 0;?>
                    <tr>
                        <td><?php echo $nRow ?></td>
                        <td><?php echo $this->Decorate->FNC($key['Estudiante']['cedula']) ?></td>
                        <td><?php echo $key[0]['name'] ?></td>
                        <!--td><?php echo $key['Estudiante']['apellidos'].' '.$key['Estudiante']['nombres'] ?></td-->
                        <?php for($i = 0; $i < $nCols; $i++) : ?>
                            <?php if( isset($key['Nota'][$i]) ) : ?>
                                <?php
                                    $nEscala = $aContenidos[$i]['ContenidoCurso']['escala'];
                                    $sValue = $key['Nota'][$i]['EstudianteNota']['calificacion'];
                                    if ($nTipoNota == 0) 
                                    {                                    
                                        if($nEscala == 1)
                                        {
                                            $nMinima = 10;
                                        }elseif($nEscala == 2){
                                            $nMinima = $aContenidos[$i]['ContenidoCurso']['ponderacion'] / 2;
                                        }else{
                                            $nMinima = $sRequisito;
                                        }

                                    }else{
                                        $nMinima = "A";
                                    }
                                    if ( $key['Nota'][$i]['EstudianteNota']['calificacion'] >= $nMinima )
                                    {
                                        $sColorNota = "text-primary";
                                    }else{
                                        $sColorNota = "text-danger";
                                    }
                                ?>
                                <td class="text-center <?php echo $sColorNota ?>">
                                    <?php
                                        if ($sValue != "")
                                        {
                                            if ($nTipoNota == 0)
                                            {
                                                if ($nEscala == 1) 
                                                {
                                                    $nValor = ( floatval($key['Nota'][$i]['EstudianteNota']['calificacion']) * floatval($aContenidos[$i]['ContenidoCurso']['ponderacion'])) / 100;
                                                    $nAcumulado += $nValor;
                                                } elseif($nEscala == 2) {
                                                    $nAcumulado += floatval($key['Nota'][$i]['EstudianteNota']['calificacion']);
                                                }else{
                                                    $nAcumulado += floatval($key['Nota'][$i]['EstudianteNota']['calificacion']);
                                                }                                            
                                                echo str_pad($key['Nota'][$i]['EstudianteNota']['calificacion'],2,'0',STR_PAD_LEFT);
                                            } else {
                                                $nAcumulado = $key['Nota'][$i]['EstudianteNota']['calificacion'];
                                                echo $key['Nota'][$i]['EstudianteNota']['calificacion'];
                                            }                                        
                                        }
                                    ?>
                                </td>
                            <?php endif; ?>
                        <?php endfor; ?>
                        <?php 
                            if ($nTipoNota == 0) 
                            {
                                $nTotal = round($nAcumulado, 0, PHP_ROUND_HALF_UP);
                                if ($nEscala == 2) 
                                {
                                    $sColorNota = $nTotal < 55 ? 'text-danger' : 'text-primary';
                                    $nTotal = $this->Escala->nota($nAcumulado);
                                }
                            } else {
                                $nTotal = $nAcumulado;
                            }
                            if ( $nTotal >= $sRequisito) {
                                $sColorNota = "text-primary";
                            }else{
                                $sColorNota = "text-danger";
                            }
                        ?>
                        <td class="text-center <?php echo $sColorNota?>">
                            <?php 
                                if ($nAcumulado != "") 
                                {
                                    if( $nTipoNota == 0 )
                                    {
                                        echo str_pad($nAcumulado,2,"0",STR_PAD_LEFT);
                                    } else {
                                        echo $nAcumulado;
                                    }
                                }
                            ?>
                        </td>
                        <td class="text-center <?php echo $sColorNota ?>">
                            <?php 
                                if ($nTotal != "") 
                                {
                                    if( $nTipoNota == 0 )
                                    {
                                        echo str_pad($nTotal,2,"0",STR_PAD_LEFT);
                                    } else {
                                        echo $nTotal;
                                    }
                                }
                            ?>
                        </td>
                        <td class="text-center">
                            <?php if( $nTotal != "") : ?>
                                <?php echo $aDocente['Usuario']['username'] ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php $nRow++; ?>
                <?php endforeach; ?>
            </tbody>
            <tfoot class="no-padding">
                <tr>
                    <td colspan="7" class="text-center">
                        <?php //echo $this->Paginator->counter(array('format' => 'Página {:page} de {:pages}, Mostrando {:current} Registros de {:count} en total, Desde el registro {:start}, Hasta el {:end}'));?>
                    </td>
                </tr>
                <tr>
                    <td colspan="7" class="text-center">
                        <?php //echo $this->Paginator->pagination(array('ul' => 'pagination pagination-sm')); ?>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
	<div class="box-footer">
	    <?php echo $this->Html->link('<i class="fa fa-print"></i>&nbsp;Imprimir Lista', 
			array('controller' => 'reportes','action' => 'notasdecurso',$nCurso,$nDocente),
			array('class' => 'btn bg-orange btn-flat pull-left', 'escape' => false)); 
		?>
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Volver',
			array('action' => 'cursosasignados',$nDocente),
			array('class' => 'btn bg-maroon btn-flat pull-right', 'escape' => false)); 
		?>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function () {
		$('#modulo').text("Docente > Acta de Notas");
	});
</script>