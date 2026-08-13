<div class="box box-info box-solid">

	<div class="box-header with-border">

		<h3 class="box-title"><i class="fa fa-user"></i>&nbsp;Datos del Usuario</h3>
		<div class="box-tools pull-right">

			<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
				<i class="fa fa-minus fa-lg"></i>
            </button>

			<?php echo $this->Html->link('<i class="fa fa-sign-out"></i>',
				array("action" => "index"),
				array("class" => "btn btn-box-tool","title" => "Cerrar","escape" => false));
			?>
				
		</div>

	</div>	
			
	<div class="box-body table-responsive no-padding">

        <table id="Usuarios" class="table table-bordered table-condensed text-center">
			<tr>
				<th class="bg-ray">C&eacute;dula</th>
				<th class="bg-ray">Nombres</th>
				<th class="bg-ray">Apellidos</th>
			</tr>
			<tr>
				<td><?php echo $usuario['Usuario']['cedula']; ?></td>
				<td><?php echo $usuario['Usuario']['nombres']; ?></td>
				<td><?php echo $usuario['Usuario']['apellidos']; ?></td>
			</tr>
			<tr>
				<th class="bg-ray">E-Mail</th>
				<th class="bg-ray">Tel&eacute;fonos</th>
				<th class="bg-ray">Estatus</th>
			</tr>
			<tr>
				<td><?php echo $usuario['Usuario']['email']; ?></td>
				<td><?php echo $usuario['Usuario']['telefonos']; ?></td>
				<td><?php echo $usuario['Usuario']['activo'] ? 'ACTIVO' : 'INACTIVO'; ?></td>
			</tr>
		</table>

	</div>

</div>
