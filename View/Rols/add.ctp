<div class="box box-warning box-solid">

	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-user-secret"></i>&nbsp;Nuevo Tipo de Usuario</h3>&nbsp;
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<?php echo $this->Html->link('<i class="fa fa-sign-out"></i>',
				array('action' => 'index'),
				array('class' => 'btn btn-box-tool','title' => 'Cerrar','escape' => false));
			?>
        </div>
	</div>

	<?php echo $this->Form->create('Rol',array(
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
				echo $this->Form->input('nombre',array(
					'label' => 'Nombre','class' => 'form-control isUpper',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->hidden('activo',array('value' => '1'));
			?>
		</fieldset>
				
	</div>

	<div class="box-footer clear-fix">
		<?php echo $this->Form->button('<i class="fa fa-save"></i>&nbsp;Grabar',
			array('type' => 'submit', 'class' => 'btn btn-success pull-left'));
		?>
		<?php echo $this->Html->link('<i class="fa fa-close"></i>&nbsp;Cerrar',
			array('action' => 'index'), array('class' => 'btn btn-danger pull-right','escape' => false));
		?>			
	</div>

	<?php echo $this->Form->end(); ?>

</div>
