<div class="box box-default box-solid">

	<div class="box-header with-border">
		<h3 class="box-title with-border"><i class="fa fa-user"></i>&nbsp;Datos del Estudiante</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
				<i class="fa fa-minus"></i>
            </button>
			<?php echo $this->Html->link('<i class="fa fa-close"></i>',
				array('action' => 'index'),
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
						<?php echo $this->Html->link( h($estudiante['Estudiante']['id']),
							array('action' => 'edit', $estudiante['Estudiante']['id'])); 
						?>
					</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Cédula'); ?></strong></td>
					<td>
						<?php echo $this->Html->link($this->Decorate->FNC(h($estudiante['Estudiante']['cedula'])),
							array('controller' => 'datos', 'action' => 'view', $estudiante['Estudiante']['id'])); 
						?>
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
						<?php echo $this->Html->link($this->Decorate->FNE(h($estudiante['Estudiante']['expediente'])),
							array('controller' => 'datos', 'action' => 'view', $estudiante['Estudiante']['id']), array('class' => '')); 
						?>
					</td>
				</tr>
				<tr>
					<td><strong>Per&iacute;odo Inicial</strong></td>
					<td>
						<?php echo $this->Html->link(h($estudiante['Periodo']['nombre']),
							array('controller' => 'Reportes', 'action' => 'constanciainscripcion',$estudiante['Estudiante']['id'],0)); 
						?>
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
		<?php echo $this->Html->link('<i class="fa fa-envelope"></i>&nbsp;Token de Registro',
			array('action' => 'nuevotoken',$estudiante['Estudiante']['id']),
			array('class' => 'btn bg-olive btn-flat pull-left','escape' => false)); 
		?>
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cerrar',
			array('action' => 'index'),
			array('class' => 'btn bg-maroon btn-flat pull-right','escape' => false)); 
		?>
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
						<th class="text-center"><?php echo __('Opciones'); ?></th>
					</tr>
				</thead>

				<tbody>
		
					<?php $i = 0; ?>
					<?php foreach ($estudiante['EstudiantePrograma'] as $estudiantePrograma): ?>
						<tr>
							<td><?php echo $estudiantePrograma['id'] ?></td>
							<td><?php echo $estudiantePrograma['Programa']['codigo'] ?></td>
							<td><?php echo $estudiantePrograma['Programa']['nombre'] ?></td>
							<td class="text-center">
								<?php echo $this->Html->link(__('<i class="fa fa-eye"></i>'), array('controller' => 'estudiante_programas', 'action' => 'view', $estudiantePrograma['id']), array('class' => 'btn btn-primary btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'view')); ?>
								<?php echo $this->Html->link(__('<i class="fa fa-pencil"></i>'), array('controller' => 'estudiante_programas', 'action' => 'edit', $estudiantePrograma['id']), array('class' => 'btn btn-warning btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'edit')); ?>
								<?php echo $this->Form->postLink(__('<i class="fa fa-trash"></i>'), array('controller' => 'estudiante_programas', 'action' => 'delete', $estudiantePrograma['id']), array('class' => 'btn btn-danger btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'delete'), __('Are you sure you want to delete # %s?', $estudiantePrograma['id'])); ?>
							</td>
						</tr>

					<?php endforeach; ?>

				</tbody>

			</table>

		</div>
					
	<?php endif; ?>
								
</div>
