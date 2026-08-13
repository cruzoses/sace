<div class="box box-default box-solid">

	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-user"></i>&nbsp;Usuarios del Sistema</h3>&nbsp;
		<div class="box-tools pull-right">
			<?php
				echo $this->Html->link('<i class="fa fa-file"></i>',
					array('action' => 'add'),
					array('class' => 'btn btn-box-tool', 'title' => 'Nuevo', 'escape' => false));
			?>
			<button type="button" class="btn btn-box-tool" id="goSearch" title="Buscar">
				<i class="fa fa-search"></i>
			</button>
			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<button type="button" class="btn btn-box-tool" id="goBack" title="Cerrar">
				<i class="fa fa-sign-out"></i>
			</button>
		</div>
	</div>

	<div class="box-body table-responsive no-padding">

		<div class="oculto" id="buscar">
			<?php echo $this->element('Usuarios/buscador');?>
		</div>

		<table id="Usuarios" class="table table-bordered table-striped table-condensed">

			<thead>

				<tr>
					<th><?php echo $this->Paginator->sort('id'); ?></th>
					<th><?php echo $this->Paginator->sort('cedula'); ?></th>
					<th><?php echo $this->Paginator->sort('nombres'); ?></th>
					<th><?php echo $this->Paginator->sort('apellidos'); ?></th>
					<!--
					<th><?php echo $this->Paginator->sort('fecha_nacimiento'); ?></th>
					<th><?php echo $this->Paginator->sort('genero'); ?></th>
					<th><?php echo $this->Paginator->sort('email'); ?></th>
					<th><?php echo $this->Paginator->sort('telefonos'); ?></th>
					-->
					<th><?php echo $this->Paginator->sort('username','Usuario'); ?></th>
					<!--
					<th><?php echo $this->Paginator->sort('password'); ?></th>
					<th><?php echo $this->Paginator->sort('rol_id'); ?></th>
					-->
					<th><?php echo $this->Paginator->sort('activo'); ?></th>
					<!--
					<th><?php echo $this->Paginator->sort('ultimo_ingreso'); ?></th>
					<th><?php echo $this->Paginator->sort('host'); ?></th>
					-->
					<th><?php echo $this->Paginator->sort('created','Registrado'); ?></th>
					<th><?php echo $this->Paginator->sort('modified','Actualizado'); ?></th>
					<th class="text-center text-primary">Opciones</th>
				</tr>

			</thead>

			<tbody>

				<?php if( count($usuarios) > 0 ) : ?>

					<?php foreach ($usuarios as $usuario): ?>

						<tr>
							<td><?php echo h($usuario['Usuario']['id']); ?>&nbsp;</td>
							<td><?php echo h($usuario['Usuario']['cedula']); ?>&nbsp;</td>
							<td><?php echo h($usuario['Usuario']['nombres']); ?>&nbsp;</td>
							<td><?php echo h($usuario['Usuario']['apellidos']); ?>&nbsp;</td>
							<!--
							<td><?php echo h($usuario['Usuario']['fecha_nacimiento']); ?>&nbsp;</td>
							<td><?php echo h($usuario['Usuario']['genero']); ?>&nbsp;</td>
							<td><?php echo h($usuario['Usuario']['email']); ?>&nbsp;</td>
							<td><?php echo h($usuario['Usuario']['telefonos']); ?>&nbsp;</td>
							-->
							<td><?php echo h($usuario['Usuario']['username']); ?>&nbsp;</td>
							<!--
							<td><?php echo h($usuario['Usuario']['password']); ?>&nbsp;</td>
							<td><?php echo $this->Html->link($usuario['Rol']['nombre'], array('controller' => 'rols', 'action' => 'view', $usuario['Rol']['id'])); ?></td>
							-->
							<td><?php echo h($usuario['Usuario']['activo']) ?'SI' : 'NO'; ?>&nbsp;</td>
							<!--
							<td><?php echo h($usuario['Usuario']['ultimo_ingreso']); ?>&nbsp;</td>
							<td><?php echo h($usuario['Usuario']['host']); ?>&nbsp;</td>
							-->
							<td><?php echo h($usuario['Usuario']['created']); ?>&nbsp;</td>
							<td><?php echo h($usuario['Usuario']['modified']); ?>&nbsp;</td>
							<td class="actions text-center">
								<?php echo $this->Html->link('<i class="fa fa-eye"></i>', array('action' => 'view', $usuario['Usuario']['id']),array('class'=>'btn btn-warning btn-xs','title'=>'Ver datos','escape'=>false)); ?>
								<?php echo $this->Html->link('<i class="fa fa-pencil"></i>', array('action' => 'edit', $usuario['Usuario']['id']),array('class'=>'btn btn-info btn-xs','title'=>'Modificar datos','escape'=>false)); ?>
								<?php echo $this->Form->postLink('<i class="fa fa-trash"></i>', array('action' => 'delete', $usuario['Usuario']['id']), array('confirm' => __('¿Estás seguro de que quieres eliminar el registro # %s?', $usuario['Usuario']['id']),'class'=>'btn btn-danger btn-xs','title'=>'Eliminar datos','escape'=>false)); ?>
							</td>
						</tr>
						
					<?php endforeach; ?>

				<?php else : ?>

					<tr><td colspan="8" class="text-center"><h3>Archivo Vacio....</h3></td></tr>

				<?php endif; ?>
					
			</tbody>

			<?php if( count($usuarios) > 0 ) : ?>
				<tfoot>
					<tr>
						<td colspan="10" class="text-center">
							<?php echo $this->Paginator->counter(array('format' => 'Página {:page} de {:pages}, Mostrando {:current} Registros de {:count} en total, Desde el registro {:start}, Hasta el {:end}'));?>
							<br>						
							<?php echo $this->Paginator->pagination(array('ul' => 'pagination pagination-sm')); ?>
						</td>
					</tr>
				</tfoot>
			<?php endif; ?>

		</table>

	</div>

	<div class="box-footer">
		<div class="form-group">
			<?php echo $this->Html->link('<i class="fa fa-plus"></i>&nbsp;Nuevo', 
				array('action' => 'add'),
				array('class' => 'btn bg-olive btn-flat pull-left', 'escape' => false)); ?>
			<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Volver',
				Router::url('/'),
				array('type' => 'submit', 'class' => 'btn bg-maroon btn-flat pull-right', 'escape' => false)); 
			?>
		</div>
	</div>

</div>

<script type="text/javascript">

	$(document).ready(function () {

		$('#goSearch').click(function (e) {
			e.preventDefault();
			if ( $('#buscar').is(':visible') ) {
				$('#load').hide();
				$('#buscar').hide();
			} else {
				$('#buscar').show();
			}
		});

		$('#buscador').submit(function (e) { 
			$('#load').show();
		});
		
		$('#btnReset').click(function (e) {
			alert('Limpiar');
			$('#buscador').reset();			
		});

		$('#closeForm').click(function (e) { 
			e.preventDefault();
			$('#buscar').hide();			
		});

	});

</script>
