<?php echo $this->Element('Docentes/ficha',array('aDocente' => $aDocente));?>

<?php if( count( $aListaCursos) > 1 ) :?>
    <div class="box no-shadow no-border no-bg">
        <strong>Períodos</strong>
        <?php for( $i=0; $i < count($aListaCursos); $i++) : ?>
            <?php echo $this->Html->link($aListaCursos[$i]['Periodo']['codigo'],
                array('action' => 'cursosasignados',$aDocente['Docente']['id'],$aListaCursos[$i]['Curso']['periodo_id']),
                array('class' => 'btn btn-default btn-sm'));
            ?>
        <?php endfor; ?>
    </div>
<?php endif; ?>

<?php if( !empty($aCursos) ) : ?>

    <div class="box box-default box-solid">

        <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-book"></i>&nbsp;Cursos Asignados</h3>
        </div>

        <div class="box-body table-responsive">

            <table class="table table-hover table-condensed">

                <thead>
                    <tr>
                        <th><strong>No.</strong></th>
                        <th><strong>Per&iacute;odo</strong></th>
                        <th><strong>Asignaci&oacute;n</strong></th>
                        <th><strong>Programa</strong></th>
                        <th><strong>Asignatura</strong></th>
                        <th><strong>Nombre de la Asignatura</strong></th>
                        <th class="text-center"><strong>Cr&eacute;ditos</strong></th>
                        <th class="text-center"><strong>Secci&oacute;n</strong></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $nRow = 1?>
                    <?php foreach($aCursos as $curso) : ?>
                        <tr>
                            <td><?php echo $nRow;?></td>
                            <td><?php echo h($curso['Periodo']['codigo']);?></td>
                            <td><?php echo h($curso['Curso']['id']);?></td>
                            <td><?php echo $curso['Programa']['codigo'];?></td>
                            <td><?php echo $curso['Asignatura']['codigo'];?></td>
                            <td><?php echo $curso['Asignatura']['nombre'];?></td>
                            <td class="text-center"><?php echo $curso['Asignatura']['creditos'];?></td>
                            <td class="text-center">
                                <?php echo $this->Html->link($curso['Curso']['seccion'],
                                    array('action' => 'listadeclase',$aDocente['Docente']['id'],$curso['Curso']['id']),
                                    array('class' => 'btn btn-default btn-xs'));
                                ?>
                            </td>
                        </tr>
                        <?php $nRow++;?>
                    <?php endforeach; ?>
                </tbody>

            </table>

        </div>

        <div class="box-footer"></div>
        
    </div>

<?php endif; ?>

<?php if( !empty($aCursosPostgrado) ) : ?>
    <?php echo $this->Element('Docentes/cursospnfa',array('aCursosPostgrado'=> $aCursosPostgrado))?>
<?php endif; ?>

<script type="text/javascript">
	$(document).ready(function () {
		$('#modulo').text("Docente > Cursos Asignados");
	});
</script>