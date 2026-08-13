<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title"><i class="fa fa-cog"></i>Aspirantes</h3>

		<div class="box-tools pull-right">
			<?php echo $this->Html->link('<i class="fa fa-file"></i>',
				array('action' => 'add'),
				array('class' => 'btn btn-box-tool','title' => 'Nuevo','escape' => false));?>
            <button type="button" class="btn btn-box-tool" data-widget="collapse" title="Buscar"><i class="fa fa-search"></i></button>
			<button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
			            <button type="button" class="btn btn-box-tool" id="goBack" title="Cerrar"><i class="fa fa-sign-out"></i></button>
        </div>

	</div>

	<div class="box-body table-responsive no-padding">

		<div class="oculto" id="buscar">
			<?php echo $this->element('Aspirantes/buscador');?>
		</div>

		<table class="table table-bordered table-hover table-condensed">

			<thead>
				<tr>
					<th><?php echo $this->Paginator->sort('id'); ?></th>
					<th><?php echo $this->Paginator->sort('origen'); ?></th>
					<th><?php echo $this->Paginator->sort('cedula'); ?></th>
					<th><?php echo $this->Paginator->sort('nombres'); ?></th>
					<th><?php echo $this->Paginator->sort('apellidos'); ?></th>
					<th><?php echo $this->Paginator->sort('fecha_nacimiento'); ?></th>
					<th><?php echo $this->Paginator->sort('sexo'); ?></th>
					<th><?php echo $this->Paginator->sort('estado_civil'); ?></th>
					<th><?php echo $this->Paginator->sort('discapacitado'); ?></th>
					<th><?php echo $this->Paginator->sort('etnia'); ?></th>
					<th><?php echo $this->Paginator->sort('lugar_nacimiento'); ?></th>
					<th><?php echo $this->Paginator->sort('direccion_habitacion'); ?></th>
					<th><?php echo $this->Paginator->sort('telefonos'); ?></th>
					<th><?php echo $this->Paginator->sort('email'); ?></th>
					<th><?php echo $this->Paginator->sort('unidad_educativa'); ?></th>
					<th><?php echo $this->Paginator->sort('pnf'); ?></th>
					<th><?php echo $this->Paginator->sort('pais'); ?></th>
					<th><?php echo $this->Paginator->sort('estado'); ?></th>
					<th><?php echo $this->Paginator->sort('municipio'); ?></th>
					<th><?php echo $this->Paginator->sort('parroquia'); ?></th>
					<th><?php echo $this->Paginator->sort('estadus'); ?></th>
					<th><?php echo $this->Paginator->sort('created'); ?></th>
					<th><?php echo $this->Paginator->sort('modified'); ?></th>
					<th class="text-center text-primary">Opciones</th>
				</tr>
			</thead>

			<tbody>
				<?php foreach ($aspirantes as $aspirante): ?>
					<tr>
						<td><?php echo h($aspirante['Aspirante']['id']); ?>&nbsp;</td>
						<td><?php echo h($aspirante['Aspirante']['origen']); ?>&nbsp;</td>
						<td><?php echo h($aspirante['Aspirante']['cedula']); ?>&nbsp;</td>
						<td><?php echo h($aspirante['Aspirante']['nombres']); ?>&nbsp;</td>
						<td><?php echo h($aspirante['Aspirante']['apellidos']); ?>&nbsp;</td>
						<td><?php echo h($aspirante['Aspirante']['fecha_nacimiento']); ?>&nbsp;</td>
						<td><?php echo h($aspirante['Aspirante']['sexo']); ?>&nbsp;</td>
						<td><?php echo h($aspirante['Aspirante']['estado_civil']); ?>&nbsp;</td>
						<td><?php echo h($aspirante['Aspirante']['discapacitado']); ?>&nbsp;</td>
						<td><?php echo h($aspirante['Aspirante']['etnia']); ?>&nbsp;</td>
						<td><?php echo h($aspirante['Aspirante']['lugar_nacimiento']); ?>&nbsp;</td>
						<td><?php echo h($aspirante['Aspirante']['direccion_habitacion']); ?>&nbsp;</td>
						<td><?php echo h($aspirante['Aspirante']['telefonos']); ?>&nbsp;</td>
						<td><?php echo h($aspirante['Aspirante']['email']); ?>&nbsp;</td>
						<td><?php echo h($aspirante['Aspirante']['unidad_educativa']); ?>&nbsp;</td>
						<td><?php echo h($aspirante['Aspirante']['pnf']); ?>&nbsp;</td>
						<td><?php echo h($aspirante['Aspirante']['pais']); ?>&nbsp;</td>
						<td><?php echo h($aspirante['Aspirante']['estado']); ?>&nbsp;</td>
						<td><?php echo h($aspirante['Aspirante']['municipio']); ?>&nbsp;</td>
						<td><?php echo h($aspirante['Aspirante']['parroquia']); ?>&nbsp;</td>
						<td><?php echo h($aspirante['Aspirante']['estadus']); ?>&nbsp;</td>
						<td><?php echo h($aspirante['Aspirante']['created']); ?>&nbsp;</td>
						<td><?php echo h($aspirante['Aspirante']['modified']); ?>&nbsp;</td>
						<td class="actions text-center">
							<?php echo $this->Html->link('<i class="fa fa-eye"></i>', array('action' => 'view', $aspirante['Aspirante']['id']),array('class'=>'btn btn-warning btn-xs','title'=>'Ver datos','escape'=>false)); ?>
							<?php echo $this->Html->link('<i class="fa fa-pencil"></i>', array('action' => 'edit', $aspirante['Aspirante']['id']),array('class'=>'btn btn-info btn-xs','title'=>'Modificar datos','escape'=>false)); ?>
							<?php echo $this->Form->postLink('<i class="fa fa-trash"></i>', array('action' => 'delete', $aspirante['Aspirante']['id']), array('confirm' => __('¿Estás seguro de que quieres eliminar el registro # %s?', $aspirante['Aspirante']['id']),'class'=>'btn btn-danger btn-xs','title'=>'Eliminar datos','escape'=>false)); ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>

			<tfoot class="no-padding">

				<?php if( count($aspirantes) > 0 ) : ?>					<tr>
						<td colspan=6 class="text-center">
							<?php echo $this->Paginator->counter(array('format' => 'Página {:page} de {:pages}, Mostrando {:current} Registros de {:count} en total, Desde el registro {:start}, Hasta el {:end}'));?>						</td>
					</tr>
					<tr>
						<td colspan=6 class="text-center">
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
				Router::url('/'),
				array('type' => 'submit', 'class' => 'btn bg-maroon btn-flat pull-right', 'escape' => false)); ?>
		</div>
	</div>

</div>

<script type="text/javascript">
	$('#modulo').text('Aspirantes');
</script>