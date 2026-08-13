<div class="box box-default box-solid">
	<div class="box-header">
		<h3 class="box-title"><i class="fa fa-cogs"></i>&nbsp;Consulta Programa</h3>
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
		<table id="Programas" class="table table-bordered table-striped">
			<tbody>
				<tr>
					<td><strong><?php echo __('Id'); ?></strong></td>
					<td><?php echo h($programa['Programa']['id']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Código'); ?></strong></td>
					<td><?php echo h($programa['Programa']['codigo']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Nombre'); ?></strong></td>
					<td><?php echo h($programa['Programa']['nombre']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Carrera'); ?></strong></td>
					<td><?php echo h($programa['Carrera']['nombre']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Sub-Sistema'); ?></strong></td>
					<td><?php echo h($programa['Subsistema']['nombre']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Creditos'); ?></strong></td>
					<td><?php echo h($programa['Programa']['creditos']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Nota Mínima'); ?></strong></td>
					<td><?php echo h($programa['Programa']['nota_minima']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Título que Otorga'); ?></strong></td>
					<td><?php echo h($programa['Programa']['credencial']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Requiere Paractica Profesional'); ?></strong></td>
					<td><?php echo h($programa['Programa']['pasantia']) ? 'SI' : 'NO' ; ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Carga Nota'); ?></strong></td>
					<td><?php echo h($programa['Programa']['califica']) ? 'SI' : 'NO'; ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Registrado'); ?></strong></td>
					<td><?php echo $this->Time->format('d-m-Y H:m a',h($programa['Programa']['created'])); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Actualizado'); ?></strong></td>
					<td><?php echo $this->Time->format('d-m-Y H:m a',h($programa['Programa']['modified'])); ?>&nbsp;</td>
				</tr>
			</tbody>
		</table>
	</div>
</div>

<!--
				
<div class="box box-primary">

	<div class="box-header with-border">

		<h3 class="box-title"><?php echo __('Related Carreras'); ?></h3>

		<div class="box-tools pull-right">
			<?php echo $this->Html->link('<i class="fa fa-plus"></i> '.__('New Carrera'), 
				array('controller' => 'carreras', 'action' => 'add'), 
				array('class' => 'btn btn-primary', 'escape' => false)); 
			?>
		</div>

	</div>

	<?php if (!empty($programa['Carrera'])): ?>

		<div class="box-body table-responsive no-padding">

			<table class="table table-bordered table-striped">

				<thead>
					<tr>
						<th class="text-center"><?php echo __('Id'); ?></th>
						<th class="text-center"><?php echo __('Codigo'); ?></th>
						<th class="text-center"><?php echo __('Nombre'); ?></th>
						<th class="text-center"><?php echo __('Mension Carrera Id'); ?></th>
						<th class="text-center"><?php echo __('Programa Id'); ?></th>
						<th class="text-center"><?php echo __('Titulo'); ?></th>
						<th class="text-center"><?php echo __('Activa'); ?></th>
						<th class="text-center"><?php echo __('Created'); ?></th>
						<th class="text-center"><?php echo __('Modified'); ?></th>
						<th class="text-center"><?php echo __('Actions'); ?></th>
					</tr>
				</thead>

				<tbody>

					<?php foreach ( $programa['Carrera'] as $carrera ): ?>

						<tr>
							<td><?php echo $carrera['id']; ?></td>
							<td><?php echo $carrera['codigo']; ?></td>
							<td><?php echo $carrera['nombre']; ?></td>
							<td><?php echo $carrera['mension_carrera_id']; ?></td>
							<td><?php echo $carrera['programa_id']; ?></td>
							<td><?php echo $carrera['titulo']; ?></td>
							<td><?php echo $carrera['activa']; ?></td>
							<td><?php echo $carrera['created']; ?></td>
							<td><?php echo $carrera['modified']; ?></td>
							<td class="actions">
								<?php echo $this->Html->link(__('View'), array('controller' => 'carreras', 'action' => 'view', $carrera['id'])); ?>
								<?php echo $this->Html->link(__('Edit'), array('controller' => 'carreras', 'action' => 'edit', $carrera['id'])); ?>
								<?php echo $this->Form->postLink(__('Delete'), array('controller' => 'carreras', 'action' => 'delete', $carrera['id']), array('confirm' => __('Are you sure you want to delete # %s?', $carrera['id']))); ?>
							</td>
						</tr>

					<?php endforeach; ?>
					
				</tbody>

			</table>

		</div>
					
	<?php endif; ?>
								
</div>

-->