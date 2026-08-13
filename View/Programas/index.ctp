<div class="box box-default box-solid">

	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-cogs"></i>&nbsp;Programas</h3>
		<div class="box-tools pull-right">
			<?php 
				echo $this->Html->link("<i class=\"fa fa-file\"></i>",array(
					"action" => "add"),
					array("class" => "btn btn-box-tool","title" => "Nuevo","escape" => false)
				);
			?>
			<button type="button" class="btn btn-box-tool" id="goSearch" title="Buscar">
				<i class="fa fa-search"></i>
			</button>
			<?php if( count($programas) > 0 ) : ?>
				<?php 
					echo $this->Html->link("<i class=\"fa fa-print\"></i>",array(
						'controller' => 'reportes','action' => 'listaprogramas'),
						array('class' => 'btn btn-box-tool','title' => 'Imprimir','escape' => false)
					);
				?>
			<?php endif; ?>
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
			<?php echo $this->element('Programas/buscador');?>
		</div>

		<table class="table table-bordered table-hover table-condensed">

			<thead>

				<tr>

					<th><?php echo $this->Paginator->sort('id'); ?></th>
					<th><?php echo $this->Paginator->sort('codigo','Cóodigo'); ?></th>
					<th><?php echo $this->Paginator->sort('nombre'); ?></th>
					<th><?php echo $this->Paginator->sort('carrera_id'); ?></th>
					<th><?php echo $this->Paginator->sort('subsistema_id'); ?></th>
					<th><?php echo $this->Paginator->sort('creditos','Créditos'); ?></th>
					<th><?php echo $this->Paginator->sort('activo'); ?></th>
					<!--
					<th><?php echo $this->Paginator->sort('created','Registrado'); ?></th>
					<th><?php echo $this->Paginator->sort('modified','Actualizado'); ?></th>
					-->
					<th class="text-center text-primary">Opciones</th>
				</tr>

			</thead>

			<tbody>

				<?php if( count($programas) > 0 ) : ?>

					<?php foreach ($programas as $programa): ?>

						<tr>
							<td><?php echo h($programa['Programa']['id']); ?>&nbsp;</td>
							<td><?php echo h($programa['Programa']['codigo']); ?>&nbsp;</td>
							<td><?php echo h($programa['Programa']['nombre']); ?>&nbsp;</td>
							<td><?php echo h($programa['Carrera']['codigo']); ?>&nbsp;</td>
							<td><?php echo h($programa['Subsistema']['codigo']); ?>&nbsp;</td>
							<td><?php echo h($programa['Programa']['creditos']); ?>&nbsp;</td>
							<td><?php echo h($programa['Programa']['activo']) ? 'SI' : 'NO'; ?>&nbsp;</td>
							<!--
							<td><?php echo $this->Time->format('d-m-Y H:m a',h($programa['Programa']['created'])); ?>&nbsp;</td>
							<td><?php echo $this->Time->format('d-m-Y H:m a',h($programa['Programa']['modified'])); ?>&nbsp;</td>
							-->
							<td class="actions text-center">
								<?php echo $this->Html->link('<i class="fa fa-eye"></i>', array('action' => 'view', $programa['Programa']['id']),array('class'=>'btn btn-warning btn-xs','title'=>'Ver datos','escape'=>false)); ?>
								<?php echo $this->Html->link('<i class="fa fa-pencil"></i>', array('action' => 'edit', $programa['Programa']['id']),array('class'=>'btn btn-info btn-xs','title'=>'Modificar datos','escape'=>false)); ?>
								<?php echo $this->Form->postLink('<i class="fa fa-trash"></i>', array('action' => 'delete', $programa['Programa']['id']), array('confirm' => __('¿Estás seguro de que quieres eliminar el registro # %s?', $programa['Programa']['id']),'class'=>'btn btn-danger btn-xs','title'=>'Eliminar datos','escape'=>false)); ?>
							</td>
						</tr>

					<?php endforeach; ?>

				<?php else: ?>

					<tr><td colspan="8" class="text-center"><h4>No hay informaci&oacute;n</h4></td></tr>

				<?php endif; ?>

			</tbody>

			<tfoot class="no-padding">

				<?php if( count($programas) > 0 ) : ?>				
					<tr>
						<td colspan="8" class="text-center">
							<?php echo $this->Paginator->counter(array('format' => 'Página {:page} de {:pages}, Mostrando {:current} Registros de {:count} en total, Desde el registro {:start}, Hasta el {:end}'));?>
						</td>
					</tr>
					<tr>
						<td colspan=7 class="text-center">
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
				array('class' => 'btn bg-olive btn-flat pull-left', 'escape' => false));
			?>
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
				$('#ProgramaCodigo').focus();
				$('#buscar').show();
			}
		});

		$('#buscador').submit(function (e) { 
			//e.preventDefault();
			$('#load').show();
		});
		
		$('#btnReset').click(function (e) {
			$('#buscador').reset();			
		});

	});

</script>
