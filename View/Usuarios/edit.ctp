<div class="box box-info box-solid">

	<div class="box-header with-border">

		<h3 class="box-title"><i class="fa fa-user"></i>&nbsp;Editar Usuario</h3>

		<div class="box-tools pull-right">

			<button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
			<?php
				echo $this->Html->link("<i class=\"fa fa-sign-out\"></i>",array("action" => "index"),array("class" => "btn btn-box-tool","title" => "Cerrar","escape" => false));
			?>

        </div>

	</div>

	<?php echo $this->Form->create('Usuario',array(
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

	<?php echo $this->Form->input('id'); ?>

	<div class="box-body">

		<fieldset>

			<?php
				echo $this->Form->input('cedula',array(
					'label' => 'Número de Cédula','type' => 'text', 'class' => 'form-control numerico',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-barcode"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('nombres',array(
					'class' => 'form-control isUpper',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('apellidos',array(
					'class' => 'form-control isUpper',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('fecha_nacimiento',array(
					'type' => 'text', 'class' => 'form-control pull-left calendario',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-calendar"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('genero',array(
					'type' => 'select', 'options' => $aGeneros, 'empty' => 'Seleccione',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-child"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('email',array(
					'label' => 'Correo Electrónico',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-envelope"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('telefonos',array(
					'label' => 'Teléfonos',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-phone"></i></span>',
					'afterInput' => '</div>')
				);
				if( $userActivo['rol_id'] == 1){
					echo $this->Form->input('username',array(
						'label' => 'Usuario',
						'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-user"></i></span>',
						'afterInput' => '</div>')
					);				
					echo $this->Form->input('password',array(
						'label' => 'Contraseña',
						'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-key"></i></span>',
						'afterInput' => '</div>')
					);
				}
				echo $this->Form->input('rol_id',array(
					'label' => 'Tipo de Usuario', 'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-user-secret"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('activo',array('label' => 'Condición', 'type' => 'select',
					'options' => Configure::read('aEstatus'),
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-user-secret"></i></span>',
					'afterInput' => '</div>')
				);				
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
