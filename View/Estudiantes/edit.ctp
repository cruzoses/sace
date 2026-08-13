<div class="box box-warning box-solid">

	<div class="box-header with-border">

		<h3 class="box-title"><i class="fa fa-user"></i>&nbsp;Modificar Estudiante</h3>

		<div class="box-tools pull-right">

			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>

			<?php echo $this->Html->link('<i class="fa fa-close"></i>',
				array('action' => 'index'),
				array('class'=>'btn btn-box-tool','title'=>'cerrar','escape'=>false));
			?>

		</div>

	</div>

	<?php echo $this->Form->create('Estudiante',array(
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
				echo $this->Form->input('Estudiante.cedula',array(
					'label' => 'No. de Cédula', 'type' => 'text',
					'class' => 'form-control numerico',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-barcode"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('Estudiante.nombres',array(
					'class' => 'form-control isUpper',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('Estudiante.apellidos',array(
					'class' => 'form-control isUpper',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('Estudiante.fecha_nacimiento',array(
					'type' => 'text', 'class' => 'form-control calendario', 'autocomplete' => 'off',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-calendar"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('Estudiante.sexo',array(
					'type' => 'select', 'options' => $aGeneros, 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-child"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('Estudiante.estado_civil',array(
					'type' => 'select', 'options' => Configure::read('aEstadoCivil'), 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-child"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('Estudiante.discapacitado',array(
					'type' => 'select', 'options' => array(0 => 'NO', 1 => 'SI'), 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('Estudiante.etnia',array(
					'label' => 'Etnia Indígena',
					'type' => 'select', 'options' => array(0 => 'NO', 1 => 'SI'), 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('Estudiante.lugar_nacimiento',array(
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-map-marker"></i></span>',
					'afterInput' => '</div>')
				);
			?>
			<h4 class="box-sub-title-warning">Datos de Ubicaci&oacute;n</h4>
			<?php
				echo $this->Form->hidden('Estudiante.pais_id',array('value' => 1) );
				echo $this->Form->input('estado_id',array(
					'type' => 'select', 'options' => $estados, 'empty' => '',
					'class' => 'form-control select2', 'required' => 'required',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-map-marker"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('Estudiante.municipio_id',array(
					'type' => 'select', 'options' => $municipios, 'empty' => '',
					'class' => 'form-control select2', 'required' => 'required',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-map-marker"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('Estudiante.parroquia_id',array(
					'type' => 'select', 'options' => $parroquias, 'empty' => '',
					'class' => 'form-control select2', 'required' => 'required',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-map-marker"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('Estudiante.direccion',array(
					'label' => 'Dirección','rows' => '2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-map-marker"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('Estudiante.telefonos',array(
					'label' => 'Teléfonos',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-phone"></i></span>',
					'afterInput' => '</div>')	
				);
				echo $this->Form->input('Estudiante.email',array(
					'label' => 'Correo Electrónico',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-envelope"></i></span>',
					'afterInput' => '</div>')	
				);
				echo $this->Form->hidden('Estudiante.token');
			?>
			<h4 class="box-sub-title-warning">Informaci&oacute;n Acad&eacute;mica</h4>
			<?php
				echo $this->Form->input('Estudiante.asignado',array(
					'label' => 'Asignación OPSU',
					'type' => 'select', 'options' => array(0 => 'NO', 1 => 'SI'), 'empty' => '',
					'class' => 'form-control select2', 'required' => 'required',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);				
				echo $this->Form->input('codigo_opsu',array(
					'label' => 'Código OPSU','required' => 'required',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-barcode"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('Estudiante.codigo_titulo',array(
					'label' => 'Código Título Bachiller','required' => 'required',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-barcode"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('Estudiante.fecha_notas',array(
					'type' => 'text', 'class' => 'form-control calendario', 'autocomplete' => 'off',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-calendar"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('Estudiante.acta_nacimiento',array(
					'label' => 'No. Acta Nacimiento','required' => 'required',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-barcode"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('EstudiantePrograma.programa_id',array(
					'label' => 'Carrera',
					'type' => 'select', 'options' => $programas, 'empty' => '',
					'class' => 'form-control select2', 'required' => 'required',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('EstudiantePrograma.periodo_id',array(
					'label' => 'Período de Inicio',
					'type' => 'select', 'options' => $periodos, 'empty' => '',
					'class' => 'form-control select2', 'required' => 'required',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('EstudiantePrograma.sede_id',array(
					'label' => 'Sede',
					'type' => 'select', 'options' => $sedes, 'empty' => '',
					'class' => 'form-control select2', 'required' => 'required',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('Estudiante.activo',array(
					'label' => 'Estudiante Activo',
					'type' => 'select', 'options' => array(0 => 'NO', 1 => 'SI'), 'empty' => '',
					'class' => 'form-control select2', 'required' => 'required',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->hidden('Estudiante.expediente');
				//echo $this->Form->input('usuario_id');
				//echo $this->Form->hidden('activo',array('value' => '1'));
			?>
		</fieldset>

	</div>

	<div class="box-footer">
		<?php echo $this->Form->button('<i class="fa fa-save"></i>&nbsp;Guardar',
			array('type' => 'submit','class'=>'btn btn-success btn-flat pull-left','escape'=>false)); ?>
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cancelar',
			array('action' => 'index'),
			array('class' => 'btn bg-maroon btn-flat pull-right','escape' => false)); 
		?>			
	</div>
	
	<?php echo $this->Form->end();?>

</div>
