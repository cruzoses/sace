<div class="box box-default box-solid">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-cog"></i>&nbsp;Ofertas de Curso Postgrado</h3>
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
			<?php //echo $this->element('Postgrado Cursos/buscador');?>
		</div>
		<table class="table table-bordered table-hover table-condensed">
			<thead>
				<tr>
					<th><?php echo $this->Paginator->sort('id'); ?></th>
					<th><?php echo $this->Paginator->sort('postgrado_oferta_id','Oferta'); ?></th>
					<th><?php echo $this->Paginator->sort('postgrado_periodo_id','Período'); ?></th>
					<th><?php echo $this->Paginator->sort('postgrado_asignatura_id','Asignatura'); ?></th>
					<th><?php echo $this->Paginator->sort('docente_id'); ?></th>
					<th class="text-center">
						<?php echo $this->Paginator->sort('seccion','Sección'); ?>
					</th>
					<th><?php echo $this->Paginator->sort('horario'); ?></th>
					<th class="text-center">
						<?php echo $this->Paginator->sort('activo'); ?>
					</th>
					<th class="text-center">
						<?php echo $this->Paginator->sort('created','Registrado'); ?>
					</th>
					<th class="text-center">
						<?php echo $this->Paginator->sort('modified','Actualizado'); ?>
					</th>
					<th class="text-center text-primary">Opciones</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($postgradoCursos as $postgradoCurso): ?>
					<tr>
						<td><?php echo h($postgradoCurso['PostgradoCurso']['id']); ?></td>
						<td><?php echo h($postgradoCurso['PostgradoOferta']['id']); ?></td>
						<td class="tool-tip" title = "<?php echo $postgradoCurso['PostgradoPeriodo']['nombre']?>">
							<?php echo h($postgradoCurso['PostgradoPeriodo']['codigo']); ?>
						</td>
						<td class="tool-tip" title = "<?php echo $postgradoCurso['PostgradoAsignatura']['nombre']?>">
							<?php echo h($postgradoCurso['PostgradoAsignatura']['codigo']);?>
						</td>
						<td class="tool-tip" title = "<?php echo $postgradoCurso['Docente']['name'] ?>">
							<?php echo h($this->Decorate->FNC($postgradoCurso['Docente']['cedula'])); ?>
						</td>
						<td class="text-center">
							<?php echo h($postgradoCurso['PostgradoCurso']['seccion']); ?>
						</td>
						<td><?php echo h($postgradoCurso['PostgradoCurso']['horario']); ?></td>
						<td class="text-center">
							<?php echo h($postgradoCurso['PostgradoCurso']['activo']) ? 'SI' : 'NO'; ?>
						</td>
						<td class="text-center">
							<?php echo $this->Time->format('d-m-Y H:m:a',h($postgradoCurso['PostgradoCurso']['created'])); ?>
						</td>
						<td class="text-center">
							<?php echo $this->Time->format('d-m-Y H:m:a',h($postgradoCurso['PostgradoCurso']['modified'])); ?>
						</td>
						<td class="actions text-center">
							<?php echo $this->Html->link('<i class="fa fa-eye"></i>', 
								array('action' => 'view', $postgradoCurso['PostgradoCurso']['id']),
								array('class'=>'btn btn-warning btn-xs','title'=>'Ver datos','escape'=>false)); 
							?>&nbsp;
							<?php echo $this->Html->link('<i class="fa fa-pencil"></i>', 
								array('action' => 'edit', $postgradoCurso['PostgradoCurso']['id']),
								array('class'=>'btn btn-info btn-xs','title'=>'Modificar datos','escape'=>false)); 
							?>&nbsp;
							<?php echo $this->Form->postLink('<i class="fa fa-trash"></i>', array('action' => 'delete', $postgradoCurso['PostgradoCurso']['id']), array('confirm' => __('¿Estás seguro de que quieres eliminar el registro # %s?', $postgradoCurso['PostgradoCurso']['id']),'class'=>'btn btn-danger btn-xs','title'=>'Eliminar datos','escape'=>false)); ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>

			<tfoot class="no-padding">

				<?php if( count($postgradoCursos) > 0 ) : ?>
					<tr>
						<td colspan="11" class="text-center">
							<?php echo $this->Paginator->counter(array('format' => 'Página {:page} de {:pages}, Mostrando {:current} Registros de {:count} en total, Desde el registro {:start}, Hasta el {:end}'));?>
						</td>
					</tr>
					<tr>
						<td colspan="11" class="text-center">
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
	$('#modulo').text('Postgrado Cursos');
</script>