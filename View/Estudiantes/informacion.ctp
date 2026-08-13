<div class="box box-default box-solid">

	<div class="box-header with-border">
		<h3 class="box-title with-border"><i class="fa fa-user"></i>&nbsp;Datos del Estudiante</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
				<i class="fa fa-minus"></i>
            </button>
			<?php echo $this->Html->link('<i class="fa fa-close"></i>',
				array('action' => 'consulta'),
				array('class' => 'btn btn-box-tool', 'title'=>'Cerrar', 'escape' => false));
			?>
		</div>
	</div>			

	<div class="box-body table-responsive no-padding">
		<table id="Estudiantes" class="table table-bordered table-striped">
			<tbody>
				<tr>
					<td><strong><?php echo __('Id'); ?></strong></td>
					<td>
						<?php echo h($estudiante['Estudiante']['id']) ?>
					</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Cédula'); ?></strong></td>
					<td>
						<?php echo $this->Decorate->FNC(h($estudiante['Estudiante']['cedula']))?>
					</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Nombres'); ?></strong></td>
					<td><?php echo h($estudiante['Estudiante']['nombres']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Apellidos'); ?></strong></td>
					<td><?php echo h($estudiante['Estudiante']['apellidos']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Fecha Nacimiento'); ?></strong></td>
					<td><?php echo h($estudiante['Estudiante']['fecha_nacimiento']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Sexo'); ?></strong></td>
					<td><?php echo $aGeneros[h($estudiante['Estudiante']['sexo'])];?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Discapacitado'); ?></strong></td>
					<td><?php echo h($estudiante['Estudiante']['discapacitado']) ? 'SI' : 'NO';?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Etnia Indígena'); ?></strong></td>
					<td><?php echo h($estudiante['Estudiante']['etnia']) ? 'SI' : 'NO';?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Lugar Nacimiento'); ?></strong></td>
					<td><?php echo h($estudiante['Estudiante']['lugar_nacimiento']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Dirección'); ?></strong></td>
					<td><?php echo h($estudiante['Estudiante']['direccion']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Teléfonos'); ?></strong></td>
					<td><?php echo h($estudiante['Estudiante']['telefonos']); ?>&nbsp;</td>
				</tr>				
				<tr>
					<td><strong><?php echo __('Email'); ?></strong></td>
					<td><?php echo h($estudiante['Estudiante']['email']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Token de Registro'); ?></strong></td>
					<td><?php echo h($estudiante['Estudiante']['token']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Código Opsu'); ?></strong></td>
					<td><?php echo h($estudiante['Estudiante']['codigo_opsu']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Codigo Título Bachiller'); ?></strong></td>
					<td><?php echo h($estudiante['Estudiante']['codigo_titulo']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Código Notas Bachiller'); ?></strong></td>
					<td><?php echo h($estudiante['Estudiante']['codigo_notas']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Código Acta Nacimiento'); ?></strong></td>
					<td><?php echo h($estudiante['Estudiante']['acta_nacimiento']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Expediente'); ?></strong></td>
					<td>
						<?php echo $this->Decorate->FNE(h($estudiante['Estudiante']['expediente']))?>
					</td>
				</tr>
				<tr>
					<td><strong>Per&iacute;odo Inicial</strong></td>
					<td>
						<?php echo h($estudiante['Periodo']['nombre']) ?>
					</td>
				</tr>				
				<tr>
					<td><strong><?php echo __('Usuario'); ?></strong></td>
					<td><?php echo h($estudiante['Usuario']['username']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Activo'); ?></strong></td>
					<td><?php echo h($estudiante['Estudiante']['activo']) ? 'SI' : 'NO'; ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Registrado'); ?></strong></td>
					<td><?php echo $this->Time->format('d-m-Y H:m a',h($estudiante['Estudiante']['created']));?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Actualizado'); ?></strong></td>
					<td><?php echo $this->Time->format('d-m-Y H:m a',h($estudiante['Estudiante']['modified']));?>&nbsp;</td>
				</tr>

			</tbody>

		</table>
	</div>
	<div class="box-footer">
	</div>
</div>
		
<div class="box box-primary">

	<div class="box-header">
		<h3 class="box-title"><i class="fa fa-cogs"></i>&nbsp;Programas Registrados</h3>
		<div class="box-tools pull-right"></div>
	</div>

	<?php if (!empty($estudiante['EstudiantePrograma'])): ?>
		<div class="box-body table-responsive no-padding">

			<table class="table table-bordered table-striped">

				<thead>
					<tr>
						<th class="text-center"><?php echo __('Id'); ?></th>
						<th class="text-center"><?php echo __('Programa'); ?></th>
						<th class="text-center"><?php echo __('Nombre'); ?></th>
					</tr>
				</thead>

				<tbody>
		
					<?php $i = 0; ?>
					<?php foreach ($estudiante['EstudiantePrograma'] as $estudiantePrograma): ?>
						<tr>
							<td class="text-center"><?php echo $estudiantePrograma['id'] ?></td>
							<td class="text-center"><?php echo $estudiantePrograma['Programa']['codigo'] ?></td>
							<td><?php echo $estudiantePrograma['Programa']['nombre'] ?></td>
						</tr>

					<?php endforeach; ?>

				</tbody>

			</table>

		</div>
	<?php endif; ?>

</div>

<?php if(count($estudiante['EstudianteCurso']) > 0) : ?>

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
						<th>Programa</th>
						<th class="text-center">Trayecto</th>
						<th class="text-center">Sección</th>
						<th class="text-center">Asignatura</th>
						<th class="text-center">Fecha</th>
						<th class="text-center">Responsable</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($estudiante['EstudianteCurso'] as $key): ?>
						<?php if(count($key['Curso']) > 0) :?>
							<tr>							
							<td><?php echo h($key['Periodo']['codigo']); ?></td>
							<td><?php echo h($key['Programa']['codigo']); ?></td>														
							<td class="text-center"><?php echo h($key['Curso']['trayecto_id']); ?></td>
							<td class="text-center"><?php echo h($key['Curso']['seccion']); ?></td>
							<td class="text-center"><?php echo h($key['Curso']['asignatura_id']); ?></td>
							<td class="text-center"><?php echo h($key['created'])?></td>
							<td class="text-center"><?php echo h($key['responsable'])?></td>
							</tr>
						<?php endif; ?>
					<?php endforeach; ?>
				</tbody>

			</table>

		</div>

		<div class="box-footer"></div>

	</div>

<?php endif; ?>
