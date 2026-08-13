<div class="box box-warning box-solid">

	<div class="box-header with-border">

		<h3 class="box-title"><i class="fa fa-file"></i>&nbsp;Aspirantes</h3>

		<div class="box-tools pull-right">

			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>

			<?php echo $this->Html->link('<i class="fa fa-close"></i>',
				array('action' => 'index'),
				array('class'=>'btn btn-box-tool','title'=>'cerrar','escape'=>false));?>

		</div>

	</div>

	<?php echo $this->Form->create('Aspirante',array(
		'inputDefaults' => array(
			'wrapInput' => false,
			'format' => array('before', 'label', 'between', 'input', 'error', 'after'),
			'div' => array('class' => 'form-group'),
			'class' => 'form-control',
			'label' => array('class' => 'col-md-2 control-label'),
			'between' => '<div class="col-md-10">',
			'after' => '</div>',
			'error' => array('attributes' => array('wrap' => 'span', 'class' => 'help-inline')),
		),
		'class' => 'form-horizontal'));
		?>

	<div class="box-body">

		<fieldset>			
			<?php
				echo $this->Form->input('id');
				echo $this->Form->input('origen');
				echo $this->Form->input('cedula');
				echo $this->Form->input('nombres');
				echo $this->Form->input('apellidos');
				echo $this->Form->input('fecha_nacimiento');
				echo $this->Form->input('sexo');
				echo $this->Form->input('estado_civil');
				echo $this->Form->input('discapacitado');
				echo $this->Form->input('etnia');
				echo $this->Form->input('lugar_nacimiento');
				echo $this->Form->input('direccion_habitacion');
				echo $this->Form->input('telefonos');
				echo $this->Form->input('email');
				echo $this->Form->input('unidad_educativa');
				echo $this->Form->input('pnf');
				echo $this->Form->input('pais');
				echo $this->Form->input('estado');
				echo $this->Form->input('municipio');
				echo $this->Form->input('parroquia');
				echo $this->Form->input('estadus');
			?>
		</fieldset>

	</div>

	<div class="box-footer">

		<?php echo $this->Form->button('<i class="fa fa-save"></i>&nbsp;Guardar',
				array('type' => 'submit','class'=>'btn btn-success btn-flat pull-left','escape'=>false)); ?>
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cancelar',
				array('action' => 'index'),
				array('class' => 'btn bg-maroon btn-flat pull-right','escape' => false)); ?>
			

	</div>
	
	<?php echo $this->Form->end();?>


</div>

<script type="text/javascript">
	$('#modulo').text('Aspirantes');
</script>