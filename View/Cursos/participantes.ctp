<div class="box box-default box-solid">

	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-user"></i>&nbsp;PARTICIPANTES <?php echo $sTitle?></h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<?php echo $this->Html->link('<i class="fa fa-sign-out"></i>',
				array('action' => 'index'),
				array('class' => 'btn btn-box-tool','title' => 'Nuevo','escape' => false));
			?>
        </div>
	</div>

	<div class="box-body table-responsive no-padding">

		<table class="table table-bordered table-hover table-condensed">

			<thead>

				<tr>
					<th>No</th>
					<th>C&eacute;dula</th>
					<th>Nombres</th>
					<th>Apellidos</th>
					<th>Correo Electr&oacute;nico</th>
					<th>Tel&eacute;fonos</th>
					<th>Expediente</th>
					<th>Opciones</th>
				</tr>

			</thead>

			<tbody>
				<?php $nIdx = 1; ?>
				<?php if( count($aEstudiantes) > 0 ) : ?>

					<?php foreach ($aEstudiantes as $estudiante): ?>

						<tr>
							<td><?php echo $nIdx; ?>&nbsp;</td>
							<td>
								<?php echo $this->Decorate->FNC(h($estudiante['Estudiante']['cedula']));?>&nbsp;
							</td>
							<td><?php echo h($estudiante['Estudiante']['nombres']); ?>&nbsp;</td>
							<td><?php echo h($estudiante['Estudiante']['apellidos']); ?>&nbsp;</td>
							<td><?php echo h($estudiante['Estudiante']['email']); ?>&nbsp;</td>
							<td><?php echo h($estudiante['Estudiante']['telefonos']); ?>&nbsp;</td>
							<td><?php echo $this->Decorate->FNE(h($estudiante['Estudiante']['expediente'])); ?>&nbsp;</td>
							<td class="actions text-center">
								<?php echo $this->Form->postLink('<i class="fa fa-trash"></i>', 
									array('action' => 'borrardelista', $estudiante['Curso']['id'],$estudiante['EstudianteCurso']['id']), 
									array(
										'confirm' => __('¿Estás seguro de que quieres eliminar el registro # %s?', $estudiante['EstudianteCurso']['id']),
										'class'=>'btn btn-danger btn-xs','title'=>'Borrar Inscripción','escape'=>false
									)); 
								?>
							</td>
						</tr>
						<?php $nIdx++; ?>

					<?php endforeach; ?>
				
				<?php else: ?>

					<tr><td colspan="8" class="text-center"><h4>No hay informaci&oacute;n</h4></td></tr>

				<?php endif; ?>

			</tbody>

			<tfoot class="no-padding">
				<?php if( count($aEstudiantes) > 0 ) : ?>
					<tr>
						<td colspan="8" class="text-center">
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
		<?php if( !empty($aEstudiantes) ) : ?>
		<div class="form-group">
			<?php echo $this->Html->link('<i class="fa fa-print"></i>&nbsp;Imprimir Lista', 
				array('controller' => 'reportes',
					'action' => 'participantes',$nIdCurso),
				array('class' => 'btn bg-olive btn-flat pull-left', 'escape' => false)); 
			?>
			<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Volver',
				array('action' => 'index'),
				array('class' => 'btn bg-maroon btn-flat pull-right', 'escape' => false)); 
			?>
		</div>
		<?php endif; ?>
	</div>

</div>
