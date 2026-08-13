		
<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title">Municipios</h3>

		<div class="box-tools pull-right">

			<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
				<i class="fa fa-minus"></i>
            </button>

			<?php echo $this->Html->link(__('<i class="fa fa-close fa-lg"></i>'),
					array('action' => 'index'),
					array('class' => 'btn btn-box-tool', 'title'=>'Cerrar', 'escape' => false)); ?>

		</div>
				
	</div>
			
	<div class="box-body table-responsive">

		<table id="Municipios" class="table table-bordered table-striped">

			<tbody>

				<tr>		<td><strong><?php echo __('Id'); ?></strong></td>
		<td>
			<?php echo h($municipio['Municipio']['id']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Nombre'); ?></strong></td>
		<td>
			<?php echo h($municipio['Municipio']['nombre']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Estado'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($municipio['Estado']['id'], array('controller' => 'estados', 'action' => 'view', $municipio['Estado']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Created'); ?></strong></td>
		<td>
			<?php echo h($municipio['Municipio']['created']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Modified'); ?></strong></td>
		<td>
			<?php echo h($municipio['Municipio']['modified']); ?>
			&nbsp;
		</td>
</tr>
			</tbody>

		</table>

	</div>
			
</div>

				
			<div class="box box-primary">
				<div class="box-header">
					<h3 class="box-title"><?php echo __('Related Parroquias'); ?></h3>
					<div class="box-tools pull-right">
						<?php echo $this->Html->link('<i class="fa fa-plus"></i> '.__('New Parroquia'), array('controller' => 'parroquias', 'action' => 'add'), array('class' => 'btn btn-primary', 'escape' => false)); ?>					</div>
				</div>
				<?php if (!empty($municipio['Parroquia'])): ?>
					
					<div class="box-body table-responsive">
						<table class="table table-bordered table-striped">
							<thead>
								<tr>
											<th class="text-center"><?php echo __('Id'); ?></th>
		<th class="text-center"><?php echo __('Nombre'); ?></th>
		<th class="text-center"><?php echo __('Municipio Id'); ?></th>
		<th class="text-center"><?php echo __('Created'); ?></th>
		<th class="text-center"><?php echo __('Modified'); ?></th>
									<th class="text-center"><?php echo __('Actions'); ?></th>
								</tr>
							</thead>
							<tbody>
									<?php
										$i = 0;
										foreach ($municipio['Parroquia'] as $parroquia): ?>
		<tr>
			<td class="text-center"><?php echo $parroquia['id']; ?></td>
			<td class="text-center"><?php echo $parroquia['nombre']; ?></td>
			<td class="text-center"><?php echo $parroquia['municipio_id']; ?></td>
			<td class="text-center"><?php echo $parroquia['created']; ?></td>
			<td class="text-center"><?php echo $parroquia['modified']; ?></td>
			<td class="text-center">
				<?php echo $this->Html->link(__('<i class="fa fa-eye"></i>'), array('controller' => 'parroquias', 'action' => 'view', $parroquia['id']), array('class' => 'btn btn-primary btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'view')); ?>
				<?php echo $this->Html->link(__('<i class="fa fa-pencil"></i>'), array('controller' => 'parroquias', 'action' => 'edit', $parroquia['id']), array('class' => 'btn btn-warning btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'edit')); ?>
				<?php echo $this->Form->postLink(__('<i class="fa fa-trash"></i>'), array('controller' => 'parroquias', 'action' => 'delete', $parroquia['id']), array('class' => 'btn btn-danger btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'delete'), __('Are you sure you want to delete # %s?', $parroquia['id'])); ?>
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
	$('#modulo').text('Municipios');
</script>