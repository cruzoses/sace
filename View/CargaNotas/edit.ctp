<div class="box box-warning box-solid">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-calendar"></i>&nbsp;Cambiar Per&iacute;odo de Carga Notas</h3>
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
	<?php echo $this->Form->create('CargaNota',array(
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
				echo $this->Form->input('periodo_id',array(
					'label' => 'Per&iacute;odo',
					'type' => 'select', 'options' => $aPeriodos, 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('desde',array(
					'type' => 'text',
					'class' => 'form-control datepicker',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-calendar"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('hasta',array(
					'type' => 'text',
					'class' => 'form-control datepicker',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-calendar"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->hidden('responsable',array('value' => $responsable));
				echo $this->Form->input('activo',array(
					'label' => 'Activo',
					'type' => 'select', 'options' => array('0' => 'NO', 1 => 'SI'), 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
			?>
		</fieldset>

	</div>
	<div class="box-footer">
		<?php echo $this->Form->button('<i class="fa fa-save"></i>&nbsp;Guardar',
			array('type' => 'submit','class'=>'btn btn-success btn-flat pull-left','escape'=>false));
		?>
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cerrar',
			array('action' => 'index'),
			array('class' => 'btn bg-maroon btn-flat pull-right','escape' => false)); 
		?>
	</div>
	<?php echo $this->Form->end();?>
</div>
