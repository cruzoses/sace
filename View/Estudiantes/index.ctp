<div class="box box-default box-solid">

	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-user"></i>&nbsp;Estudiantes</h3>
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

	<div class="box-body table-responsive no-padding">

		<div class="oculto" id="buscar">
			<?php echo $this->element('Estudiantes/buscador');?>
		</div>

		<table class="table table-bordered table-hover table-condensed">

			<thead>

				<tr>
					<th><?php echo $this->Paginator->sort('id'); ?></th>
					<th><?php echo $this->Paginator->sort('cedula','Cédula'); ?></th>
					<th><?php echo $this->Paginator->sort('nombres'); ?></th>
					<th><?php echo $this->Paginator->sort('apellidos'); ?></th>
					<th><?php echo $this->Paginator->sort('fecha_nacimiento'); ?></th>
					<!--
					<th><?php echo $this->Paginator->sort('sexo'); ?></th>
					<th><?php echo $this->Paginator->sort('lugar_nacimiento'); ?></th>
					<th><?php echo $this->Paginator->sort('email'); ?></th>
					<th><?php echo $this->Paginator->sort('token'); ?></th>
					<th><?php echo $this->Paginator->sort('codigo_opsu'); ?></th>
					<th><?php echo $this->Paginator->sort('codigo_titulo'); ?></th>
					<th><?php echo $this->Paginator->sort('codigo_notas'); ?></th>
					<th><?php echo $this->Paginator->sort('acta_nacimiento'); ?></th>
					-->
					<th><?php echo $this->Paginator->sort('expediente'); ?></th>
					<!--
					<th><?php echo $this->Paginator->sort('usuario_id'); ?></th>
					-->
					<th><?php echo $this->Paginator->sort('activo'); ?></th>
					<th><?php echo $this->Paginator->sort('created','Registrado'); ?></th>
					<th><?php echo $this->Paginator->sort('modified','Actualizado'); ?></th>
					<th class="text-center text-primary">Opciones</th>
				</tr>

			</thead>

			<tbody>

				<?php if( count($estudiantes) > 0 ) : ?>

					<?php foreach ($estudiantes as $estudiante): ?>

						<tr>
							<td><?php echo h($estudiante['Estudiante']['id']); ?>&nbsp;</td>
							<td>
								<?php echo $this->Html->link($this->Decorate->FNC(h($estudiante['Estudiante']['cedula'])),
								array('controller' => 'datos', 'action' => 'view',$estudiante['Estudiante']['id']),
								array('class' => 'btn btn-default btn-xs'));?>&nbsp;
							</td>
							<td><?php echo h($estudiante['Estudiante']['nombres']); ?>&nbsp;</td>
							<td><?php echo h($estudiante['Estudiante']['apellidos']); ?>&nbsp;</td>						
							<td><?php echo h($estudiante['Estudiante']['fecha_nacimiento']); ?>&nbsp;</td>
							<!--
							<td><?php echo h($estudiante['Estudiante']['sexo']); ?>&nbsp;</td>
							<td><?php echo h($estudiante['Estudiante']['lugar_nacimiento']); ?>&nbsp;</td>
							<td><?php echo h($estudiante['Estudiante']['email']); ?>&nbsp;</td>
							<td><?php echo h($estudiante['Estudiante']['token']); ?>&nbsp;</td>
							<td><?php echo h($estudiante['Estudiante']['codigo_opsu']); ?>&nbsp;</td>
							<td><?php echo h($estudiante['Estudiante']['codigo_titulo']); ?>&nbsp;</td>
							<td><?php echo h($estudiante['Estudiante']['codigo_notas']); ?>&nbsp;</td>
							<td><?php echo h($estudiante['Estudiante']['acta_nacimiento']); ?>&nbsp;</td>
							-->
							<td><?php echo $this->Decorate->FNE(h($estudiante['Estudiante']['expediente'])); ?>&nbsp;</td>
							<!--
							<td><?php echo $this->Html->link($estudiante['Usuario']['username'], array('controller' => 'usuarios', 'action' => 'view', $estudiante['Usuario']['id'])); ?></td>
							-->
							<td><?php echo h($estudiante['Estudiante']['activo']) ? 'SI' : 'NO'; ?>&nbsp;</td>
							<td><?php echo $this->Time->format('d-m-Y H:m a',h($estudiante['Estudiante']['created']));?>&nbsp;</td>
							<td><?php echo $this->Time->format('d-m-Y H:m a',h($estudiante['Estudiante']['modified']));?>&nbsp;</td>
							<td class="actions text-center">
								<?php echo $this->Html->link('<i class="fa fa-eye"></i>', array('action' => 'view', $estudiante['Estudiante']['id']),array('class'=>'btn btn-warning btn-xs','title'=>'Ver datos','escape'=>false)); ?>
								<?php echo $this->Html->link('<i class="fa fa-pencil"></i>', array('action' => 'edit', $estudiante['Estudiante']['id']),array('class'=>'btn btn-info btn-xs','title'=>'Modificar datos','escape'=>false)); ?>
								<?php echo $this->Form->postLink('<i class="fa fa-trash"></i>', array('action' => 'delete', $estudiante['Estudiante']['id']), array('confirm' => __('¿Estás seguro de que quieres eliminar el registro # %s?', $estudiante['Estudiante']['id']),'class'=>'btn btn-danger btn-xs','title'=>'Eliminar datos','escape'=>false)); ?>
							</td>
						</tr>

					<?php endforeach; ?>
				
				<?php else: ?>

					<tr><td colspan=9 class="text-center"><h4>No hay informaci&oacute;n</h4></td></tr>

				<?php endif; ?>

			</tbody>

			<tfoot class="no-padding">
				<?php if( count($estudiantes) > 0 ) : ?>
					<tr>
						<td colspan="10" class="text-center">
							<?php echo $this->Paginator->counter(array('format' => 'Página {:page} de {:pages}, Mostrando {:current} Registros de {:count} en total, Desde el registro {:start}, Hasta el {:end}'));?>
						</td>
					</tr>
					<tr>
						<td colspan="10" class="text-center">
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
