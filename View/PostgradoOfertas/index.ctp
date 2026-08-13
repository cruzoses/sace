<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title"><i class="fa fa-cart-plus"></i>&nbsp;Ofertas de Postgrado</h3>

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

	<div class="box-body table-responsive no-padding">

		<div class="oculto" id="buscar">
			<?php //echo $this->element('Postgrado Ofertas/buscador');?>
		</div>

		<table class="table table-bordered table-hover table-condensed">

			<thead>
				<tr>
					<th><?php echo $this->Paginator->sort('id'); ?></th>
					<th><?php echo $this->Paginator->sort('postgrado_id'); ?></th>
					<th><?php echo $this->Paginator->sort('detalle'); ?></th>
					<th><?php echo $this->Paginator->sort('cupos'); ?></th>
					<th><?php echo $this->Paginator->sort('postgrado_periodo_id','Período'); ?></th>
					<th><?php echo $this->Paginator->sort('fecha_inicio'); ?></th>
					<th><?php echo $this->Paginator->sort('fecha_cierre'); ?></th>
					<th><?php echo $this->Paginator->sort('activo'); ?></th>
					<th><?php echo $this->Paginator->sort('created','Registrado'); ?></th>
					<th><?php echo $this->Paginator->sort('modified','Actualizado'); ?></th>
					<th class="text-center text-primary">Opciones</th>
				</tr>
			</thead>

			<tbody>
				<?php foreach ($postgradoOfertas as $postgradoOferta): ?>
					<tr>
						<td><?php echo h($postgradoOferta['PostgradoOferta']['id']); ?>&nbsp;</td>
						<td><?php echo h($postgradoOferta['Postgrado']['codigo']); ?></td>
						<td><?php echo h($postgradoOferta['PostgradoOferta']['detalle']); ?>&nbsp;</td>
						<td><?php echo h($postgradoOferta['PostgradoOferta']['cupos']); ?>&nbsp;</td>
						<td><?php echo h($postgradoOferta['PostgradoPeriodo']['codigo']); ?>&nbsp;</td>
						<td><?php echo h($postgradoOferta['PostgradoOferta']['fecha_inicio']); ?>&nbsp;</td>
						<td><?php echo h($postgradoOferta['PostgradoOferta']['fecha_cierre']); ?>&nbsp;</td>
						<td><?php echo h($postgradoOferta['PostgradoOferta']['activo']) ? 'SI' : 'NO'; ?>&nbsp;</td>
						<td><?php echo $this->Time->format('d-m-Y',h($postgradoOferta['PostgradoOferta']['created'])); ?>&nbsp;</td>
						<td><?php echo $this->Time->format('d-m-Y',h($postgradoOferta['PostgradoOferta']['modified'])); ?>&nbsp;</td>
						<td class="actions text-center">
							<?php echo $this->Html->link('<i class="fa fa-eye"></i>', array('action' => 'view', $postgradoOferta['PostgradoOferta']['id']),array('class'=>'btn btn-warning btn-xs','title'=>'Ver datos','escape'=>false)); ?>
							<?php echo $this->Html->link('<i class="fa fa-pencil"></i>', array('action' => 'edit', $postgradoOferta['PostgradoOferta']['id']),array('class'=>'btn btn-info btn-xs','title'=>'Modificar datos','escape'=>false)); ?>
							<?php echo $this->Form->postLink('<i class="fa fa-trash"></i>', array('action' => 'delete', $postgradoOferta['PostgradoOferta']['id']), array('confirm' => __('¿Estás seguro de que quieres eliminar el registro # %s?', $postgradoOferta['PostgradoOferta']['id']),'class'=>'btn btn-danger btn-xs','title'=>'Eliminar datos','escape'=>false)); ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>

			<tfoot class="no-padding">

				<?php if( count($postgradoOfertas) > 0 ) : ?>
					<tr>
						<td colspan="11" class="text-center">
							<?php echo $this->Paginator->counter(array('format' => 'Página {:page} de {:pages}, Mostrando {:current} Registros de {:count} en total, Desde el registro {:start}, Hasta el {:end}'));?>
						</td>
					</tr>
					<tr>
						<td colspan="11" class="text-center">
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
	$('#modulo').text('Postgrado Ofertas');
</script>