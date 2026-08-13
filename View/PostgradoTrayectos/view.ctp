		
<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title">Postgrado Trayectos</h3>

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

		<table id="PostgradoTrayectos" class="table table-bordered table-striped">

			<tbody>

				<tr>		<td><strong><?php echo __('Id'); ?></strong></td>
		<td>
			<?php echo h($postgradoTrayecto['PostgradoTrayecto']['id']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Codigo'); ?></strong></td>
		<td>
			<?php echo h($postgradoTrayecto['PostgradoTrayecto']['codigo']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Nombre'); ?></strong></td>
		<td>
			<?php echo h($postgradoTrayecto['PostgradoTrayecto']['nombre']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Created'); ?></strong></td>
		<td>
			<?php echo h($postgradoTrayecto['PostgradoTrayecto']['created']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Modified'); ?></strong></td>
		<td>
			<?php echo h($postgradoTrayecto['PostgradoTrayecto']['modified']); ?>
			&nbsp;
		</td>
</tr>
			</tbody>

		</table>

	</div>
			
</div>

				
			<div class="box box-primary">
				<div class="box-header">
					<h3 class="box-title"><?php echo __('Relación Postgrado Asignaturas'); ?></h3>
					<div class="box-tools pull-right">
						<?php echo $this->Html->link('<i class="fa fa-plus"></i> '.__('Registrar Postgrado Asignatura'), array('controller' => 'postgrado_asignaturas', 'action' => 'add'), array('class' => 'btn btn-primary', 'escape' => false)); ?>					</div>
				</div>
				<?php if (!empty($postgradoTrayecto['PostgradoAsignatura'])): ?>
					
					<div class="box-body table-responsive">
						<table class="table table-bordered table-striped">
							<thead>
								<tr>
											<th class="text-center"><?php echo __('Id'); ?></th>
		<th class="text-center"><?php echo __('Postgrado Id'); ?></th>
		<th class="text-center"><?php echo __('Postgrado Trayecto Id'); ?></th>
		<th class="text-center"><?php echo __('Codigo'); ?></th>
		<th class="text-center"><?php echo __('Nombre'); ?></th>
		<th class="text-center"><?php echo __('Creaditos'); ?></th>
		<th class="text-center"><?php echo __('Requerida'); ?></th>
		<th class="text-center"><?php echo __('Activo'); ?></th>
		<th class="text-center"><?php echo __('Created'); ?></th>
		<th class="text-center"><?php echo __('Modified'); ?></th>
									<th class="text-center"><?php echo __('Opciones'); ?></th>
								</tr>
							</thead>
							<tbody>
									<?php
										$i = 0;
										foreach ($postgradoTrayecto['PostgradoAsignatura'] as $postgradoAsignatura): ?>
		<tr>
			<td class="text-center"><?php echo $postgradoAsignatura['id']; ?></td>
			<td class="text-center"><?php echo $postgradoAsignatura['postgrado_id']; ?></td>
			<td class="text-center"><?php echo $postgradoAsignatura['postgrado_trayecto_id']; ?></td>
			<td class="text-center"><?php echo $postgradoAsignatura['codigo']; ?></td>
			<td class="text-center"><?php echo $postgradoAsignatura['nombre']; ?></td>
			<td class="text-center"><?php echo $postgradoAsignatura['creaditos']; ?></td>
			<td class="text-center"><?php echo $postgradoAsignatura['requerida']; ?></td>
			<td class="text-center"><?php echo $postgradoAsignatura['activo']; ?></td>
			<td class="text-center"><?php echo $postgradoAsignatura['created']; ?></td>
			<td class="text-center"><?php echo $postgradoAsignatura['modified']; ?></td>
			<td class="text-center">
				<?php echo $this->Html->link(__('<i class="fa fa-eye"></i>'), array('controller' => 'postgrado_asignaturas', 'action' => 'view', $postgradoAsignatura['id']), array('class' => 'btn btn-primary btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'view')); ?>
				<?php echo $this->Html->link(__('<i class="fa fa-pencil"></i>'), array('controller' => 'postgrado_asignaturas', 'action' => 'edit', $postgradoAsignatura['id']), array('class' => 'btn btn-warning btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'edit')); ?>
				<?php echo $this->Form->postLink(__('<i class="fa fa-trash"></i>'), array('controller' => 'postgrado_asignaturas', 'action' => 'delete', $postgradoAsignatura['id']), array('class' => 'btn btn-danger btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'delete'), __('Are you sure you want to delete # %s?', $postgradoAsignatura['id'])); ?>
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
	$('#modulo').text('Postgrado Trayectos');
</script>