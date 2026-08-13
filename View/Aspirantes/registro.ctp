<div class="box box-warning box-solid">

	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-file"></i>&nbsp;Registro de Aspirante</h3>
		<div class="box-tools pull-right">

			<?php echo $this->Html->link('<i class="fa fa-close"></i>',
				Router::url('/'),
				array('class'=>'btn btn-box-tool','title'=>'cerrar','escape'=>false));
			?>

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
				echo $this->Form->input('tipo',array('label' => 'Tipo de Usuario',
				'value' => 'ASPIRANTE',
				'disabled' => 'disabled',
				'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa-user"></i></span>',
				'afterInput' => '</div>')
			);
			?>
			<h4 class="box-sub-title-warning">Datos Personales</h4>
			<?php
				echo $this->Form->input('origen',array('label' => 'Nacionalidad', 'type' => 'select',
					'options' => $aOrigen, 'empty' => '', 'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('cedula',array('label' => 'No. de Cédula', 'type' => 'text',
					'class' => 'form-control numerico', 'placeholder' => 'Número de Cédula',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('nombres',array(
					'class' => 'form-control isUpper', 'placeholder' => 'Nombres',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('apellidos',array(
					'class' => 'form-control isUpper', 'placeholder' => 'Apellidos',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('fecha_nacimiento',array(
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('sexo',array(
					'type' => 'select', 'options' => $aGeneros, 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('estado_civil',array(
					'type' => 'select', 'options' => $aEstadoCivil, 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('discapacitado',array(
					'type' => 'select', 'options' => array(0 => 'NO', 1 => 'SI'), 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('etnia',array(
					'label' => 'Etnia Indígena',
					'type' => 'select', 'options' => array(0 => 'NO', 1 => 'SI'), 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('lugar_nacimiento',array(
					'placeholder' => 'Lugar de Nacimiento',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-map-marker"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('direccion_habitacion',array(
					'label' => 'Dirección','rows' => '2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('telefonos',array(
					'label' => 'Teléfonos', 'placeholder' => 'Teléfono de Contacto',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('email',array(
					'label' => 'Correo Electrónico', 'placeholder' => 'Correo Electrónico',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
			?>
			<h4 class="box-sub-title-warning">Unidad Educativa Donde Proviene</h4>
			<?php
				echo $this->Form->input('unidad_educativa');
			?>
			<h4 class="box-sub-title-warning">Programa Nacional de Formación</h4>
			<?php
				echo $this->Form->input('sede',array('label' => 'Sede Académica', 'type' => 'select',
					'options' => $aSedes, 'empty' => '', 'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('pnf',array('label' => 'Oferta de Estudio', 'type' => 'select',
					'options' => $aPnf, 'empty' => '', 'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->hidden('pais');
				echo $this->Form->hidden('estado');
				echo $this->Form->hidden('municipio');
				echo $this->Form->hidden('parroquia');
				echo $this->Form->hidden('estadus',array('value' => 'A'));
			?>
		</fieldset>

	</div>
	<div class="box-footer">
		<?php echo $this->Form->button('<i class="fa fa-save"></i>&nbsp;Guardar',
			array('type' => 'submit','class'=>'btn btn-success btn-flat pull-left','escape'=>false)); 
		?>
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cancelar',
			Router::url('/'),
			array('class' => 'btn bg-maroon btn-flat pull-right','escape' => false)); 
		?>	

	</div>
	
	<?php echo $this->Form->end();?>


</div>

<script type="text/javascript">
	$('#modulo').text('Aspirantes');
</script>