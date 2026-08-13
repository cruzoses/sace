<?php echo $this->Element('Docentes/ficha') ?>
<div class="box box-default box-solid">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-list"></i>&nbsp;Cursos Asignados</h3>
    </div>
    <div class="box-body table-responsive no-padding">
    <table class="table table-bordered table-hover table-condensed">
			<thead>
				<tr>
					<th>Asignaci&oacute;n</th>
					<th>Per&iacute;odo</th>
					<th>Program</th>
					<th>Trayecto</th>
					<th>Asignatura</th>
                    <th>Nombre de la Asignatura</th>
					<th class="text-center">Secci&oacute;n</th>
					<th class="text-center text-primary">Opciones</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($aCursos as $curso): ?>
					<tr>
						<td><?php echo h($curso['Curso']['id']); ?>&nbsp;</td>
						<td class="tool-tip" title = "<?php echo $curso['Periodo']['nombre']?>">
							<?php echo h($curso['Periodo']['codigo']);?>
						</td>
						<td class="tool-tip" title = "<?php echo $curso['Programa']['nombre']?>">
							<?php echo h($curso['Programa']['codigo']);?>
						</td>
						<td><?php echo h($curso['Trayecto']['nombre']);?></td>
						<td><?php echo h($curso['Asignatura']['codigo']);?></td>
                        <td><?php echo h($curso['Asignatura']['nombre']);?></td>
                        <td class="text-center"><?php echo h($curso['Curso']['seccion']);?></td>
						<td class="actions text-center">
							<?php echo $this->Html->link('<i class="fa fa-book"></i>', 
								array('action' => 'participantes_cursos', '?' => array(
                                    'DocenteId' => $nDocenteId, 'CursoId' => $curso['Curso']['id'] )
                                ),
								array('class'=>'btn bg-purple btn-xs','title'=>'Lista de Participantes','escape'=>false)); 
							?>&nbsp;
							<?php echo $this->Html->link('<i class="fa fa-database"></i>',
								array('action' => 'calificaciones', '?' => array( 
                                    'DocenteId' => $nDocenteId, 'CursoId' => $curso['Curso']['id'])),
								array('class'=>'btn bg-olive btn-xs','title'=>'Acta de Notas','escape'=>false)); 
							?>&nbsp;
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
			<tfoot class="no-padding">
				<?php if( count($aCursos) > 0 ) : ?>
					<tr>
						<td colspan="11" class="text-center">
							<?php echo $this->Paginator->counter(array('format' => 'Página {:page} de {:pages}, Mostrando {:current} Registros de {:count} en total, Desde el registro {:start}, Hasta el {:end}'));?>
						</td>
					</tr>
					<tr>
						<td colspan="11" class="text-center"><?php echo $this->Paginator->pagination(array('ul' => 'pagination pagination-sm'));?></td>
					</tr>
				<?php endif; ?>				
			</tfoot>
		</table>
    </div>
    <div class="box-footer"></div>
</div>