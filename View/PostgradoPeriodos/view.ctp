		
<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title"><i class="fa fa-calendar"></i>&nbsp;Período de Postgrado </h3>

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

		<table id="PostgradoPeriodos" class="table table-bordered table-striped table-condensed">

			<tbody>

				<tr>
					<td><strong><?php echo __('Id'); ?></strong></td>
					<td><?php echo h($postgradoPeriodo['PostgradoPeriodo']['id']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Codigo'); ?></strong></td>
					<td><?php echo h($postgradoPeriodo['PostgradoPeriodo']['codigo']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Nombre'); ?></strong></td>
					<td><?php echo h($postgradoPeriodo['PostgradoPeriodo']['nombre']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Activo'); ?></strong></td>
					<td><?php echo h($postgradoPeriodo['PostgradoPeriodo']['activo']) ? 'SI' : 'NO';?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Registrado'); ?></strong></td>
					<td><?php echo $this->Time->format('d-m-Y h:m a',h($postgradoPeriodo['PostgradoPeriodo']['created'])); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Actualizado'); ?></strong></td>
					<td><?php echo $this->Time->format('d-m-Y h:m a',h($postgradoPeriodo['PostgradoPeriodo']['modified'])); ?></td>
				</tr>
			</tbody>

		</table>

	</div>
			
</div>

<div class="box box-info">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-cart-plus"></i>&nbsp;Ofertas Registradas</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
				<i class="fa fa-minus"></i>
            </button>			
		</div>
	</div>
	<?php if (!empty($postgradoPeriodo['PostgradoOferta'])): ?>					
		<div class="box-body table-responsive">
			<table class="table table-bordered table-striped">
				<thead>
					<tr>
						<th><?php echo __('Postgrado Id'); ?></th>
						<th><?php echo __('Postgrado Periodo Id'); ?></th>
						<th><?php echo __('Detalle'); ?></th>
						<th><?php echo __('Cupos'); ?></th>
						<th><?php echo __('Fecha Inicio'); ?></th>
						<th><?php echo __('Fecha Cierre'); ?></th>
						<th><?php echo __('Activo'); ?></th>
						<th><?php echo __('Created'); ?></th>
						<th><?php echo __('Modified'); ?></th>
						<th class="text-center"><?php echo __('Opciones'); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($postgradoPeriodo['PostgradoCurso'] as $postgradoCurso): ?>
						<tr>
							<td><?php echo $postgradoOferta['id']; ?></td>
							<td><?php echo $postgradoOferta['postgrado_id']; ?></td>
							<td><?php echo $postgradoOferta['postgrado_periodo_id']; ?></td>
							<td><?php echo $postgradoOferta['detalle']; ?></td>
							<td><?php echo $postgradoOferta['cupos']; ?></td>
							<td><?php echo $postgradoOferta['fecha_inicio']; ?></td>
							<td><?php echo $postgradoOferta['fecha_cierre']; ?></td>
							<td><?php echo $postgradoOferta['activo']; ?></td>
							<td><?php echo $postgradoOferta['created']; ?></td>
							<td><?php echo $postgradoOferta['modified']; ?></td>
							<td class="text-center">
								<?php echo $this->Html->link(__('<i class="fa fa-eye"></i>'), 
									array('controller' => 'postgrado_ofertas', 'action' => 'view', $postgradoOferta['id']), 
									array('class' => 'btn btn-primary btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'view')); 
								?>
								<?php echo $this->Html->link(__('<i class="fa fa-pencil"></i>'), 
									array('controller' => 'postgrado_ofertas', 'action' => 'edit', $postgradoOferta['id']),
									array('class' => 'btn btn-warning btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'edit')); 
								?>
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
	<div class="box-footer">
		<?php echo $this->Html->link('<i class="fa fa-plus"></i>&nbsp;Registrar Oferta', 
			array('controller' => 'postgrado_ofertas', 'action' => 'add'), 
			array('class' => 'btn bg-olive', 'escape' => false)); 
		?>
	</div>
</div>
				
<div class="box box-info">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-book"></i>&nbsp;Cursos Registrados</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
				<i class="fa fa-minus"></i>
            </button>			
		</div>
	</div>
	<?php if (!empty($postgradoPeriodo['PostgradoCurso'])): ?>					
		<div class="box-body table-responsive">
			<table class="table table-bordered table-striped">
				<thead>
					<tr>
						<th><?php echo __('Id'); ?></th>
						<th><?php echo __('Postgrado Oferta Id'); ?></th>
						<th><?php echo __('Postgrado Periodo Id'); ?></th>
						<th><?php echo __('Postgrado Asignatura Id'); ?></th>
						<th><?php echo __('Docente Id'); ?></th>
						<th><?php echo __('Seccion'); ?></th>
						<th><?php echo __('Horario Id'); ?></th>
						<th><?php echo __('Created'); ?></th>
						<th><?php echo __('Modified'); ?></th>
						<th class="text-center"><?php echo __('Opciones'); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($postgradoPeriodo['PostgradoCurso'] as $postgradoCurso): ?>
						<tr>
							<td><?php echo $postgradoCurso['id']; ?></td>
							<td><?php echo $postgradoCurso['postgrado_oferta_id']; ?></td>
							<td><?php echo $postgradoCurso['postgrado_periodo_id']; ?></td>
							<td><?php echo $postgradoCurso['postgrado_asignatura_id']; ?></td>
							<td><?php echo $postgradoCurso['docente_id']; ?></td>
							<td><?php echo $postgradoCurso['seccion']; ?></td>
							<td><?php echo $postgradoCurso['horario_id']; ?></td>
							<td><?php echo $postgradoCurso['created']; ?></td>
							<td><?php echo $postgradoCurso['modified']; ?></td>
							<td class="text-center">
								<?php echo $this->Html->link(__('<i class="fa fa-eye"></i>'), 
									array('controller' => 'postgrado_cursos', 'action' => 'view', $postgradoCurso['id']), 
									array('class' => 'btn btn-primary btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'view')); 
								?>
								<?php echo $this->Html->link(__('<i class="fa fa-pencil"></i>'), 
									array('controller' => 'postgrado_cursos', 'action' => 'edit', $postgradoCurso['id']), 
									array('class' => 'btn btn-warning btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'edit')); 
								?>
								<?php echo $this->Form->postLink(__('<i class="fa fa-trash"></i>'), 
									array('controller' => 'postgrado_cursos', 'action' => 'delete', $postgradoCurso['id']), 
									array('class' => 'btn btn-danger btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'delete'), __('Are you sure you want to delete # %s?', $postgradoCurso['id'])); 
								?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>					
	<?php endif; ?>
	<div class="box-footer">
		<?php echo $this->Html->link('<i class="fa fa-plus"></i>&nbsp;Registrar Curso', 
			array('controller' => 'postgrado_cursos', 'action' => 'add'), 
			array('class' => 'btn bg-olive', 'escape' => false)); 
		?>
	</div>
</div>

<script type="text/javascript">
	$('#modulo').text('Período > Postgrado ');
</script>