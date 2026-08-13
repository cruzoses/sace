<?php 
	App::uses('Participante', 'Model');
	$oModel = new Participante();
?>
<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title"><i class="fa fa-cogs"></i>&nbsp;Postgrado</h3>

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

		<table id="Postgrados" class="table table-bordered table-striped table-condensed">

			<tbody>

				<tr>
					<td><strong><?php echo __('Id'); ?></strong></td>
					<td><?php echo h($postgrado['Postgrado']['id']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Codigo'); ?></strong></td>
					<td><?php echo h($postgrado['Postgrado']['codigo']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Nombre'); ?></strong></td>
					<td><?php echo h($postgrado['Postgrado']['nombre']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Lapso'); ?></strong></td>
					<td><?php echo h($postgrado['Postgrado']['lapso']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Nota Minima'); ?></strong></td>
					<td><?php echo h($postgrado['Postgrado']['nota_minima']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Activo'); ?></strong></td>
					<td><?php echo h($postgrado['Postgrado']['activo']) ? 'SI' : 'NO'; ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Registrado'); ?></strong></td>
					<td><?php echo $this->Time->format('d-m-Y H:m a',h($postgrado['Postgrado']['created']));?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Actualizado'); ?></strong></td>
					<td><?php echo $this->Time->format('d-m-Y H:m a',h($postgrado['Postgrado']['modified']));?></td>
				</tr>
			</tbody>

		</table>

	</div>
			
</div>

<!-- Asignaturas -->
<div class="box box-info">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-book"></i>&nbsp;Asignaturas</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
				<i class="fa fa-minus"></i>
            </button>
		</div>
	</div>
	<?php if (!empty($postgrado['PostgradoAsignatura'])): ?>
		<div class="box-body table-responsive">
			<table class="table table-bordered table-striped table-condensed">
				<thead>
					<tr>
						<!--
						<th><?php echo __('Id'); ?></th>
						<th><?php echo __('Postgrado'); ?></th>
						-->
						<th><?php echo __('Trayecto'); ?></th>
						<th><?php echo __('Código'); ?></th>
						<th><?php echo __('Nombre'); ?></th>
						<th><?php echo __('Creditos'); ?></th>
						<th><?php echo __('Requerida'); ?></th>
						<th><?php echo __('Activa'); ?></th>
						<!--
						<th><?php echo __('Created'); ?></th>
						<th><?php echo __('Modified'); ?></th>
						-->
						<th class="text-center">Opciones</th>
					</tr>
				</thead>
				<tbody>
					<?php $i = 0; ?>
					<?php foreach ($postgrado['PostgradoAsignatura'] as $postgradoAsignatura): ?>
						<tr>
							<!--
							<td><?php echo $postgradoAsignatura['id']; ?></td>
							<td><?php echo $postgradoAsignatura['postgrado_id']; ?></td>
							-->
							<td><?php echo $postgradoAsignatura['postgrado_trayecto_id']; ?></td>
							<td><?php echo $postgradoAsignatura['codigo']; ?></td>
							<td><?php echo $postgradoAsignatura['nombre']; ?></td>
							<td><?php echo $postgradoAsignatura['creditos']; ?></td>
							<td><?php echo $postgradoAsignatura['requerida'] ? 'SI' : 'NO'; ?></td>
							<td><?php echo $postgradoAsignatura['activa'] ? 'SI' : 'NO'; ?></td>
							<!--
							<td><?php echo $postgradoAsignatura['created']; ?></td>
							<td><?php echo $postgradoAsignatura['modified']; ?></td>
							-->
							<td class="text-center">
								<?php echo $this->Html->link(__('<i class="fa fa-eye"></i>'), 
									array('controller' => 'postgrado_asignaturas', 'action' => 'view', $postgradoAsignatura['id']), 
									array('class' => 'btn btn-primary btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'view')); 
								?>&nbsp;
								<?php echo $this->Html->link(__('<i class="fa fa-pencil"></i>'),
									array('controller' => 'postgrado_asignaturas', 'action' => 'editar', $postgradoAsignatura['id']),
									array('class' => 'btn btn-warning btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'edit')); 
								?>&nbsp;
								<?php echo $this->Form->postLink(__('<i class="fa fa-trash"></i>'), 
									array('controller' => 'postgrado_asignaturas', 'action' => 'delete', $postgradoAsignatura['id']), 
									array('class' => 'btn btn-danger btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'delete'), __('Are you sure you want to delete # %s?', $postgradoAsignatura['id'])); 
								?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>					
	<?php endif; ?>
	<div class="box-footer"></div>						
</div>

<!-- Ofertas -->
<div class="box box-info">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-cart-plus"></i>&nbsp;Ofertas</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
				<i class="fa fa-minus"></i>
            </button>
		</div>
	</div>
	<?php if (!empty($postgrado['PostgradoOferta'])): ?>
		<div class="box-body table-responsive">
			<table class="table table-bordered table-striped table-condensed">
				<thead>
					<tr>
						<th><?php echo __('Id'); ?></th>
						<th><?php echo __('Postgrado'); ?></th>
						<th><?php echo __('Detalle'); ?></th>
						<th><?php echo __('Cupos'); ?></th>
						<th><?php echo __('Fecha Inicio'); ?></th>
						<th><?php echo __('Fecha Cierre'); ?></th>
						<th><?php echo __('Activo'); ?></th>
						<th><?php echo __('Created'); ?></th>
						<th><?php echo __('Modified'); ?></th>
						<th class="text-center">Opciones</th>
					</tr>
				</thead>
				<tbody>
					<?php $i = 0;?>
					<?php foreach ($postgrado['PostgradoOferta'] as $postgradoOferta): ?>
						<tr>
							<td><?php echo $postgradoOferta['id']; ?></td>
							<td><?php echo h($postgrado['Postgrado']['codigo']); ?></td>
							<td><?php echo $postgradoOferta['detalle']; ?></td>
							<td><?php echo $postgradoOferta['cupos']; ?></td>
							<td><?php echo $postgradoOferta['fecha_inicio']; ?></td>
							<td><?php echo $postgradoOferta['fecha_cierre']; ?></td>
							<td><?php echo $postgradoOferta['activo'] ? 'SI' : 'NO';?></td>
							<td><?php echo $postgradoOferta['created']; ?></td>
							<td><?php echo $postgradoOferta['modified']; ?></td>
							<td class="text-center">
								<?php echo $this->Html->link(__('<i class="fa fa-eye"></i>'),
									array('controller' => 'postgrado_ofertas', 'action' => 'view', $postgradoOferta['id']),
									array('class' => 'btn btn-primary btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'view')); 
								?>&nbsp;
								<?php echo $this->Html->link(__('<i class="fa fa-pencil"></i>'),
									array('controller' => 'postgrado_ofertas', 'action' => 'edit', $postgradoOferta['id']), 
									array('class' => 'btn btn-warning btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'edit'));
								?>&nbsp;
								<?php echo $this->Form->postLink(__('<i class="fa fa-trash"></i>'), 
									array('controller' => 'postgrado_ofertas', 'action' => 'delete', $postgradoOferta['id']),
									array('class' => 'btn btn-danger btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'delete'), __('Are you sure you want to delete # %s?', $postgradoOferta['id'])); 
								?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>			
	<?php endif; ?>
	<div class="box-footer"></div>
</div>

<!-- Participantes -->
<div class="box box-info">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-child"></i>&nbsp;Participantes</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
				<i class="fa fa-minus"></i>
            </button>
		</div>
	</div>
	<?php if (!empty($postgrado['PostgradoParticipante'])): ?>					
		<div class="box-body table-responsive">
			<table class="table table-bordered table-striped table-condensed">
				<thead>
					<tr>
						<th><?php echo __('Id'); ?></th>
						<th><?php echo __('Cédula'); ?></th>
						<th><?php echo __('Nombres Y Apellidos'); ?></th>
						<th><?php echo __('Registrado'); ?></th>
						<th><?php echo __('Actualizado'); ?></th>
						<th class="text-center"><?php echo __('Opciones'); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($postgrado['PostgradoParticipante'] as $postgradoParticipante): ?>
						<?php 
							$nId = $postgradoParticipante['participante_id'];							
							$aResult = $oModel->getDatos($nId,-1);
						?>
					<tr>
						<td><?php echo $postgradoParticipante['id']; ?></td>
						<td><?php echo $aResult['Participante']['cedula']; ?></td>
						<td><?php echo $aResult['Participante']['full']; ?></td>
						<td><?php echo $postgradoParticipante['created']; ?></td>
						<td><?php echo $postgradoParticipante['modified']; ?></td>
						<td class="text-center">
							<!--
							<?php echo $this->Html->link(__('<i class="fa fa-eye"></i>'), 
								array('controller' => 'postgrado_participantes', 'action' => 'view', $postgradoParticipante['id']), 
								array('class' => 'btn btn-primary btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'view')); 
							?>&nbsp;
							<?php echo $this->Html->link(__('<i class="fa fa-pencil"></i>'), 
								array('controller' => 'postgrado_participantes', 'action' => 'edit', $postgradoParticipante['id']), 
								array('class' => 'btn btn-warning btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'edit')); 
							?>&nbsp;
							-->
							<?php echo $this->Form->postLink(__('<i class="fa fa-trash"></i>'), 
								array('controller' => 'postgrado_participantes', 'action' => 'delete', $postgradoParticipante['id']), 
								array('class' => 'btn btn-danger btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'delete'), __('Are you sure you want to delete # %s?', $postgradoParticipante['id'])); 
							?>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>					
	<?php endif; ?>
	<div class="box-footer"></div>								
</div>

<script type="text/javascript">
	$('#modulo').text('Postgrados');
</script>