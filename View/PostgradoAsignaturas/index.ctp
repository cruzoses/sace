<div class="box box-default box-solid">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-book"></i>&nbsp;Asignaturas</h3>
		<div class="box-tools pull-right">
			<?php echo $this->Html->link('<i class="fa fa-file"></i>',
				array('action' => 'add'),
				array('class' => 'btn btn-box-tool','title' => 'Nuevo','escape' => false));
			?>
            <button type="button" class="btn btn-box-tool" data-widget="collapse" title="Buscar"><i class="fa fa-search"></i></button>
			<button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
			<button type="button" class="btn btn-box-tool" id="goBack" title="Cerrar"><i class="fa fa-sign-out"></i></button>
        </div>
	</div>
	<div class="box-body table-responsive">
		<div class="oculto" id="buscar">
			<?php //echo $this->element('Postgrado Asignaturas/buscador');?>
		</div>
		<table class="table table-condensed table-bordered table-hover">
			<thead>
				<tr>
					<th colspan="1">
						<?php echo $this->Paginator->sort('id'); ?>
					</th>
					<th colspan="1">
						<?php echo $this->Paginator->sort('postgrado_id','Postgrado'); ?>
					</th>
					<!--
					<th><?php echo $this->Paginator->sort('postgrado_trayecto_id','Trayecto'); ?></th>
					-->
					<th colspan="1">
						<?php echo $this->Paginator->sort('codigo','Código'); ?>
					</th>
					<th colspan="1">
						<?php echo $this->Paginator->sort('nombre'); ?>
					</th>
					<th colspan="1">
						<?php echo $this->Paginator->sort('creditos','Créditos'); ?>
					</th>
					<th colspan="1">
						<?php echo $this->Paginator->sort('requerida'); ?>
					</th>
					<th colspan="1">
						<?php echo $this->Paginator->sort('activa'); ?>
					</th>
					<!--
					<th><?php echo $this->Paginator->sort('created','Registrada'); ?></th>
					<th><?php echo $this->Paginator->sort('modified','Actualizada'); ?></th>
					-->
					<th class="text-center text-primary">Opciones</th>
				</tr>
			</thead>

			<tbody>
				<?php foreach ($postgradoAsignaturas as $postgradoAsignatura): ?>
					<tr>
						<td colspan="1">
							<?php echo h($postgradoAsignatura['PostgradoAsignatura']['id']); ?>
						</td>
						<td colspan="1">
							<?php echo h($postgradoAsignatura['Postgrado']['codigo']); ?>
						</td>
						<!--
						<td><?php echo h($postgradoAsignatura['PostgradoTrayecto']['nombre']); ?></td>
						-->
						<td colspan="1">
							<?php echo h($postgradoAsignatura['PostgradoAsignatura']['codigo']); ?>
						</td>
						<td colspan="1">
							<?php echo h($postgradoAsignatura['PostgradoAsignatura']['nombre']); ?>
						</td>
						<td colspan="1" class="text-center">
							<?php echo h($postgradoAsignatura['PostgradoAsignatura']['creditos']); ?>
						</td>
						<td colspan="1" class="text-center">
							<?php echo h($postgradoAsignatura['PostgradoAsignatura']['requerida']) ? 'SI' : 'NO'; ?>
						</td>
						<td colspan="1" class="text-center">
							<?php echo h($postgradoAsignatura['PostgradoAsignatura']['activa']) ? 'SI' : 'NO'; ?>
						</td>
						<!--
						<td><?php echo $this->Time->format('d-m-Y',h($postgradoAsignatura['PostgradoAsignatura']['created'])); ?>&nbsp;</td>
						<td><?php echo $this->Time->format('d-m-Y',h($postgradoAsignatura['PostgradoAsignatura']['modified'])); ?>&nbsp;</td>
						-->
						<td class="actions text-center">
							<?php echo $this->Html->link('<i class="fa fa-eye"></i>',
								array('action' => 'view', $postgradoAsignatura['PostgradoAsignatura']['id']),
								array('class'=>'btn btn-warning btn-xs','title'=>'Ver datos','escape'=>false)); 
							?>
							<?php echo $this->Html->link('<i class="fa fa-pencil"></i>', 
								array('action' => 'edit', $postgradoAsignatura['PostgradoAsignatura']['id']),
								array('class'=>'btn btn-info btn-xs','title'=>'Modificar datos','escape'=>false));
							?>
							<?php echo $this->Form->postLink('<i class="fa fa-trash"></i>',
								array('action' => 'delete', $postgradoAsignatura['PostgradoAsignatura']['id']), 
								array('confirm' => __('¿Estás seguro de que quieres eliminar el registro # %s?', $postgradoAsignatura['PostgradoAsignatura']['id']),'class'=>'btn btn-danger btn-xs','title'=>'Eliminar datos','escape'=>false));
							?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>

			<tfoot class="no-padding">

				<?php if( count($postgradoAsignaturas) > 0 ) : ?>
					<tr>
						<td colspan="8" class="text-center">
							<?php echo $this->Paginator->counter(array('format' => 'Página {:page} de {:pages}, Mostrando {:current} Registros de {:count} en total, Desde el registro {:start}, Hasta el {:end}'));?>
						</td>
					</tr>
					<tr>
						<td colspan="8" class="text-center">
							<?php echo $this->Paginator->pagination(array('ul' => 'pagination pagination-sm')); ?>
						</td>
					</tr>
				<?php endif; ?>				
			</tfoot>

		</table>

	</div>

	<div class="box-footer">
		<div class="form-group">
			<?php echo $this->Html->link('<i class="fa fa-plus"></i>&nbsp;Nuevo', 
				array('action' => 'add'),
				array('class' => 'btn bg-olive btn-flat pull-left', 'escape' => false)); ?>
			<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Volver',
				Router::url('/'),
				array('type' => 'submit', 'class' => 'btn bg-maroon btn-flat pull-right', 'escape' => false)); ?>
		</div>
	</div>

</div>

<script type="text/javascript">
	$('#modulo').text('Postgrado Asignaturas');
</script>