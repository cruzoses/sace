<div class="box box-default box-solid">

	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-cart-plus"></i>&nbsp;Oferta de Postgrado</h3>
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

		<table id="PostgradoOfertas" class="table table-bordered table-striped table-condensed">

			<tbody>
				<tr>
					<td><strong><?php echo __('Id'); ?></strong></td>
					<td><?php echo h($postgradoOferta['PostgradoOferta']['id']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Postgrado'); ?></strong></td>
					<td><?php echo h($postgradoOferta['Postgrado']['codigo']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Detalle'); ?></strong></td>
					<td><?php echo h($postgradoOferta['PostgradoOferta']['detalle']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Cupos'); ?></strong></td>
					<td><?php echo h($postgradoOferta['PostgradoOferta']['cupos']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Fecha Inicio'); ?></strong></td>
					<td><?php echo h($postgradoOferta['PostgradoOferta']['fecha_inicio']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Fecha Cierre'); ?></strong></td>
					<td><?php echo h($postgradoOferta['PostgradoOferta']['fecha_cierre']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Activo'); ?></strong></td>
					<td><?php echo h($postgradoOferta['PostgradoOferta']['activo']) ? 'SI' : 'NO'; ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Created'); ?></strong></td>
					<td><?php echo $this->Time->format('d-m-Y H:m a',h($postgradoOferta['PostgradoOferta']['created']));?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Modified'); ?></strong></td>
					<td><?php echo $this->Time->format('d-m-Y H:m a',h($postgradoOferta['PostgradoOferta']['modified'])); ?></td>
				</tr>
			</tbody>
		</table>

	</div>
			
</div>
				
<div class="box box-primary">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-book"></i>&nbsp;Asignaturas Ofertadas</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
				<i class="fa fa-minus"></i>
            </button>			
		</div>
	</div>
	<?php if (!empty($postgradoOferta['PostgradoCurso'])): ?>					
		<div class="box-body table-responsive">
			<table class="table table-bordered table-striped table-condensed">
				<thead>
					<tr>
						<th><?php echo __('Control'); ?></th>
						<th><?php echo __('Trayecto'); ?></th>
						<th><?php echo __('Periodo'); ?></th>
						<th><?php echo __('Asignatura'); ?></th>
						<th><?php echo __('Docente'); ?></th>
						<th><?php echo __('Seccion'); ?></th>
						<th><?php echo __('Horario'); ?></th>
						<th class="text-center"><?php echo __('Registrado'); ?></th>
						<th class="text-center"><?php echo __('Actualizado'); ?></th>
						<th class="text-center"><?php echo __('Opciones'); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($postgradoOferta['PostgradoCurso'] as $postgradoCurso): ?>
						<tr>
							<td><?php echo $postgradoCurso['id']; ?></td>
							<td><?php echo $postgradoCurso['PostgradoTrayecto']['nombre']; ?></td>
							<td><?php echo $postgradoCurso['PostgradoPeriodo']['codigo']; ?></td>
							<td class="tool-tip" title = "<?php echo $postgradoCurso['PostgradoAsignatura']['nombre']?>">
								<?php echo $postgradoCurso['PostgradoAsignatura']['codigo']; ?>
							</td>
							<td class="tool-tip" title = "<?php echo $postgradoCurso['Docente']['full']?>">
								<?php echo $this->Decorate->FNC($postgradoCurso['Docente']['cedula']); ?>
							</td>
							<td>
								<?php echo $this->Html->link($postgradoCurso['seccion'],
									array('controller' => 'postgrado_ofertas','action' => 'calificar',
										$postgradoOferta['PostgradoOferta']['id'],
										$postgradoCurso['id'],$postgradoCurso['PostgradoAsignatura']['id']
									),
									array('class' => 'btn btn-default btn-xs')); 
								?>
							</td>
							<td><?php echo $postgradoCurso['horario']; ?></td>
							<td class="text-center">
								<?php echo $this->Time->format('d-m-Y H:m a',$postgradoCurso['created']);?>
							</td>
							<td class="text-center">
								<?php echo $this->Time->format('d-m-Y H:m a',$postgradoCurso['modified']);?>
							</td>
							<td class="text-center">
								<?php echo $this->Html->link('Participantes', 
									array('controller' => 'postgrado_cursos', 'action' => 'examinar', $postgradoCurso['id']), 
									array('class' => 'btn btn-default btn-xs')); 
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
	$('#modulo').text('Postgrado Ofertas');
</script>