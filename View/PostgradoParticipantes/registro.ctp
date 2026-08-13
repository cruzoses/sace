<div class="box box-warning box-solid">

	<div class="box-header with-border">

		<h3 class="box-title"><i class="fa fa-child"></i>&nbsp;Registrar Participante Postgrado </h3>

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

	<?php echo $this->Form->create('PostgradoParticipante',array(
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
                echo $this->Form->input('participante_id',array(
                    'type' => 'select','options' => $participante,
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-child"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('postgrado_id',array(
                    'type' => 'select','options' => $postgrados, 'empty' => '',
                    'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-cogs"></i></span>',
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
			array('controller' => 'participantes','action' => 'datos',array_key_first($participante)),
			array('class' => 'btn bg-maroon btn-flat pull-right','escape' => false)); 
        ?>
			
	</div>
	
	<?php echo $this->Form->end();?>

</div>

<script type="text/javascript">
	$('#modulo').text('Postgrado Participantes');
</script>