<div class="box box-warning box-solid">

	<div class="box-header with-border">

		<h3 class="box-title"><i class="fa fa-home"></i>&nbsp;Editar Sede</h3>

		<div class="box-tools pull-right">

			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>

			<?php echo $this->Html->link('<i class="fa fa-close"></i>',
				array('action' => 'index'),
				array('class'=>'btn btn-box-tool','title'=>'cerrar','escape'=>false));?>

		</div>

	</div>

	<?php echo $this->Form->create('Sede',array(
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
				echo $this->Form->input('codigo',array(
					'label' => 'Código', 'class' => 'form-control text-uppercase',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-barcode"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('nombre',array(
					'class' => 'form-control text-uppercase',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('direccion',array(
					'label' => 'Dirección','rows' => 2,
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-map-marker"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('telefonos',array(
					'label' => 'Teléfonos', 'class' => 'form-control text-uppercase',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-phone"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('responsable',array(
					'class' => 'form-control text-uppercase',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-user"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('principal',array(
					'label' => 'Principal',
					'wrapInput' => 'col col-md-10 col-md-offset-2',
					'class' => false)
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

