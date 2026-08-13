<div class="box box-default box-solid">

	<div class="box-header">

		<h3 class="box-title"><i class="fa fa-cog"></i>&nbsp;Consulta Sub-Sistema</h3>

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
        <table id="Subsistemas" class="table table-bordered table-striped">
			<tbody>
				<tr>		
					<td><strong><?php echo __('Id'); ?></strong></td>
					<td><?php echo h($subsistema['Subsistema']['id']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Codigo'); ?></strong></td>
					<td><?php echo h($subsistema['Subsistema']['codigo']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Nombre'); ?></strong></td>
					<td><?php echo h($subsistema['Subsistema']['nombre']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Registrado'); ?></strong></td>
					<td><?php echo h($subsistema['Subsistema']['created']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Actualizado'); ?></strong></td>
					<td><?php echo h($subsistema['Subsistema']['modified']); ?>&nbsp;</td>
				</tr>					
			</tbody>
		</table>
	</div>			
</div>

<!--
<div class="box box-primary">

	<div class="box-header">
		<h3 class="box-title"><?php echo __('Related Programas'); ?></h3>
		<div class="box-tools pull-right">
			<?php echo $this->Html->link('<i class="fa fa-plus"></i> '.__('New Programa'), 
				array('controller' => 'programas', 'action' => 'add'), 
				array('class' => 'btn btn-primary', 'escape' => false)); 
			?>
		</div>
	</div>

	<?php if (!empty($subsistema['Programa'])): ?>
					
		<div class="box-body table-responsive">
			<table class="table table-bordered table-striped">
				<thead>
					<tr>
						<th class="text-center"><?php echo __('Id'); ?></th>
						<th class="text-center"><?php echo __('Codigo'); ?></th>
						<th class="text-center"><?php echo __('Nombre'); ?></th>
						<th class="text-center"><?php echo __('Carrera Id'); ?></th>
						<th class="text-center"><?php echo __('Subsistema Id'); ?></th>
						<th class="text-center"><?php echo __('Creditos'); ?></th>
						<th class="text-center"><?php echo __('Created'); ?></th>
						<th class="text-center"><?php echo __('Modified'); ?></th>
						<th class="text-center"><?php echo __('Actions'); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($subsistema['Programa'] as $programa): ?>
						<tr>
							<td class="text-center"><?php echo $programa['id']; ?></td>
							<td class="text-center"><?php echo $programa['codigo']; ?></td>
							<td class="text-center"><?php echo $programa['nombre']; ?></td>
							<td class="text-center"><?php echo $programa['carrera_id']; ?></td>
							<td class="text-center"><?php echo $programa['subsistema_id']; ?></td>
							<td class="text-center"><?php echo $programa['creditos']; ?></td>
							<td class="text-center"><?php echo $programa['created']; ?></td>
							<td class="text-center"><?php echo $programa['modified']; ?></td>
							<td class="text-center">
								<?php echo $this->Html->link(__('<i class="fa fa-eye"></i>'), array('controller' => 'programas', 'action' => 'view', $programa['id']), array('class' => 'btn btn-primary btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'view')); ?>
								<?php echo $this->Html->link(__('<i class="fa fa-pencil"></i>'), array('controller' => 'programas', 'action' => 'edit', $programa['id']), array('class' => 'btn btn-warning btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'edit')); ?>
								<?php echo $this->Form->postLink(__('<i class="fa fa-trash"></i>'), array('controller' => 'programas', 'action' => 'delete', $programa['id']), array('class' => 'btn btn-danger btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'delete'), __('Are you sure you want to delete # %s?', $programa['id'])); ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>

	<?php endif; ?>	

</div>
-->