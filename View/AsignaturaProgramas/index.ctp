<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title"><i class="fa fa-book"></i>&nbsp;Asignaturas en Programa</h3>
		<div class="box-tools pull-right">
			<?php 
				echo $this->Html->link("<i class=\"fa fa-file\"></i>",
					array("action" => "add"),
					array("class" => "btn btn-box-tool","title" => "Nuevo","escape" => false));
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
			<?php echo $this->element('Mallas/buscador',array(
				'programas' => $programas, 'trayectos' => $trayectos,
				'asignaturas' => $asignaturas, 'grupos' => $grupos
			));?>
		</div>
		<table class="table table-bordered table-hover table-condensed">
			<thead>
				<tr>
					<th><?php echo $this->Paginator->sort('id','No.'); ?></th>
					<th><?php echo $this->Paginator->sort('programa_id'); ?></th>
					<th><?php echo $this->Paginator->sort('trayecto_id'); ?></th>
					<th><?php echo $this->Paginator->sort('asignatura_id'); ?></th>					
					<!--
					<th><?php echo $this->Paginator->sort('grupo_asignatura_id'); ?></th>
					<th><?php echo $this->Paginator->sort('prelacion'); ?></th>
					<th><?php echo $this->Paginator->sort('convalidacion'); ?></th>
					-->
					<th><?php echo $this->Paginator->sort('nota_minima'); ?></th>
					<th><?php echo $this->Paginator->sort('activa'); ?></th>
					<th><?php echo $this->Paginator->sort('created','Registrado'); ?></th>
					<th><?php echo $this->Paginator->sort('modified','Actualizado'); ?></th>
					<th class="text-center text-primary">Opciones</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($asignaturaProgramas as $asignaturaPrograma): ?>
					<tr>
						<td><?php echo h($asignaturaPrograma['AsignaturaPrograma']['id']);?></td>
						<td><?php echo h($asignaturaPrograma['Programa']['codigo']);?></td>
						<td><?php echo h($asignaturaPrograma['Trayecto']['codigo']);?></td>
						<td title="<?php echo h($asignaturaPrograma['Asignatura']['nombre']);?>">
							<?php echo h($asignaturaPrograma['Asignatura']['codigo']);?>
						</td>
						<!--
						<td><?php echo $this->Html->link($asignaturaPrograma['GrupoAsignatura']['codigo'], array('controller' => 'grupo_asignaturas', 'action' => 'view', $asignaturaPrograma['GrupoAsignatura']['id'])); ?></td>
						-->
						<!--
						<td><?php echo h($asignaturaPrograma['AsignaturaPrograma']['prelacion']); ?>&nbsp;</td>
						<td><?php echo h($asignaturaPrograma['AsignaturaPrograma']['convalidacion']); ?>&nbsp;</td>
						-->
						<td><?php echo h($asignaturaPrograma['AsignaturaPrograma']['nota_minima']); ?>&nbsp;</td>						
						<td><?php echo h($asignaturaPrograma['AsignaturaPrograma']['activa']) ? 'SI' : 'NO'; ?>&nbsp;</td>
						<td><?php echo $this->Time->format('d-m-Y H:m a',h($asignaturaPrograma['AsignaturaPrograma']['created'])); ?>&nbsp;</td>
						<td><?php echo $this->Time->format('d-m-Y H:m a',h($asignaturaPrograma['AsignaturaPrograma']['modified'])); ?>&nbsp;</td>
						<td class="actions text-center">
							<?php echo $this->Html->link('<i class="fa fa-eye"></i>', array('action' => 'view', $asignaturaPrograma['AsignaturaPrograma']['id']),array('class'=>'btn btn-warning btn-xs','title'=>'Ver datos','escape'=>false)); ?>
							<?php echo $this->Html->link('<i class="fa fa-pencil"></i>', array('action' => 'edit', $asignaturaPrograma['AsignaturaPrograma']['id']),array('class'=>'btn btn-info btn-xs','title'=>'Modificar datos','escape'=>false)); ?>
							<?php echo $this->Form->postLink('<i class="fa fa-trash"></i>', array('action' => 'delete', $asignaturaPrograma['AsignaturaPrograma']['id']), array('confirm' => __('¿Estás seguro de que quieres eliminar el registro # %s?', $asignaturaPrograma['AsignaturaPrograma']['id']),'class'=>'btn btn-danger btn-xs','title'=>'Eliminar datos','escape'=>false)); ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>

			<tfoot class="no-padding">

				<?php if( count($asignaturaProgramas) > 0 ) : ?>
					<tr>
						<td colspan="9" class="text-center">
							<?php echo $this->Paginator->counter(array('format' => 'Página {:page} de {:pages}, Mostrando {:current} Registros de {:count} en total, Desde el registro {:start}, Hasta el {:end}'));?>						</td>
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

	});

</script>
