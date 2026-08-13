<div class="box box-default box-solid">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-cog"></i>&nbsp;Lista de Actos de Grado</h3>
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
			<?php echo $this->element('Actos/buscador');?>
		</div>
		<table class="table table-bordered table-hover table-condensed">
			<thead>
				<tr>
					<th><?php echo $this->Paginator->sort('id'); ?></th>
					<th><?php echo $this->Paginator->sort('nombre'); ?></th>
					<th><?php echo $this->Paginator->sort('cohorte'); ?></th>
					<th><?php echo $this->Paginator->sort('lapso'); ?></th>
					<th><?php echo $this->Paginator->sort('tipo'); ?></th>
					<th class="text-center">
						<?php echo $this->Paginator->sort('fecha'); ?>
					</th>
					<th class="text-center">
						<?php echo $this->Paginator->sort('activo'); ?>
					</th>
					<th class="text-center">
						<?php echo $this->Paginator->sort('created','Registrado'); ?>
					</th>
					<th class="text-center">
						<?php echo $this->Paginator->sort('modified','Actualizado'); ?>
					</th>
					<th class="text-center text-primary">Opciones</th>
				</tr>
			</thead>

			<tbody>
				<?php foreach ($actos as $acto): ?>
					<tr>
						<td><?php echo h($acto['Acto']['id']); ?></td>
						<td><?php echo h($acto['Acto']['nombre']); ?></td>
						<td><?php echo h($acto['Acto']['cohorte']); ?></td>
						<td><?php echo h($acto['Acto']['lapso']); ?></td>
						<td><?php echo Configure::read('aTipoActo')[h($acto['Acto']['tipo'])]; ?></td>
						<td class="text-center">
							<?php echo h($acto['Acto']['fecha']); ?>
						</td>
						<td class="text-center">
							<?php echo h($acto['Acto']['activo']) ? 'SI' : 'NO'; ?>
						</td>
						<td class="text-center">
							<?php echo $this->Time->format('d-m-Y H:m a',h($acto['Acto']['created']));?>
						</td>
						<td class="text-center">
							<?php echo $this->Time->format('d-m-Y H:m a',h($acto['Acto']['modified']));?>
						</td>
						<td class="actions text-center">
							<?php echo $this->Html->link('<i class="fa fa-eye"></i>', array('action' => 'view', $acto['Acto']['id']),array('class'=>'btn btn-warning btn-xs','title'=>'Ver datos','escape'=>false)); ?>
							<?php echo $this->Html->link('<i class="fa fa-pencil"></i>', array('action' => 'edit', $acto['Acto']['id']),array('class'=>'btn btn-info btn-xs','title'=>'Modificar datos','escape'=>false)); ?>
							<?php echo $this->Form->postLink('<i class="fa fa-trash"></i>', array('action' => 'delete', $acto['Acto']['id']), array('confirm' => __('¿Estás seguro de que quieres eliminar el registro # %s?', $acto['Acto']['id']),'class'=>'btn btn-danger btn-xs','title'=>'Eliminar datos','escape'=>false)); ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>

			<tfoot class="no-padding">

				<?php if( count($actos) > 0 ) : ?>
					<tr>
						<td colspan="9" class="text-center">
							<?php echo $this->Paginator->counter(array('format' => 'Página {:page} de {:pages}, Mostrando {:current} Registros de {:count} en total, Desde el registro {:start}, Hasta el {:end}'));?>
						</td>
					</tr>
					<tr>
						<td colspan="9" class="text-center">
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
	$('#modulo').text('Actos');
</script>