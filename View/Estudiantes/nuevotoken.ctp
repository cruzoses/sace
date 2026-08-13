<?php echo $this->element('Datos/ficha',array('estudiante' => $estudiante, 'showOptions' => false)); ?>
<div class="box box-warning">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-envelope"></i>&nbsp;Enviar Token de Registro</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<?php echo $this->Html->link('<i class="fa fa-close"></i>',
				array('action' => 'view',$estudiante['Estudiante']['id']),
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
                echo $this->Form->hidden('id');
				echo $this->Form->input('email',array(
					'label' => 'Correo Electrónico',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-envelope"></i></span>',
					'afterInput' => '</div>')	
				);
				echo $this->Form->hidden('token');
			?>
		</fieldset>
	</div>
	<div class="box-footer">
		<?php echo $this->Form->button('<i class="fa fa-envelope"></i>&nbsp;Enviar',
			array('type' => 'submit','class' => 'btn btn-success btn-flat pull-left','escape' => false)); 
		?>
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cerrar',
			array('action' => 'view',$estudiante['Estudiante']['id']),
			array('class' => 'btn bg-maroon btn-flat pull-right','escape' => false)); 
		?>
	</div>
	<?php echo $this->Form->end();?>

</div>