<?php echo $this->element('Estudiantes/ficha',array('estudiante' => $aEstudiante)); ?>

<div class="box box-warning">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-cogs"></i>&nbsp;Programas Activos</h3>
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
					<th>Programa Id</th>
                    <th>C&oacute;digo</th>
                    <th>Nombre del Programa</th>
					<th class="text-center">Id Estudiante</th>
                    <th class="text-center">Fecha de Ingreso</th>
                    <th class="text-center">Opciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($aProgramas as $programa): ?>
                    <tr>
						<td><?php echo $programa['Programa']['id'];?></td>
						<td><?php echo $programa['Programa']['codigo'];?></td>
                        <td><?php echo $programa['Programa']['nombre'];?></td>
						<td class="text-center"><?php echo $programa['EstudiantePrograma']['estudiante_id'];?></td>
                        <td class="text-center">
							<?php echo $this->Time->format('d-m-Y',$programa['EstudiantePrograma']['created']);?>
						</td>
                        <td class="text-center">
                            <?php
								echo $this->Html->link('<i class="fa fa-cog"></i>',
									array('action' => 'inscribir',$aEstudiante['Estudiante']['id'],$programa['Programa']['id']),
                                    array('class' => 'btn btn-success btn-xs',
										'title' => 'Registrar Asignatura','escape' => false
									)
								);
							?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>        
    </div>
	<div class="box-footer"></div>
</div>

<div class="box box-default box-solid">

	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-book"></i>&nbsp;Inscripciones</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
        </div>
	</div>

	<div class="box-body table-responsive no-padding">

		<table class="table table-bordered table-hover table-condensed">
			<thead>
				<tr>
					<th>Per&iacute;odo</th>
					<th>Asignaci&oacute;n</th>
					<th>Programa</th>
					<th class="text-center">Trayecto</th>
					<th class="text-center">Sección</th>
					<th>Asignatura</th>
					<th>Nombre de la Asignatura</th>
					<th class="text-center">Cr&eacute;ditos</th>
					<th class="text-center">Fecha</th>
					<th>Responsable</th>
					<th class="text-center">Opciones</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($estudianteCursos as $estudianteCurso): ?>
					<tr>
						<td><?php echo h($estudianteCurso['Periodo']['codigo']); ?></td>
						<td>
							<?php echo $this->Html->link($estudianteCurso['Curso']['id'],
								array('controller' => 'cursos', 'action' => 'view',$estudianteCurso['Curso']['id'])); 
							?>
						</td>
						<td><?php echo h($estudianteCurso['Programa']['codigo']); ?></td>						
						<td class="text-center">
							<?php echo h($estudianteCurso['Trayecto']['codigo']); ?>
						</td>
						<td class="text-center">
							<?php echo h($estudianteCurso['Curso']['seccion']); ?>
						</td>
						<td><?php echo h($estudianteCurso['Asignatura']['codigo']); ?></td>
						<td><?php echo h($estudianteCurso['Asignatura']['nombre']); ?></td>
						<td class="text-center">
							<?php echo h($estudianteCurso['Asignatura']['creditos']); ?>
						</td>
						<td class="text-center">
							<?php echo $this->Time->format('d-m-Y',h($estudianteCurso['EstudianteCurso']['created']));?>
						</td>
						<td><?php echo h($estudianteCurso['EstudianteCurso']['responsable']); ?></td>
						<td class="actions text-center">
							<?php echo $this->Form->postLink('<i class="fa fa-trash"></i>', 
								array('action' => 'delete', $estudianteCurso['EstudianteCurso']['id'],$estudianteCurso['EstudianteCurso']['estudiante_id']), 
								array('confirm' => __('¿Estás seguro de que quieres eliminar el registro # %s?', $estudianteCurso['EstudianteCurso']['id']),'class'=>'btn btn-danger btn-xs','title'=>'Eliminar datos','escape'=>false)); 
							?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>

			<tfoot class="no-padding">

				<?php if( count($estudianteCursos) > 0 ) : ?>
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
				array('controller' => 'datos', 'action' => 'view',$aEstudiante['Estudiante']['id']),
				array('class' => 'btn bg-olive btn-flat pull-left', 'escape' => false)); 
			?>
			<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Volver',
				array('controller' => 'datos', 'action' => 'view',$aEstudiante['Estudiante']['id']),
				array('class' => 'btn bg-maroon btn-flat pull-right', 'escape' => false)); 
			?>
		</div>
	</div>

</div>

