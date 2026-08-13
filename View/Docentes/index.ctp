<div class="box box-default box-solid">

	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-child"></i>&nbsp;Docentes</h3>
		<div class="box-tools pull-right">
			<?php echo $this->Html->link('<i class="fa fa-file"></i>',
				array('action' => 'add'),
				array('class' => 'btn btn-box-tool','title' => 'Nuevo','escape' => false));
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

	<div class="box-body table-responsive">

		<div class="oculto" id="buscar">
			<?php echo $this->element('Docentes/buscador');?>
		</div>

		<table class="table table-bordered table-hover table-condensed">

			<thead>
				<tr>
					<th><?php echo $this->Paginator->sort('id'); ?></th>
					<th><?php echo $this->Paginator->sort('cedula','Cédula'); ?></th>
					<th><?php echo $this->Paginator->sort('nombres'); ?></th>
					<th><?php echo $this->Paginator->sort('apellidos'); ?></th>
					<th class="text-center"><?php echo $this->Paginator->sort('sexo'); ?></th>
					<!--
					<th><?php echo $this->Paginator->sort('email'); ?></th>
					<th><?php echo $this->Paginator->sort('telefonos'); ?></th>
					<th><?php echo $this->Paginator->sort('token'); ?></th>
					-->
					<th class="text-center"><?php echo $this->Paginator->sort('created','Registrado'); ?></th>
					<th class="text-center"><?php echo $this->Paginator->sort('modified','Actualizado'); ?></th>
					<th class="text-center text-primary">Opciones</th>
				</tr>
			</thead>

			<tbody>

				<?php if( count($docentes) > 0 ) : ?>

					<?php foreach ($docentes as $docente): ?>
						<tr>
							<td><?php echo h($docente['Docente']['id'])?></td>
							<td><?php echo $this->Decorate->FNC(h($docente['Docente']['cedula']))?></td>
							<td><?php echo h($docente['Docente']['nombres'])?></td>
							<td><?php echo h($docente['Docente']['apellidos'])?></td>
							<td class="text-center">
								<?php echo h($docente['Docente']['sexo']);?>
							</td>
							<!--
							<td><?php echo h($docente['Docente']['email']); ?>&nbsp;</td>
							<td><?php echo h($docente['Docente']['telefonos']); ?>&nbsp;</td>
							<td><?php echo h($docente['Docente']['token']); ?>&nbsp;</td>
							-->
							<td class="text-center">
								<?php echo $this->Time->format('d-m-Y H:m a',h($docente['Docente']['created']));?>
							</td>
							<td class="text-center">
								<?php echo $this->Time->format('d-m-Y H:m a',h($docente['Docente']['modified']));?>
							</td>
							<td class="actions text-center">
								<?php echo $this->Html->link('<i class="fa fa-eye"></i>', 
									array('action' => 'view', $docente['Docente']['id']),
									array('class'=>'btn btn-warning btn-xs','title'=>'Ver datos','escape'=>false)); 
								?>&nbsp;
								<?php echo $this->Html->link('<i class="fa fa-list"></i>', 									
									array('controller' => 'profesores','action' => 'asignaciones','?' => array(
										'DocenteId' => $docente['Docente']['id']
									)),
									array('class'=>'btn btn-primary btn-xs','title'=>'Cursos Asignados','escape'=>false)); 
								?>&nbsp;
								<?php echo $this->Html->link('<i class="fa fa-pencil"></i>',
									array('action' => 'edit', $docente['Docente']['id']),
									array('class'=>'btn btn-info btn-xs','title'=>'Modificar datos','escape'=>false)); 
								?>&nbsp;
								<?php echo $this->Form->postLink('<i class="fa fa-trash"></i>',
									array('action' => 'delete', $docente['Docente']['id']), 
									array(
										'confirm' => __('¿Estás seguro de que quieres eliminar el registro # %s?',
										$docente['Docente']['id']),'class'=>'btn btn-danger btn-xs','title'=>'Eliminar datos','escape'=>false)
									);
								?>
							</td>
						</tr>
					<?php endforeach; ?>

				<?php else: ?>

					<tr><td colspan=8 class="text-center"><h4>No Hay Informaci&oacute;n</h4></td></tr>

				<?php endif; ?>

			</tbody>

			<tfoot class="no-padding">

				<?php if( count($docentes) > 0 ) : ?>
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
				array('class' => 'btn bg-olive btn-flat pull-left', 'escape' => false)); 
			?>
			<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Volver',
				Router::url('/'),
				array('class' => 'btn bg-maroon btn-flat pull-right', 'escape' => false)); 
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
			$('#buscador').reset();			
		});

	});

</script>
