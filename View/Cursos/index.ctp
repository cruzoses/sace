<div class="box box-default box-solid">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-book"></i>&nbsp;Cursos</h3>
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
			<?php echo $this->element('Cursos/buscador',array(
				'aSedes' => $aSedes, 'aPeriodos' => $aPeriodos, 'aProgramas' => $aProgramas,
				'aTrayectos' => $aTrayectos
			));?>
		</div>		
		<table class="table table-bordered table-hover table-condensed">
			<thead>
				<tr>
					<th><?php echo $this->Paginator->sort('id'); ?></th>
					<th><?php echo $this->Paginator->sort('oferta_id'); ?></th>
					<th><?php echo $this->Paginator->sort('sede_id'); ?></th>					
					<th><?php echo $this->Paginator->sort('periodo_id'); ?></th>
					<th><?php echo $this->Paginator->sort('programa_id'); ?></th>
					<th><?php echo $this->Paginator->sort('trayecto_id'); ?></th>
					<th><?php echo $this->Paginator->sort('asignatura_id'); ?></th>
					<th><?php echo $this->Paginator->sort('docentes'); ?></th>
					<th><?php echo $this->Paginator->sort('seccion'); ?></th>
					<th><?php echo $this->Paginator->sort('cupos'); ?></th>
					<th><?php echo $this->Paginator->sort('horario'); ?></th>
					<th><?php echo $this->Paginator->sort('aula_id'); ?></th>
					<!--
					<th><?php echo $this->Paginator->sort('cerrado'); ?></th>>
					<th><?php echo $this->Paginator->sort('created','Creado'); ?></th>
					<th><?php echo $this->Paginator->sort('modified','Actualizado'); ?></th>
					-->
					<th class="text-center text-primary">Opciones</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($cursos as $curso): ?>
					<tr>
						<td>
							<?php echo h($curso['Curso']['id']); ?>&nbsp;
						</td>
						<td class="tool-tip" title = "<?php echo $curso['Oferta']['nombre']?>">
							<?php echo h($curso['Oferta']['id']);?>
						</td>
						<td><?php echo h($curso['Sede']['nombre']);?></td>						
						<td class="tool-tip" title = "<?php echo $curso['Periodo']['nombre']?>">
							<?php echo h($curso['Periodo']['codigo']);?>
						</td>
						<td class="tool-tip" title = "<?php echo $curso['Programa']['nombre']?>">
							<?php echo h($curso['Programa']['codigo']);?>
						</td>
						<td><?php echo h($curso['Trayecto']['nombre']);?></td>
						<td class="tool-tip" title = "<?php echo $curso['Asignatura']['nombre']?>">
							<?php echo h($curso['Asignatura']['codigo']);?>
						</td>
						<td><?php echo h($curso['Curso']['docentes']); ?></td>
						<td><?php echo h($curso['Curso']['seccion']); ?>&nbsp;</td>
						<td><?php echo h($curso['Curso']['cupos']); ?>&nbsp;</td>
						<td><?php echo h($curso['Curso']['horario']);?></td>
						<td><?php echo h($curso['Aula']['codigo']);?></td>
						<!--
						<td><?php echo h($curso['Curso']['cerrado']);?>&nbsp;</td>
						<td><?php echo $this->Time->format('d-m-Y',h($curso['Curso']['created']));?>&nbsp;</td>
						<td><?php echo $this->Time->format('d-m-Y',h($curso['Curso']['modified']));?>&nbsp;</td>
						-->
						<td class="actions text-center">
							<?php echo $this->Html->link('<i class="fa fa-eye"></i>', 
								array('action' => 'view', $curso['Curso']['id']),
								array('class'=>'btn btn-warning btn-xs','title'=>'Ver datos','escape'=>false)); 
							?>&nbsp;
							<?php echo $this->Html->link('<i class="fa fa-list"></i>',
								array('action' => 'inscritos', $curso['Curso']['id']),
								array('class'=>'btn btn-primary btn-xs','title'=>'Participantes','escape'=>false)); 
							?>&nbsp;
							<?php echo $this->Html->link('<i class="fa fa-pencil"></i>',
								array('action' => 'edit', $curso['Curso']['id']),
								array('class'=>'btn btn-info btn-xs','title'=>'Modificar datos','escape'=>false));
							?>&nbsp;
							<?php echo $this->Form->postLink('<i class="fa fa-trash"></i>', 
								array('action' => 'delete', $curso['Curso']['id']), 
								array('confirm' => __('¿Estás seguro de que quieres eliminar el registro # %s?', $curso['Curso']['id']),'class'=>'btn btn-danger btn-xs','title'=>'Eliminar datos','escape'=>false)); 
							?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
			<tfoot class="no-padding">
				<?php if( count($cursos) > 0 ) : ?>
					<tr>
						<td colspan="15" class="text-center">
							<?php echo $this->Paginator->counter(array('format' => 'Página {:page} de {:pages}, Mostrando {:current} Registros de {:count} en total, Desde el registro {:start}, Hasta el {:end}'));?>
						</td>
					</tr>
					<tr>
						<td colspan="15" class="text-center"><?php echo $this->Paginator->pagination(array('ul' => 'pagination pagination-sm'));?></td>
					</tr>
				<?php endif; ?>				
			</tfoot>
		</table>
	</div>
	<div class="box-footer">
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
