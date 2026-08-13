		
<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title">Aspirantes</h3>

		<div class="box-tools pull-right">

			<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
				<i class="fa fa-minus"></i>
            </button>

			<?php echo $this->Html->link(__('<i class="fa fa-close"></i>'),
					array('action' => 'index'),
					array('class' => 'btn btn-box-tool', 'title'=>'Cerrar', 'escape' => false)); ?>

		</div>
				
	</div>
			
	<div class="box-body table-responsive">

		<table id="Aspirantes" class="table table-bordered table-striped">

			<tbody>

				<tr>		<td><strong><?php echo __('Id'); ?></strong></td>
		<td>
			<?php echo h($aspirante['Aspirante']['id']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Origen'); ?></strong></td>
		<td>
			<?php echo h($aspirante['Aspirante']['origen']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Cedula'); ?></strong></td>
		<td>
			<?php echo h($aspirante['Aspirante']['cedula']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Nombres'); ?></strong></td>
		<td>
			<?php echo h($aspirante['Aspirante']['nombres']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Apellidos'); ?></strong></td>
		<td>
			<?php echo h($aspirante['Aspirante']['apellidos']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Fecha Nacimiento'); ?></strong></td>
		<td>
			<?php echo h($aspirante['Aspirante']['fecha_nacimiento']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Sexo'); ?></strong></td>
		<td>
			<?php echo h($aspirante['Aspirante']['sexo']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Estado Civil'); ?></strong></td>
		<td>
			<?php echo h($aspirante['Aspirante']['estado_civil']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Discapacitado'); ?></strong></td>
		<td>
			<?php echo h($aspirante['Aspirante']['discapacitado']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Etnia'); ?></strong></td>
		<td>
			<?php echo h($aspirante['Aspirante']['etnia']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Lugar Nacimiento'); ?></strong></td>
		<td>
			<?php echo h($aspirante['Aspirante']['lugar_nacimiento']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Direccion Habitacion'); ?></strong></td>
		<td>
			<?php echo h($aspirante['Aspirante']['direccion_habitacion']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Telefonos'); ?></strong></td>
		<td>
			<?php echo h($aspirante['Aspirante']['telefonos']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Email'); ?></strong></td>
		<td>
			<?php echo h($aspirante['Aspirante']['email']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Unidad Educativa'); ?></strong></td>
		<td>
			<?php echo h($aspirante['Aspirante']['unidad_educativa']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Pnf'); ?></strong></td>
		<td>
			<?php echo h($aspirante['Aspirante']['pnf']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Pais'); ?></strong></td>
		<td>
			<?php echo h($aspirante['Aspirante']['pais']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Estado'); ?></strong></td>
		<td>
			<?php echo h($aspirante['Aspirante']['estado']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Municipio'); ?></strong></td>
		<td>
			<?php echo h($aspirante['Aspirante']['municipio']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Parroquia'); ?></strong></td>
		<td>
			<?php echo h($aspirante['Aspirante']['parroquia']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Estadus'); ?></strong></td>
		<td>
			<?php echo h($aspirante['Aspirante']['estadus']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Created'); ?></strong></td>
		<td>
			<?php echo h($aspirante['Aspirante']['created']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Modified'); ?></strong></td>
		<td>
			<?php echo h($aspirante['Aspirante']['modified']); ?>
			&nbsp;
		</td>
</tr>
			</tbody>

		</table>

	</div>
			
</div>

		
	</div>

</div>

<script type="text/javascript">
	$('#modulo').text('Aspirantes');
</script>