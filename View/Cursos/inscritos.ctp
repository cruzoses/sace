<div class="box box-primary">

	<div class="box-header with-border">

		<h3 class="box-title"><i class="fa fa-cog"></i>&nbsp;Oferta Académica</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<?php echo $this->Html->link('<i class="fa fa-close"></i>',
				array('action' => 'index?docentes='.$curso['Docente']['cedula']),
				array('class'=>'btn btn-box-tool','title'=>'cerrar','escape'=>false));
			?>
		</div>

	</div>

	<div class="box-body table-responsive">

		<table class="table table-bordered table-condensed text-center">
			<tr>
				<th class="bg-gray">Período</th>
				<th class="bg-gray">Trayecto</th>
				<th class="bg-gray">Código</th>
				<th class="bg-gray">Asignatura</th>
			</tr>
			<tr>
				<td><?php echo h($curso['Periodo']['codigo']);?></td>
				<td><?php echo h($curso['Trayecto']['nombre']);?></td>
				<td><?php echo h($curso['Asignatura']['codigo']);?></td>
				<td><?php echo h($curso['Asignatura']['nombre']);?></td>
			</tr>
			<tr>
				<th class="bg-gray">C&eacute;dula</th>
				<th class="bg-gray">Nombres Y Apellidos</th>
				<th class="bg-gray">Tel&eacute;fonos</th>
				<th class="bg-gray">Correo Eletrónico</th>
			</tr>
			<tr>
				<td><?php echo $this->Decorate->FNC($curso['Docente']['cedula']) ?></td>
				<td><?php echo $curso['Docente']['full'];?></td>
				<td><?php echo h($curso['Docente']['telefonos']);?></td>
				<td><?php echo h($curso['Docente']['email']);?></td>
			</tr>
		</table>

	</div>

</div>

<div class="box box-default box-solid">

	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-user"></i>&nbsp;Estudiantes Inscritos</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
        </div>
	</div>

	<div class="box-body table-responsive no-padding">

		<table class="table table-bordered table-hover table-condensed">

			<thead>
				<tr>
					<th>No.</th>
					<th>C&eacute;dula</th>
					<th>Apellidos</th>
					<th>Nombres</th>
					<th>Tel&eacute;fonos</th>
					<th>Correo Electrónico</th>
					<th>Inscrito Por</th>
					<th>Opciones</th>
				</tr>
			</thead>

			<tbody>
				<?php $nRow = 1; ?>
				<?php if( count($aEstudiantes) > 0 ) : ?>

					<?php foreach ($aEstudiantes as $estudiante): ?>

						<tr>
							<td><?php echo $nRow;?></td>
							<td>
								<?php echo $this->Decorate->FNC(h($estudiante['Estudiante']['cedula']));?>
							</td>
							<td><?php echo h($estudiante['Estudiante']['apellidos']); ?></td>
							<td><?php echo h($estudiante['Estudiante']['nombres']); ?></td>							
							<td><?php echo h($estudiante['Estudiante']['telefonos']); ?></td>
							<td class="text-sm"><?php echo h($estudiante['Estudiante']['email']);?></td>
							<td><?php echo h($estudiante['EstudianteCurso']['responsable']); ?></td>
							<td class="actions text-center">
								<?php echo $this->Form->postLink('<i class="fa fa-trash"></i>', 
									array('controller' =>'estudiante_cursos',
										'action' => 'borrarinscripcion',$estudiante['EstudianteCurso']['id'],$estudiante['EstudianteCurso']['estudiante_id']), 
										array(
											'confirm' => __('¿Estás seguro de que quieres eliminar el registro # %s?', $estudiante['EstudianteCurso']['id']),
											'class'=>'btn btn-danger btn-xs','title'=>'Borrar Inscripción','escape'=>false
										)
									); 
								?>
							</td>
						</tr>
						<?php $nRow++; ?>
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
						<td colspan="8" class="text-center">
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
				array('controller' => 'reportes','action' => 'participantes',$curso['Curso']['id']),
				array('class' => 'btn bg-olive btn-flat pull-left', 'escape' => false)); 
			?>
			<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Volver',
				array('action' => 'index?docentes='.$curso['Docente']['cedula']),
				array('class' => 'btn bg-maroon btn-flat pull-right', 'escape' => false)); 
			?>
		</div>
		<?php endif; ?>
	</div>

</div>
