<div class="box box-info box-solid">

	<div class="box-header with-border">

		<h3 class="box-title"><i class="fa fa-file"></i>&nbsp;Mension Carreras</h3>

		<div class="box-tools pull-right">

			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus fa-lg"></i>
			</button>

			<?php echo $this->Html->link('<i class="fa fa-close fa-lg"></i>',
				array('action' => 'index'),
				array('class'=>'btn btn-box-tool','title'=>'cerrar','escape'=>false));?>

		</div>

	</div>

	<div class="box-body">

		<?php echo $this->Form->create('MensionCarrera',array(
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
			'class' => 'form-horizontal'
			));
		?>

		<fieldset>			
			<?php
				echo $this->Form->input('id');
				echo $this->Form->input('nombre');
			?>
		</fieldset>

	</div>

	<div class="box-footer">

		<?php echo $this->Form->button('<i class="fa fa-save"></i>&nbsp;Guardar',
				array('type' => 'submit','class'=>'btn btn-success btn-flat pull-left','escape'=>false)); ?>
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cancelar',
				array('action' => 'index'),
				array('class' => 'btn bg-maroon btn-flat pull-right','escape' => false)); ?>
	
		<?php if( isset($userActivo) && $userActivo['rol_id'] == 99 ) : ?>
		<center>
						<?php echo $this->Form->postLink(__('Delete'), array('action' => 'delete', $this->Form->value('MensionCarrera.id')), array('class'=>'btn btn-default btn-sm','confirm' => __('Are you sure you want to delete # %s?', $this->Form->value('MensionCarrera.id')))); ?>
						<?php echo $this->Html->link(__('List Mension Carreras'), array('action' => 'index'),array('class'=>'btn btn-default btn-sm')); ?>
						<?php echo $this->Html->link(__('List Carreras'), array('controller' => 'carreras', 'action' => 'index'),array('class'=>'btn btn-default btn-sm')); ?> 
			<?php echo $this->Html->link(__('New Carrera'), array('controller' => 'carreras', 'action' => 'add'),array('class'=>'btn btn-default btn-sm'));?>
		</center>
		<?php endif; ?>

		<?php echo $this->Form->end();?>


	</div>

</div>

<script type="text/javascript">
	$('#modulo').text('Mension Carreras');
</script>