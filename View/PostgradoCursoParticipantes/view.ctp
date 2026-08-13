		
<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title">Postgrado Curso Participantes</h3>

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

		<table id="PostgradoCursoParticipantes" class="table table-bordered table-striped">

			<tbody>

				<tr>		<td><strong><?php echo __('Id'); ?></strong></td>
		<td>
			<?php echo h($postgradoCursoParticipante['PostgradoCursoParticipante']['id']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Participante'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($postgradoCursoParticipante['Participante']['id'], array('controller' => 'participantes', 'action' => 'view', $postgradoCursoParticipante['Participante']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Postgrado Curso'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($postgradoCursoParticipante['PostgradoCurso']['id'], array('controller' => 'postgrado_cursos', 'action' => 'view', $postgradoCursoParticipante['PostgradoCurso']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Calificacion'); ?></strong></td>
		<td>
			<?php echo h($postgradoCursoParticipante['PostgradoCursoParticipante']['calificacion']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Created'); ?></strong></td>
		<td>
			<?php echo h($postgradoCursoParticipante['PostgradoCursoParticipante']['created']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Modified'); ?></strong></td>
		<td>
			<?php echo h($postgradoCursoParticipante['PostgradoCursoParticipante']['modified']); ?>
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
	$('#modulo').text('Postgrado Curso Participantes');
</script>