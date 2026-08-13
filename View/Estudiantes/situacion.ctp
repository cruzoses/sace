<div class="box box-primary">

	<div class="box-header">
		<h3 class="box-title">Datos del Estudiante</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus fa-lg"></i>
			</button>
			<?php echo $this->Html->link('<i class="fa fa-close fa-lg"></i>',
				array('action' => 'datos'),
				array('class' => 'btn btn-box-tool','title' => 'cerrar','escape' => false));
			?>
		</div>
	</div>

	<div class="box-body table-responsive no-padding">
		<table class="table table-bordered table-condensed text-center">
			<tr>
			<th class="bg-gray">Expediente</th>
				<th class="bg-gray">Documento de Identidad</th>
				<th class="bg-gray" colspan="2">Nombres Y Apellidos</th>
				<th rowspan="4" class="avatar no-padding">
					<?php echo $this->Html->image('site/avatar.png',array('class'=>'avatar img-responsive','alt'=>'Foto'));?>
				</th>
			</tr>
			<tr>
				<td>
					<?php echo $this->Html->link($estudiante['Estudiante']['expediente'],
						array('action' => 'edit',$estudiante['Estudiante']['id']),
						array('class' => 'btn btn-xs btn-default','title' => 'Editar los datos del profesor'));
					?>
				</td>
				<td><?php echo $estudiante['Estudiante']['cedula'];?></td>
				<td><?php echo $estudiante['Estudiante']['name'];?></td>
			</tr>
			<tr>
				<th class="bg-gray">Usuario</th>
				<th class="bg-gray">Correo Electr&oacute;nico</th>
				<th class="bg-gray">Tel&eacute;fono</th>
			</tr>
			<tr>
				<td>
					<?php if( empty( $estudiante['Usuario']['username']) ) : ?>
						<b>NO REGISTRADO</b>
					<?php else : ?>
						<?php echo $estudiante['Usuario']['username']; ?>
					<?php endif ; ?>
				</td>
				<td><?php echo $estudiante['Estudiante']['email'];?></td>
				<td><?php echo $estudiante['Estudiante']['telefonos'] ?></td>
			</tr>
		</table>
	</div>

</div>

<script type="text/javascript">
	$('#modulo').text('Situación Académica');
</script>