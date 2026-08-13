<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title"><i class="fa fa-book"></i>&nbsp;Notas de Estudiante</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
			<button type="button" class="btn btn-box-tool" id="goBack" title="Cerrar"><i class="fa fa-sign-out"></i></button>
        </div>

	</div>

	<div class="box-body table-responsive no-padding">

		<div class="oculto" id="buscar">
			<?php echo $this->element('Estudiante Notas/buscador');?>
		</div>

		<table class="table table-bordered table-hover table-condensed">

			<thead>
				<tr>
					<th><?php echo $this->Paginator->sort('id'); ?></th>
					<th><?php echo $this->Paginator->sort('contenido_curso_id'); ?></th>
					<th><?php echo $this->Paginator->sort('estudiante_id'); ?></th>
					<th><?php echo $this->Paginator->sort('calificacion'); ?></th>
					<th><?php echo $this->Paginator->sort('responsable'); ?></th>
					<th><?php echo $this->Paginator->sort('procesada'); ?></th>
					<th><?php echo $this->Paginator->sort('created'); ?></th>
					<th><?php echo $this->Paginator->sort('modified'); ?></th>
					<th class="text-center text-primary">Opciones</th>
				</tr>
			</thead>

			<tbody>
				<?php foreach ($estudianteNotas as $estudianteNota): ?>
					<tr>
						<td><?php echo h($estudianteNota['EstudianteNota']['id']); ?>&nbsp;</td>
						<td>
			<?php echo $this->Html->link($estudianteNota['ContenidoCurso']['id'], array('controller' => 'contenido_cursos', 'action' => 'view', $estudianteNota['ContenidoCurso']['id'])); ?>
		</td>
						<td>
			<?php echo $this->Html->link($estudianteNota['Estudiante']['cedula'], array('controller' => 'estudiantes', 'action' => 'view', $estudianteNota['Estudiante']['id'])); ?>
		</td>
						<td><?php echo h($estudianteNota['EstudianteNota']['calificacion']); ?>&nbsp;</td>
						<td><?php echo h($estudianteNota['EstudianteNota']['responsable']); ?>&nbsp;</td>
						<td><?php echo h($estudianteNota['EstudianteNota']['procesada']); ?>&nbsp;</td>
						<td><?php echo h($estudianteNota['EstudianteNota']['created']); ?>&nbsp;</td>
						<td><?php echo h($estudianteNota['EstudianteNota']['modified']); ?>&nbsp;</td>
						<td class="actions text-center">
							<?php echo $this->Html->link('<i class="fa fa-pencil"></i>',
                                array('action' => 'editar', $estudianteNota['EstudianteNota']['id'],$nCursoId,$nDocenteId,$aEstudiante['Estudiante']['id']),
                                array('class'=>'btn btn-info btn-xs','title'=>'Modificar datos','escape'=>false)); 
                            ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>

			<tfoot class="no-padding">

				<?php if( count($estudianteNotas) > 0 ) : ?>					<tr>
						<td colspan=6 class="text-center">
							<?php echo $this->Paginator->counter(array('format' => 'Página {:page} de {:pages}, Mostrando {:current} Registros de {:count} en total, Desde el registro {:start}, Hasta el {:end}'));?>						</td>
					</tr>
					<tr>
						<td colspan=6 class="text-center">
							<?php echo $this->Paginator->pagination(array('ul' => 'pagination pagination-sm')); ?>						</td>
					</tr>
				<?php endif; ?>				
			</tfoot>

		</table>

	</div>

	<div class="box-footer">
		<?php echo $this->Html->link('<i class="fa fa-child"></i>&nbsp;Acta de Notas', 
			array('controller' => 'profesores','action' => 'resultados','?' => array(
                'CursoId' => $nCursoId, 'DocenteId' => $nDocenteId
            )),
			array('class' => 'btn bg-olive btn-flat pull-left', 'escape' => false)); 
        ?>
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Volver',
				Router::url('/'),
				array('type' => 'submit', 'class' => 'btn bg-maroon btn-flat pull-right', 'escape' => false)); ?>

	</div>

</div>

<script type="text/javascript">
	$('#modulo').text('Estudiante Notas');
</script>