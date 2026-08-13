<div class="box box-primary oculto" id="Calificador">
	<div class="box-header with-border">
		<h3 class="box-title">Cargar Notas</h3>
	</div>
	<div class="box-body table-responsive no-padding">
	<table class="table table-bordered table-hover table-condensed" id="TableNotas">
		<thead>
			<tr>
				<th>No.</th>
				<th>Trayecto</th>
				<th>Per&iacute;odo</th>
				<th>Asignatura</th>
				<th>Nombre de la Asignatura</th>
				<th class="text-center">Calificaci&oacute;n</th>				
				<th class="text-center">Secci&oacute;n</th>
                <th class="text-center">Opci&oacute;n</th>
			</tr>
		</thead>
		<tbody id="Historial"></tbody>
	</table>
	</div>
	<div class="box-footer">
		<?php echo $this->Html->link('<i class="fa fa-database"></i>&nbsp;Registrar Calificación','#',
			array('id' => 'RegistraNotas', 'class' => 'btn bg-olive btn-notas', 'escape' => false));
		?>
	</div>
</div>