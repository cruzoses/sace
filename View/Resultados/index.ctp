<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title"><i class="fa fa-cog"></i>Resultados</h3>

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
			<?php echo $this->element('Resultados/buscador');?>
		</div>

		<table class="table table-bordered table-hover table-condensed">

			<thead>
				<tr>
					<th><?php echo $this->Paginator->sort('id'); ?></th>
					<th><?php echo $this->Paginator->sort('estudiante_id'); ?></th>
					<th><?php echo $this->Paginator->sort('programa_id'); ?></th>
					<th><?php echo $this->Paginator->sort('periodo_id'); ?></th>
					<th><?php echo $this->Paginator->sort('trayecto_id'); ?></th>
					<th><?php echo $this->Paginator->sort('asignatura_id'); ?></th>
					<th><?php echo $this->Paginator->sort('seccion'); ?></th>
					<th><?php echo $this->Paginator->sort('calificacion'); ?></th>
					<th><?php echo $this->Paginator->sort('responsable'); ?></th>
					<th><?php echo $this->Paginator->sort('fecha'); ?></th>
					<th><?php echo $this->Paginator->sort('created'); ?></th>
					<th><?php echo $this->Paginator->sort('modified'); ?></th>
					<th class="text-center text-primary">Opciones</th>
				</tr>
			</thead>

			<tbody>
				<?php foreach ($resultados as $resultado): ?>
					<tr>
						<td><?php echo h($resultado['Resultado']['id']); ?>&nbsp;</td>
						<td><?php echo h($resultado['Resultado']['estudiante_id']); ?>&nbsp;</td>
						<td><?php echo h($resultado['Resultado']['programa_id']); ?>&nbsp;</td>
						<td><?php echo h($resultado['Resultado']['periodo_id']); ?>&nbsp;</td>
						<td><?php echo h($resultado['Resultado']['trayecto_id']); ?>&nbsp;</td>
						<td><?php echo h($resultado['Resultado']['asignatura_id']); ?>&nbsp;</td>
						<td><?php echo h($resultado['Resultado']['seccion']); ?>&nbsp;</td>
						<td><?php echo h($resultado['Resultado']['calificacion']); ?>&nbsp;</td>
						<td><?php echo h($resultado['Resultado']['responsable']); ?>&nbsp;</td>
						<td><?php echo h($resultado['Resultado']['fecha']); ?>&nbsp;</td>
						<td><?php echo h($resultado['Resultado']['created']); ?>&nbsp;</td>
						<td><?php echo h($resultado['Resultado']['modified']); ?>&nbsp;</td>
						<td class="actions text-center">
							<?php echo $this->Html->link('<i class="fa fa-eye"></i>', array('action' => 'view', $resultado['Resultado']['id']),array('class'=>'btn btn-warning btn-xs','title'=>'Ver datos','escape'=>false)); ?>
							<?php echo $this->Html->link('<i class="fa fa-pencil"></i>', array('action' => 'edit', $resultado['Resultado']['id']),array('class'=>'btn btn-info btn-xs','title'=>'Modificar datos','escape'=>false)); ?>
							<?php echo $this->Form->postLink('<i class="fa fa-trash"></i>', array('action' => 'delete', $resultado['Resultado']['id']), array('confirm' => __('¿Estás seguro de que quieres eliminar el registro # %s?', $resultado['Resultado']['id']),'class'=>'btn btn-danger btn-xs','title'=>'Eliminar datos','escape'=>false)); ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>

			<tfoot class="no-padding">

				<?php if( count($resultados) > 0 ) : ?>					<tr>
						<td colspan="13" class="text-center">
							<?php echo $this->Paginator->counter(array('format' => 'Página {:page} de {:pages}, Mostrando {:current} Registros de {:count} en total, Desde el registro {:start}, Hasta el {:end}'));?>						</td>
					</tr>
					<tr>
						<td colspan="13" class="text-center">
							<?php echo $this->Paginator->pagination(array('ul' => 'pagination pagination-sm')); ?>						</td>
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
				array('controller' => 'historicos', 'action' => 'index'),
				array('type' => 'submit', 'class' => 'btn bg-maroon btn-flat pull-right', 'escape' => false)); ?>
		</div>
	</div>

</div>

<script type="text/javascript">
	$('#modulo').text('Resultados');
</script>