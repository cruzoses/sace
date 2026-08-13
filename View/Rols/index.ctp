<div class="box box-default box-solid">

	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-user-secret"></i>&nbsp;Tipos de Usuario</h3>&nbsp;
		<div class="box-tools pull-right">
			<?php
				echo $this->Html->link('<i class="fa fa-file"></i>',
					array('action' => 'add'),
					array('class' => 'btn btn-box-tool', 'title' => 'Nuevo', 'escape' => false));
			?>
            <button type="button" class="btn btn-box-tool" data-widget="collapse" title="Buscar">
				<i class="fa fa-search"></i>
			</button>
			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
            <button type="button" class="btn btn-box-tool" data-widget="remove" id="goBack" title="Cerrar">
				<i class="fa fa-sign-out"></i>
			</button>
        </div>
	</div>

	<div class="box-body table-responsive no-padding">

		<table id="Rols" class="table table-bordered table-striped">

			<thead>
				<tr>
					<th class="text-center"><?php echo $this->Paginator->sort('id'); ?></th>
					<th><?php echo $this->Paginator->sort('nombre'); ?></th>
					<th class="text-center"><?php echo $this->Paginator->sort('activo'); ?></th>
					<th class="text-center"><?php echo $this->Paginator->sort('created','Registrado'); ?></th>
					<th class="text-center"><?php echo $this->Paginator->sort('modified','Actualizado'); ?></th>
					<th class="text-center text-primary"><?php echo __('Opciones'); ?></th>
				</tr>
			</thead>

			<tbody>

				<?php if( count($rols) > 0 ) : ?>

					<?php foreach ($rols as $rol): ?>

						<tr>
							<td><?php echo h($rol['Rol']['id']); ?>&nbsp;</td>
							<td><?php echo h($rol['Rol']['nombre']); ?>&nbsp;</td>
							<td class="text-center"><?php echo h($rol['Rol']['activo'] ? 'SI' : 'NO'); ?>&nbsp;</td>
							<td class="text-center"><?php echo $this->Time->format('d-m-Y h:i A',h($rol['Rol']['created'])); ?>&nbsp;</td>
							<td class="text-center"><?php echo $this->Time->format('d-m-Y h:i A',h($rol['Rol']['modified'])); ?>&nbsp;</td>
							<td class="actions text-center">
								<?php 
									echo $this->Html->link('<i class="fa fa-eye"></i>',array('action' => 'view', $rol['Rol']['id']),
										array('class' => 'btn btn-flat btn-warning btn-xs', 'title' => 'Examinar','escape' => false)); 
								?>
								<?php 
									echo $this->Html->link('<i class="fa fa-edit"></i>',
										array('action' => 'edit', $rol['Rol']['id']),
										array('class' => 'btn btn-info btn-flat btn-xs', 'title' => 'Editar','escape' => false)); 
								?>						
								<?php 
									echo $this->Form->postLink('<i class="fa fa-trash"></i>', 
										array('action' => 'delete', $rol['Rol']['id']), 
										array('confirm' => __('Are you sure you want to delete # %s?', $rol['Rol']['id']),
											'class' => 'btn btn-flat btn-danger btn-xs ', 'title' => 'Eliminar','escape' => false));
								?>
							</td>
						</tr>

					<?php endforeach; ?>

				<?php else : ?>

					<tr><td colspan=6 class="text-center"><h3>Archivo Vacio....</h3></td></tr>

				<?php endif; ?>

			</tbody>

			<?php if( count($rols) > 0 ) : ?>
				<tfoot>
					<tr>
						<td colspan="6" class="text-center">
							<?php echo $this->Paginator->counter(array('format' => 'Página {:page} de {:pages}, Mostrando {:current} Registros de {:count} en total, Desde el registro {:start}, Hasta el {:end}'));?>
						</td>					
						<td colspan="6" class="text-center">
							<?php echo $this->Paginator->pagination(array('ul' => 'pagination pagination-sm')); ?>
						</td>
					</tr>
				</tfoot>
			<?php endif; ?>

		</table>

	</div>

	<div class="box-footer clear-fix">

		<?php
			echo $this->Html->link('<i class="fa fa-plus"></i>&nbsp;Nuevo',
				array('action' => 'add'),
				array('class' => 'btn bg-olive btn-flat pull-left','escape' => false));
		?>
		<?php
			echo $this->Html->link('<i class="fa fa-sign-out"></i>&nbsp;Volver','/',
				array('class' => 'btn btn-flat bg-maroon pull-right','escape'=>false));
		?>

	</div>

</div>




<!--
<script type="text/javascript">

	$(document).ready(function () {
		$('#goBack').click(function (e) { 
			e.preventDefault();
			let url = "<?php echo Router::url('/');?>";
			window.location.href = url;
		});
	});

</script>
-->