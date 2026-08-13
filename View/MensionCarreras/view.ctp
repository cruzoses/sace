
<div class="row">

    <div class="col-xs-12">
		
		<div class="box box-info box-solid">

			<div class="box-header">

				<h3 class="box-title">
					Mension Carreras				</h3>

				<div class="box-tools pull-right">

					<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
						<i class="fa fa-minus fa-lg"></i>
            		</button>

					<?php echo $this->Html->link(__('<i class="fa fa-close fa-lg"></i>'),
							array('action' => 'index'),
							array('class' => 'btn btn-box-tool', 'title'=>'Cerrar', 'escape' => false)); ?>
	            </div>
				
			</div>
			
			<div class="box-body table-responsive">
                <table id="MensionCarreras" class="table table-bordered table-striped">
					<tbody>
						<tr>		<td><strong><?php echo __('Id'); ?></strong></td>
		<td>
			<?php echo h($mensionCarrera['MensionCarrera']['id']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Nombre'); ?></strong></td>
		<td>
			<?php echo h($mensionCarrera['MensionCarrera']['nombre']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Created'); ?></strong></td>
		<td>
			<?php echo h($mensionCarrera['MensionCarrera']['created']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Modified'); ?></strong></td>
		<td>
			<?php echo h($mensionCarrera['MensionCarrera']['modified']); ?>
			&nbsp;
		</td>
</tr>					</tbody>
				</table>
			</div>
			
		</div>

					
			<div class="box box-primary">
				<div class="box-header">
					<h3 class="box-title"><?php echo __('Related Carreras'); ?></h3>
					<div class="box-tools pull-right">
						<?php echo $this->Html->link('<i class="fa fa-plus"></i> '.__('New Carrera'), array('controller' => 'carreras', 'action' => 'add'), array('class' => 'btn btn-primary', 'escape' => false)); ?>					</div>
				</div>
				<?php if (!empty($mensionCarrera['Carrera'])): ?>
					
					<div class="box-body table-responsive">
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
									<?php
										$i = 0;
										foreach ($mensionCarrera['Carrera'] as $carrera): ?>
		<tr>
			<td class="text-center"><?php echo $carrera['id']; ?></td>
			<td class="text-center"><?php echo $carrera['codigo']; ?></td>
			<td class="text-center"><?php echo $carrera['nombre']; ?></td>
			<td class="text-center"><?php echo $carrera['mension_carrera_id']; ?></td>
			<td class="text-center"><?php echo $carrera['programa_id']; ?></td>
			<td class="text-center"><?php echo $carrera['titulo']; ?></td>
			<td class="text-center"><?php echo $carrera['activa']; ?></td>
			<td class="text-center"><?php echo $carrera['created']; ?></td>
			<td class="text-center"><?php echo $carrera['modified']; ?></td>
			<td class="text-center">
				<?php echo $this->Html->link(__('<i class="fa fa-eye"></i>'), array('controller' => 'carreras', 'action' => 'view', $carrera['id']), array('class' => 'btn btn-primary btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'view')); ?>
				<?php echo $this->Html->link(__('<i class="fa fa-pencil"></i>'), array('controller' => 'carreras', 'action' => 'edit', $carrera['id']), array('class' => 'btn btn-warning btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'edit')); ?>
				<?php echo $this->Form->postLink(__('<i class="fa fa-trash"></i>'), array('controller' => 'carreras', 'action' => 'delete', $carrera['id']), array('class' => 'btn btn-danger btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'delete'), __('Are you sure you want to delete # %s?', $carrera['id'])); ?>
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
	$('#modulo').text('Mension Carreras');
</script>