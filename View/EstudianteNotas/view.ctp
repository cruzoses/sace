		
<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title">Estudiante Notas</h3>

		<div class="box-tools pull-right">

			<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
				<i class="fa fa-minus"></i>
            </button>

			<?php echo $this->Html->link(__('<i class="fa fa-close"></i>'),
					array('action' => 'index'),
					array('class' => 'btn btn-box-tool', 'title'=>'Cerrar', 'escape' => false)); ?>

		</div>
				
	</div>
			
	<div class="box-body table-responsive">

		<table id="EstudianteNotas" class="table table-bordered table-striped">

			<tbody>

				<tr>		<td><strong><?php echo __('Id'); ?></strong></td>
		<td>
			<?php echo h($estudianteNota['EstudianteNota']['id']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Contenido Curso'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($estudianteNota['ContenidoCurso']['id'], array('controller' => 'contenido_cursos', 'action' => 'view', $estudianteNota['ContenidoCurso']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Estudiante'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($estudianteNota['Estudiante']['cedula'], array('controller' => 'estudiantes', 'action' => 'view', $estudianteNota['Estudiante']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Calificacion'); ?></strong></td>
		<td>
			<?php echo h($estudianteNota['EstudianteNota']['calificacion']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Responsable'); ?></strong></td>
		<td>
			<?php echo h($estudianteNota['EstudianteNota']['responsable']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Procesada'); ?></strong></td>
		<td>
			<?php echo h($estudianteNota['EstudianteNota']['procesada']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Created'); ?></strong></td>
		<td>
			<?php echo h($estudianteNota['EstudianteNota']['created']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Modified'); ?></strong></td>
		<td>
			<?php echo h($estudianteNota['EstudianteNota']['modified']); ?>
			&nbsp;
		</td>
</tr>
			</tbody>

		</table>

	</div>
			
</div>

		
	</div>

</div>

<script type="text/javascript">
	$('#modulo').text('Estudiante Notas');
</script>