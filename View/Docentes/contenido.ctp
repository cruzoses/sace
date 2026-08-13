<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title">
            <i class="fa fa-book"></i>&nbsp;<?php echo $aCurso['Asignatura']['name'];?>&nbsp;
        </h3>

		<div class="box-tools pull-right">

			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
            </button>

			<?php echo $this->Html->link('<i class="fa fa-close fa-lg"></i>',
                Router::url('/'),
                array('class'=>'btn btn-box-tool','title'=>'cerrar','escape'=>false));
            ?>
			
        </div>

	</div>

	<div class="box-body">

		<table class="table table-responsive table-bordered table-hover table-condensed">

			<thead>
				<tr>
					<th>No</th>					
					<th>Fecha</th>
					<th>Descripci&oacute;n</th>
					<th>Escala</th>
					<th>Responsable</th>					
					<th>Modificado</th>
					<th class="actions">Opciones</th>
				</tr>
			</thead>

			<tbody>
                <?php $nIdx = 1 ?>
				<?php foreach ($aContenidos as $contenido): ?>
					<tr>
                        <td><?php echo $nIdx ?></td>
						<td><?php echo $this->Time->format('d-m-Y',h($contenido['ContenidoCurso']['fecha']));?>&nbsp;</td>
						<td><?php echo h($contenido['ContenidoCurso']['detalle']); ?>&nbsp;</td>
						<td><?php echo h($contenido['ContenidoCurso']['escala']); ?>&nbsp;</td>
						<td><?php echo h($contenido['ContenidoCurso']['ponderacion']); ?>&nbsp;</td>
						<td><?php echo h($contenido['ContenidoCurso']['responsable']); ?>&nbsp;</td>
						<td><?php echo $this->Time->format('d-m-Y',h($contenido['ContenidoCurso']['modified']));?>&nbsp;</td>
						<td class="actions">
							<?php echo $this->Html->link('<i class="fa fa-eye"></i>', array('action' => 'view', $contenido['ContenidoCurso']['id']),array('class'=>'btn btn-warning btn-xs','title'=>'Ver datos','escape'=>false)); ?>
							<?php echo $this->Html->link('<i class="fa fa-pencil"></i>', array('action' => 'edit', $contenido['ContenidoCurso']['id']),array('class'=>'btn btn-info btn-xs','title'=>'Modificar datos','escape'=>false)); ?>
							<?php echo $this->Form->postLink('<i class="fa fa-trash"></i>', array('action' => 'delete', $contenido['ContenidoCurso']['id']), array('confirm' => __('¿Estás seguro de que quieres eliminar el registro # %s?', $contenido['Contenido']['id']),'class'=>'btn btn-danger btn-xs','title'=>'Eliminar datos','escape'=>false)); ?>
						</td>
					</tr>
                    <?php $nIdx++; ?>
				<?php endforeach; ?>
			</tbody>

			<tfoot class="no-padding">

				<?php if( count($aContenidos) > 0 ) : ?>
					<tr>
						<td colspan="7" class="text-center">
							<?php echo $this->Paginator->counter(array('format' => 'Página {:page} de {:pages}, Mostrando {:current} Registros de {:count} en total, Desde el registro {:start}, Hasta el {:end}'));?>
						</td>
					</tr>
					<tr>
						<td colspan="7" class="text-center">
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
				array('action' => 'listadeclase',$aDocente['Docente']['id'],$aCurso['Curso']['id']),
				array('class' => 'btn bg-maroon btn-flat pull-right', 'escape' => false)); 
			?>
		</div>
	</div>

</div>
