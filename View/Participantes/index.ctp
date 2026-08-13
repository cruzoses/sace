<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title"><i class="fa fa-child"></i>&nbsp;Participantes en Postgrado</h3>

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
			<?php echo $this->element('Participantes/buscador');?>
		</div>

		<table class="table table-bordered table-hover table-condensed">

			<thead>
				<tr>
					<th><?php echo $this->Paginator->sort('id'); ?></th>
					<!--
					<th><?php echo $this->Paginator->sort('nacionalidad'); ?></th>
					-->
					<th><?php echo $this->Paginator->sort('cedula'); ?></th>
					<th><?php echo $this->Paginator->sort('nombres'); ?></th>
					<th><?php echo $this->Paginator->sort('apellidos'); ?></th>
					<th><?php echo $this->Paginator->sort('fecha_nacimiento'); ?></th>
					<!--
					<th><?php echo $this->Paginator->sort('sexo'); ?></th>
					<th><?php echo $this->Paginator->sort('email'); ?></th>
					<th><?php echo $this->Paginator->sort('telefonos'); ?></th>
					-->
					<th><?php echo $this->Paginator->sort('expediente'); ?></th>
					<!--
					<th><?php echo $this->Paginator->sort('token'); ?></th>
					<th><?php echo $this->Paginator->sort('usuario_id'); ?></th>
					-->
					<th><?php echo $this->Paginator->sort('activo'); ?></th>
					<th><?php echo $this->Paginator->sort('created','Registrado'); ?></th>
					<th><?php echo $this->Paginator->sort('modified','Actualizado'); ?></th>
					<th class="text-center text-primary">Opciones</th>
				</tr>
			</thead>

			<tbody>
				<?php foreach ($participantes as $participante): ?>
					<tr>
						<td><?php echo h($participante['Participante']['id']); ?>&nbsp;</td>
						<!--
						<td><?php echo h($participante['Participante']['nacionalidad']); ?>&nbsp;</td>
						-->
						<td><?php echo $this->Decorate->FNC(h($participante['Participante']['cedula'])); ?></td>
						<td><?php echo h($participante['Participante']['nombres']); ?></td>
						<td><?php echo h($participante['Participante']['apellidos']); ?></td>
						<td><?php echo h($participante['Participante']['fecha_nacimiento']); ?></td>
						<!--
						<td><?php echo h($participante['Participante']['sexo']); ?></td>
						<td><?php echo h($participante['Participante']['email']); ?></td>
						<td><?php echo h($participante['Participante']['telefonos']); ?></td>
						-->
						<td>
							<?php echo $this->Html->link( $this->Decorate->FNE(h($participante['Participante']['expediente'])),
								array('action' => 'datos',$participante['Participante']['id']),
								array('class' => 'btn btn-default btn-xs','title' => 'Ver Opciones ')); 
							?>
						</td>
						<!--
						<td><?php echo h($participante['Participante']['token']); ?>&nbsp;</td>
						<td><?php echo h($participante['Usuario']['username']); ?></td>
						-->
						<td><?php echo h($participante['Participante']['activo']) ? 'SI' : 'NO'; ?></td>
						<td><?php echo $this->Time->format('d-m-Y H:m a',h($participante['Participante']['created']));?></td>
						<td><?php echo $this->Time->format('d-m-Y H:m a',h($participante['Participante']['modified']));?></td>
						<td class="actions text-center">
							<?php echo $this->Html->link('<i class="fa fa-eye"></i>', 
								array('action' => 'view', $participante['Participante']['id']),
								array('class'=>'btn btn-warning btn-xs','title'=>'Ver datos','escape'=>false)); 
							?>&nbsp;
							<?php echo $this->Html->link('<i class="fa fa-pencil"></i>', 
								array('action' => 'edit', $participante['Participante']['id']),
								array('class'=>'btn btn-info btn-xs','title'=>'Modificar datos','escape'=>false)); 
							?>&nbsp;
							<?php echo $this->Form->postLink('<i class="fa fa-trash"></i>', 
								array('action' => 'delete', $participante['Participante']['id']), 
								array('confirm' => __('¿Estás seguro de que quieres eliminar el registro # %s?', $participante['Participante']['id']),'class'=>'btn btn-danger btn-xs','title'=>'Eliminar datos','escape'=>false)); 
							?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>

			<tfoot class="no-padding">

				<?php if( count($participantes) > 0 ) : ?>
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

	$('#modulo').text('Participantes');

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
		
		$('#btnReset').click(function (e) {
			$('#buscador').reset();			
		});

	});

</script>
