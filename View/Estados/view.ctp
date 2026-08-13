		
<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title">Estados</h3>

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

		<table id="Estados" class="table table-bordered table-striped">

			<tbody>

				<tr>		<td><strong><?php echo __('Id'); ?></strong></td>
		<td>
			<?php echo h($estado['Estado']['id']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Nombre'); ?></strong></td>
		<td>
			<?php echo h($estado['Estado']['nombre']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Pais'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($estado['Pais']['id'], array('controller' => 'pais', 'action' => 'view', $estado['Pais']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Created'); ?></strong></td>
		<td>
			<?php echo h($estado['Estado']['created']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Modified'); ?></strong></td>
		<td>
			<?php echo h($estado['Estado']['modified']); ?>
			&nbsp;
		</td>
</tr>
			</tbody>

		</table>

	</div>
			
</div>

				
			<div class="box box-primary">
				<div class="box-header">
					<h3 class="box-title"><?php echo __('Related Municipios'); ?></h3>
					<div class="box-tools pull-right">
						<?php echo $this->Html->link('<i class="fa fa-plus"></i> '.__('New Municipio'), array('controller' => 'municipios', 'action' => 'add'), array('class' => 'btn btn-primary', 'escape' => false)); ?>					</div>
				</div>
				<?php if (!empty($estado['Municipio'])): ?>
					
					<div class="box-body table-responsive">
						<table class="table table-bordered table-striped">
							<thead>
								<tr>
											<th class="text-center"><?php echo __('Id'); ?></th>
		<th class="text-center"><?php echo __('Nombre'); ?></th>
		<th class="text-center"><?php echo __('Estado Id'); ?></th>
		<th class="text-center"><?php echo __('Created'); ?></th>
		<th class="text-center"><?php echo __('Modified'); ?></th>
									<th class="text-center"><?php echo __('Actions'); ?></th>
								</tr>
							</thead>
							<tbody>
									<?php
										$i = 0;
										foreach ($estado['Municipio'] as $municipio): ?>
		<tr>
			<td class="text-center"><?php echo $municipio['id']; ?></td>
			<td class="text-center"><?php echo $municipio['nombre']; ?></td>
			<td class="text-center"><?php echo $municipio['estado_id']; ?></td>
			<td class="text-center"><?php echo $municipio['created']; ?></td>
			<td class="text-center"><?php echo $municipio['modified']; ?></td>
			<td class="text-center">
				<?php echo $this->Html->link(__('<i class="fa fa-eye"></i>'), array('controller' => 'municipios', 'action' => 'view', $municipio['id']), array('class' => 'btn btn-primary btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'view')); ?>
				<?php echo $this->Html->link(__('<i class="fa fa-pencil"></i>'), array('controller' => 'municipios', 'action' => 'edit', $municipio['id']), array('class' => 'btn btn-warning btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'edit')); ?>
				<?php echo $this->Form->postLink(__('<i class="fa fa-trash"></i>'), array('controller' => 'municipios', 'action' => 'delete', $municipio['id']), array('class' => 'btn btn-danger btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'delete'), __('Are you sure you want to delete # %s?', $municipio['id'])); ?>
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
	$('#modulo').text('Estados');
</script>