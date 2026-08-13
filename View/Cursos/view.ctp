<div class="box box-default box-solid">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-book"></i>&nbsp;Cursos</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
				<i class="fa fa-minus"></i>
            </button>
			<?php echo $this->Html->link(__('<i class="fa fa-close"></i>'),
				array('action' => 'index'),
				array('class' => 'btn btn-box-tool', 'title'=>'Cerrar', 'escape' => false)); 
			?>
		</div>
	</div>
	<div class="box-body table-responsive">

		<table id="Cursos" class="table table-bordered table-striped">
			<tbody>
				<tr>
					<td><strong><?php echo __('Id'); ?></strong></td>
					<td>
						<?php if($this->Session->read('Auth.User.rol_id') <= 2) :?>
							<?php echo $this->Html->link(h($curso['Curso']['id']), 
								array('controller' => 'notas',
									'action' => 'index', '?' => array('cursoId' => $curso['Curso']['id'])),
								array('title' => 'Ver datos')); 
							?>&nbsp;					
					<?php else: ?>					
						<?php echo h($curso['Curso']['id']); ?>
					<?php endif; ?>
				</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Sede'); ?></strong></td>
					<td><?php echo h($curso['Sede']['nombre']);?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Oferta'); ?></strong></td>
					<td>
						<?php 
							if( $curso['Oferta']['id'] == 0 ){
								echo h("SIN OFERTA");
							}else{
								echo h($curso['Oferta']['nombre']);
							}
						?>
					</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Periodo'); ?></strong></td>
					<td><?php echo h($curso['Periodo']['nombre']);?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Programa'); ?></strong></td>
					<td><?php echo h($curso['Programa']['nombre']);?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Trayecto'); ?></strong></td>
					<td><?php echo h($curso['Trayecto']['nombre']);?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Asignatura'); ?></strong></td>
					<td><?php echo h($curso['Asignatura']['nombre']);?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Escala Mínima'); ?></strong></td>
					<td><?php echo h($curso['Curso']['escala_minima']);?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Escala Máxima'); ?></strong></td>
					<td><?php echo h($curso['Curso']['escala_maxima']);?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Docente'); ?></strong></td>
					<td>
						<?php echo $this->Html->link($curso['Docente']['name'],
							array('controller' => 'profesores','action' => 'asignaciones','?' => array(
								'DocenteId' => $curso['Curso']['docente_id']
							)))
						?>
					</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Seccion'); ?></strong></td>
					<td><?php echo h($curso['Curso']['seccion']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Cupos'); ?></strong></td>
					<td><?php echo h($curso['Curso']['cupos']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Horario'); ?></strong></td>
					<td><?php echo h($curso['Curso']['horario']);?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Aula'); ?></strong></td>
					<td><?php echo h($curso['Aula']['nombre']);?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Cerrado'); ?></strong></td>
					<td><?php echo h($curso['Curso']['cerrado']) ? 'SI' : 'NO'; ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Registrado'); ?></strong></td>
					<td><?php echo $this->Time->format('d-m-Y H:m a',h($curso['Curso']['created']));?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Modificado'); ?></strong></td>
					<td><?php echo $this->Time->format('d-m-Y H:m a',h($curso['Curso']['modified']));?></td>
				</tr>
			</tbody>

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
					<th>C&eacute;dula</th>
					<th>Apellidos</th>
					<th>Nombres</th>					
					<th>Correo Electronico</th>
					<th>Tel&eacute;fonos</th>
					<th>Expediente</th>
					<th>No Id</th>
					<th>Opciones</th>
				</tr>
			</thead>
			<tbody>
				<?php if( count($aEstudiantes) > 0 ) : ?>
					<?php foreach ($aEstudiantes as $estudiante): ?>
						<tr>
							<td>
								<?php echo $this->Decorate->FNC(h($estudiante['Estudiante']['cedula']));?>
							</td>
							<td><?php echo h($estudiante['Estudiante']['apellidos']); ?></td>
							<td><?php echo h($estudiante['Estudiante']['nombres']); ?></td>							
							<td><?php echo h($estudiante['Estudiante']['email']); ?></td>
							<td><?php echo h($estudiante['Estudiante']['telefonos']); ?></td>
							<td><?php echo $this->Decorate->FNE(h($estudiante['Estudiante']['expediente']));?></td>
							<td><?php echo h($estudiante['Estudiante']['id']); ?></td>
							<td class="actions text-center">
								<?php echo $this->Form->postLink('<i class="fa fa-trash"></i>', 
									array('controller' =>'estudiante_cursos',
										'action' => 'borrarinscripcion', $estudiante['EstudianteCurso']['id'],$estudiante['EstudianteCurso']['estudiante_id']), 
										array(
											'confirm' => __('¿Estás seguro de que quieres eliminar el registro # %s?', $estudiante['EstudianteCurso']['id']),
											'class'=>'btn btn-danger btn-xs','title'=>'Borrar Inscripción','escape'=>false
										)
									); 
								?>
							</td>
						</tr>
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
				array('action' => 'index'),
				array('class' => 'btn bg-maroon btn-flat pull-right', 'escape' => false)); 
			?>
		</div>
		<?php endif; ?>
	</div>

</div>
