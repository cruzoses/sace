<div class="box box-warning box-solid">

	<div class="box-header with-border">

		<h3 class="box-title"><i class="fa fa-child"></i>&nbsp;Editar Participante</h3>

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

	<?php echo $this->Form->create('Participante',array(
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
				echo $this->Form->input('nacionalidad',array(
					'type' => 'select', 'options' => Configure::read('aTipoDoc'), 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('cedula',array(
					'label' => 'No. de Cédula', 'type' => 'text',
					'class' => 'form-control numerico',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-barcode"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('nombres',array(
					'onkeyup' => 'javascript:this.value=this.value.toUpperCase();',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('apellidos',array(
					'onkeyup' => 'javascript:this.value=this.value.toUpperCase();',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('fecha_nacimiento',array(
					'type' => 'text', 'class' => 'form-control calendario', 'autocomplete' => 'off',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-calendar"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('sexo',array(
					'type' => 'select', 'options' => Configure::read('aGeneros'), 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-child"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('email',array(
					'label' => 'Correo Electrónico', 'required' => 'required',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-envelope"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('telefonos',array(
					'label' => 'Teléfonos',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-phone"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('periodo_registro',array(
					'type' => 'text','class' => 'form-control numerico yearList',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-calendar"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('activo',array(
					'type' => 'select', 'options' => array(0 => 'NO', 1 => 'SI'), 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-check"></i></span>',
					'afterInput' => '</div>')
				);
			?>
		</fieldset>

	</div>

	<div class="box-footer">

		<?php echo $this->Form->button('<i class="fa fa-save"></i>&nbsp;Guardar',
			array('type' => 'submit','class'=>'btn btn-success btn-flat pull-left','escape'=>false)); 
		?>
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cancelar',
			array('action' => 'index'),
			array('class' => 'btn bg-maroon btn-flat pull-right','escape' => false)); 
		?>	

	</div>
	
	<?php echo $this->Form->end();?>


</div>

<script type="text/javascript">
	$('#modulo').text('Participantes');
</script>