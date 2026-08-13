		
<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title">Trayectos</h3>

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

		<table id="Trayectos" class="table table-bordered table-striped">

			<tbody>

				<tr>		<td><strong><?php echo __('Id'); ?></strong></td>
		<td>
			<?php echo h($trayecto['Trayecto']['id']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Codigo'); ?></strong></td>
		<td>
			<?php echo h($trayecto['Trayecto']['codigo']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Nombre'); ?></strong></td>
		<td>
			<?php echo h($trayecto['Trayecto']['nombre']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Activo'); ?></strong></td>
		<td>
			<?php echo h($trayecto['Trayecto']['activo']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Created'); ?></strong></td>
		<td>
			<?php echo h($trayecto['Trayecto']['created']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Modified'); ?></strong></td>
		<td>
			<?php echo h($trayecto['Trayecto']['modified']); ?>
			&nbsp;
		</td>
</tr>
			</tbody>

		</table>

	</div>
			
</div>

				
			<div class="box box-primary">
				<div class="box-header">
					<h3 class="box-title"><?php echo __('Relación Asignatura Programas'); ?></h3>
					<div class="box-tools pull-right">
						<?php echo $this->Html->link('<i class="fa fa-plus"></i> '.__('Registrar Asignatura Programa'), array('controller' => 'asignatura_programas', 'action' => 'add'), array('class' => 'btn btn-primary', 'escape' => false)); ?>					</div>
				</div>
				<?php if (!empty($trayecto['AsignaturaPrograma'])): ?>
					
					<div class="box-body table-responsive">
						<table class="table table-bordered table-striped">
							<thead>
								<tr>
											<th class="text-center"><?php echo __('Id'); ?></th>
		<th class="text-center"><?php echo __('Programa Id'); ?></th>
		<th class="text-center"><?php echo __('Trayecto Id'); ?></th>
		<th class="text-center"><?php echo __('Asignatura Id'); ?></th>
		<th class="text-center"><?php echo __('Grupo Asignatura Id'); ?></th>
		<th class="text-center"><?php echo __('Prelacion'); ?></th>
		<th class="text-center"><?php echo __('Convalidacion'); ?></th>
		<th class="text-center"><?php echo __('Nota Minima'); ?></th>
		<th class="text-center"><?php echo __('Created'); ?></th>
		<th class="text-center"><?php echo __('Modified'); ?></th>
									<th class="text-center"><?php echo __('Opciones'); ?></th>
								</tr>
							</thead>
							<tbody>
									<?php
										$i = 0;
										foreach ($trayecto['AsignaturaPrograma'] as $asignaturaPrograma): ?>
		<tr>
			<td class="text-center"><?php echo $asignaturaPrograma['id']; ?></td>
			<td class="text-center"><?php echo $asignaturaPrograma['programa_id']; ?></td>
			<td class="text-center"><?php echo $asignaturaPrograma['trayecto_id']; ?></td>
			<td class="text-center"><?php echo $asignaturaPrograma['asignatura_id']; ?></td>
			<td class="text-center"><?php echo $asignaturaPrograma['grupo_asignatura_id']; ?></td>
			<td class="text-center"><?php echo $asignaturaPrograma['prelacion']; ?></td>
			<td class="text-center"><?php echo $asignaturaPrograma['convalidacion']; ?></td>
			<td class="text-center"><?php echo $asignaturaPrograma['nota_minima']; ?></td>
			<td class="text-center"><?php echo $asignaturaPrograma['created']; ?></td>
			<td class="text-center"><?php echo $asignaturaPrograma['modified']; ?></td>
			<td class="text-center">
				<?php echo $this->Html->link(__('<i class="fa fa-eye"></i>'), array('controller' => 'asignatura_programas', 'action' => 'view', $asignaturaPrograma['id']), array('class' => 'btn btn-primary btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'view')); ?>
				<?php echo $this->Html->link(__('<i class="fa fa-pencil"></i>'), array('controller' => 'asignatura_programas', 'action' => 'edit', $asignaturaPrograma['id']), array('class' => 'btn btn-warning btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'edit')); ?>
				<?php echo $this->Form->postLink(__('<i class="fa fa-trash"></i>'), array('controller' => 'asignatura_programas', 'action' => 'delete', $asignaturaPrograma['id']), array('class' => 'btn btn-danger btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'delete'), __('Are you sure you want to delete # %s?', $asignaturaPrograma['id'])); ?>
			</td>
		</tr>
	<?php endforeach; ?>
							</tbody>
						</table>
					</div>
					
				<?php endif; ?>

								
			</div>

			
	</div>

</div>

<script type="text/javascript">
	$('#modulo').text('Trayectos');
</script>