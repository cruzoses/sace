		
<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title"><i class="fa fa-child"></i>&nbsp;Participantes</h3>

		<div class="box-tools pull-right">

			<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
				<i class="fa fa-minus"></i>
            </button>

			<?php echo $this->Html->link(__('<i class="fa fa-close"></i>'),
				array('action' => 'index'),
				array('class' => 'btn btn-box-tool', 'title'=>'Cerrar', 'escape' => false)); 
			?>

		</div>
				
	</div>
			
	<div class="box-body table-responsive">

		<table id="Participantes" class="table table-bordered table-striped table-condensed">

			<tbody>

				<tr>
					<td><strong><?php echo __('Id'); ?></strong></td>
					<td><?php echo h($participante['Participante']['id']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Nacionalidad'); ?></strong></td>
					<td><?php echo h($participante['Participante']['nacionalidad']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Cedula'); ?></strong></td>
					<td>
						<?php echo $this->Html->link( $this->Decorate->FNC(h($participante['Participante']['cedula'])),
							array('action' => 'datos',$participante['Participante']['id']));
						?>
					</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Nombres'); ?></strong></td>
					<td><?php echo h($participante['Participante']['nombres']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Apellidos'); ?></strong></td>
					<td><?php echo h($participante['Participante']['apellidos']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Fecha Nacimiento'); ?></strong></td>
					<td><?php echo h($participante['Participante']['fecha_nacimiento']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Sexo'); ?></strong></td>
					<td><?php echo h($participante['Participante']['sexo']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Email'); ?></strong></td>
					<td><?php echo h($participante['Participante']['email']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Telefonos'); ?></strong></td>
					<td><?php echo h($participante['Participante']['telefonos']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Expediente'); ?></strong></td>
					<td><?php echo $this->Decorate->FNE(h($participante['Participante']['expediente'])); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Token'); ?></strong></td>
					<td><?php echo h($participante['Participante']['token']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Usuario'); ?></strong></td>
					<td><?php h($participante['Usuario']['username']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Activo'); ?></strong></td>
					<td><?php echo h($participante['Participante']['activo']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Created'); ?></strong></td>
					<td><?php echo $this->Time->format('d-m-Y H:m a',h($participante['Participante']['created']));?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Modified'); ?></strong></td>
					<td><?php echo $this->Time->format('d-m-Y H:m a',h($participante['Participante']['modified']));?></td>
				</tr>
			</tbody>

		</table>

	</div>
			
</div>

<div class="box box-primary">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-cogs"></i>&nbsp;Cursos Registrados</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
				<i class="fa fa-minus"></i>
            </button>			
		</div>
	</div>
	<?php if (!empty($participante['PostgradoCursoParticipante'])): ?>					
		<div class="box-body table-responsive">
			<table class="table table-bordered table-striped">
				<thead>
					<tr>
						<th><?php echo __('Id'); ?></th>
						<th><?php echo __('Participante Id'); ?></th>
						<th><?php echo __('Postgrado Curso Id'); ?></th>
						<th><?php echo __('Calificacion'); ?></th>
						<th><?php echo __('Created'); ?></th>
						<th><?php echo __('Modified'); ?></th>
						<th class="text-center"><?php echo __('Opciones'); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($participante['PostgradoCursoParticipante'] as $postgradoCursoParticipante): ?>
						<tr>
							<td><?php echo $postgradoCursoParticipante['id']; ?></td>
							<td><?php echo $postgradoCursoParticipante['participante_id']; ?></td>
							<td><?php echo $postgradoCursoParticipante['postgrado_curso_id']; ?></td>
							<td><?php echo $postgradoCursoParticipante['calificacion']; ?></td>
							<td><?php echo $postgradoCursoParticipante['created']; ?></td>
							<td><?php echo $postgradoCursoParticipante['modified']; ?></td>
							<td class="text-center">
								<?php echo $this->Html->link(__('<i class="fa fa-eye"></i>'), 
									array('controller' => 'postgrado_curso_participantes', 'action' => 'view', $postgradoCursoParticipante['id']), 
									array('class' => 'btn btn-primary btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'view')); 
								?>&nbsp;
								<?php echo $this->Html->link(__('<i class="fa fa-pencil"></i>'), 
									array('controller' => 'postgrado_curso_participantes', 'action' => 'edit', $postgradoCursoParticipante['id']), 
									array('class' => 'btn btn-warning btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'edit'));
								?>&nbsp;
								<?php echo $this->Form->postLink(__('<i class="fa fa-trash"></i>'), 
									array('controller' => 'postgrado_curso_participantes', 'action' => 'delete', $postgradoCursoParticipante['id']), 
									array('class' => 'btn btn-danger btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'delete'), __('Are you sure you want to delete # %s?', $postgradoCursoParticipante['id'])); 
								?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>					
	<?php endif; ?>
	<div class="box-footer">
		<?php echo $this->Html->link('<i class="fa fa-plus"></i>&nbsp;Registrar Inscripción en Curso',
			array('controller' => 'postgrado_curso_participantes', 'action' => 'add'), 
			array('class' => 'btn bg-olive', 'escape' => false)); 
		?>
	</div>
</div>

<script type="text/javascript">
	$('#modulo').text('Participantes');
</script>