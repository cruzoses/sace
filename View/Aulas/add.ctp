<div class="box box-warning box-solid">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-bank"></i>&nbsp;Registrar Aula</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<button type="button" class="btn btn-box-tool" id="goBack" title="Cerrar">
				<i class="fa fa-sign-out"></i>
			</button>
        </div>
	</div>
	<?php echo $this->Form->create('Aula',array(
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
				echo $this->Form->input('codigo',array(
					'label' => 'C&oacute;digo',
					'class' => 'form-control isUpper'
				));
				echo $this->Form->input('nombre',array(
					'class' => 'form-control isUpper'
				));
				echo $this->Form->input('capacidad',array(
					'type' => 'text'
				));
				echo $this->Form->input('ubicacion',array(
					'label' => 'Ubicaci&oacute;n'
				));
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
