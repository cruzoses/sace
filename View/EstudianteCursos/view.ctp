		
<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title">Estudiante Cursos</h3>

		<div class="box-tools pull-right">

			<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
				<i class="fa fa-minus"></i>
            </button>

			<?php echo $this->Html->link(__('<i class="fa fa-close"></i>'),
				array('action' => 'index',$estudianteCurso['EstudianteCurso']['estudiante_id']),
				array('class' => 'btn btn-box-tool', 'title'=>'Cerrar', 'escape' => false)); 
			?>

		</div>
				
	</div>
			
	<div class="box-body table-responsive">

		<table id="EstudianteCursos" class="table table-bordered table-striped">

			<tbody>

				<tr>
					<td><strong><?php echo __('Id'); ?></strong></td>
					<td><?php echo h($estudianteCurso['EstudianteCurso']['id']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Estudiante'); ?></strong></td>
					<td><?php echo h($estudianteCurso['Estudiante']['name']);?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Curso'); ?></strong></td>
					<td><?php echo h($estudianteCurso['Curso']['id']);?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Calificacion'); ?></strong></td>
					<td><?php echo h($estudianteCurso['EstudianteCurso']['calificacion']);?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Activo'); ?></strong></td>
					<td><?php echo h($estudianteCurso['EstudianteCurso']['activo']) ? 'SI' : 'NO'; ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Registrado'); ?></strong></td>
					<td><?php echo h($estudianteCurso['EstudianteCurso']['created']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Actualizado'); ?></strong></td>
					<td><?php echo h($estudianteCurso['EstudianteCurso']['modified']); ?></td>
				</tr>
			</tbody>

		</table>

	</div>
			
</div>

