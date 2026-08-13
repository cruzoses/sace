<div class="box box-success oculto" id="Modelo">
	<div class="box-header with-border">
		<h3 class="box-title">Calificaciones</h3>
	</div>
	<div class="box-body">
		<form method="post" action="procesar_calificaciones.php">
		<?php 
			for($i = 1; $i <= 40; $i++){ 
		?>
		<div class="row">
			<div class="col-md-6">
				<label for="nombre<?php echo $i; ?>">Nombre del estudiante <?php echo $i; ?>:</label>
				<input type="text" name="nombre<?php echo $i; ?>"><br>
			</div>
			<div class="col-md-6">
				<label for="calificacion<?php echo $i; ?>">Calificación del estudiante <?php echo $i; ?>:</label>
				<input type="text" name="calificacion<?php echo $i; ?>"><br>
			</div>
		</div>
		<?php } ?>
		<input type="submit" value="Cargar Calificaciones">
		</form>
	</div>
	<div class="box-footer"></div>
</div>
