<div class="box box-warning box-solid">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-cog"></i>&nbsp;Modificar Carrera</h3>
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
	<?php echo $this->Form->create('Carrera',array(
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
					'label' => 'Código',
					'class' => 'form-control text-uppercase',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-barcode"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('nombre',array(
					'class' => 'form-control text-uppercase',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-bookmark"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('mension_carrera_id',array(
					'label' => 'Mensión de Carrera',
					'type' => 'select', 'options' => $mensionCarreras, 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-commenting-o"></i></span>',
					'afterInput' => '</div>')
				);
				/*echo $this->Form->input('programa_id',array(
					'type' => 'select', 'options' => $aProgramas,
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-cogs"></i></span>',
					'afterInput' => '</div>')
				);*/
				echo $this->Form->input('titulo',array(
					'label' => 'Título de Grado',
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa-hand-o-right"></i></span>',
                    'afterInput'  => '</div>')
				);
				echo $this->Form->input('activa',array(
					'label' => 'Activa', 'type' => 'select', 'options' => Configure::read('aEstatus'), 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-commenting-o"></i></span>',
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
	
		<?php if( isset($userActivo) && $userActivo['rol_id'] == 99 ) : ?>
		<center>
						<?php echo $this->Html->link(__('List Carreras'), array('action' => 'index'),array('class'=>'btn btn-default btn-sm')); ?>
						<?php echo $this->Html->link(__('List Mension Carreras'), array('controller' => 'mension_carreras', 'action' => 'index'),array('class'=>'btn btn-default btn-sm')); ?> 
			<?php echo $this->Html->link(__('New Mension Carrera'), array('controller' => 'mension_carreras', 'action' => 'add'),array('class'=>'btn btn-default btn-sm'));?>
		</center>
		<?php endif; ?>

		<?php echo $this->Form->end();?>


	</div>

</div>

<script type="text/javascript">
	$('#modulo').text('Carreras');
</script>