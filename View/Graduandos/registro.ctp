<div class="box box-warning box-solid">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-file"></i>&nbsp;Registro de Graduando</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<?php echo $this->Html->link('<i class="fa fa-close"></i>',
				array('controller' => 'datos','action' => 'view',$nIdEstudiante),
				array('class'=>'btn btn-box-tool','title'=>'cerrar','escape'=>false));
            ?>
		</div>
	</div>
	<?php echo $this->Form->create('Graduando',array(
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
				echo $this->Form->input('institucion',array(
					'label' => 'Institución',
					'type' => 'select', 'options' => $aInstituciones, 'empty' => '', 'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>'
                ));
				echo $this->Form->input('acto_id',array(
					'label' => 'Acto de Grado',
					'type' => 'select', 'options' => $actos, 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>'
                ));
                echo $this->Form->input('carrera',array(
                    'value' => $aPrograma['Programa']['name'], 'readonly' => true,
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>'
                ));                
                echo $this->Form->input('estudiante',array(
                    'value' => $aEstudiante['Estudiante']['name'], 'readonly' => true,
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>'
                ));
				echo $this->Form->hidden('programa_id',array('value' => $nProgramaId));
				echo $this->Form->hidden('carrera_id',array('value' => $aPrograma['Programa']['carrera_id']));
				echo $this->Form->hidden('estudiante_id',array('value' => $nIdEstudiante));
				echo $this->Form->input('indice',array(
                    'value' => $nIndice, 'readonly' => true,
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>'
                ));
			?>
		</fieldset>
	</div>
	<div class="box-footer">
		<?php echo $this->Form->button('<i class="fa fa-save"></i>&nbsp;Guardar',
			array('type' => 'submit','class'=>'btn btn-success btn-flat pull-left','escape'=>false));
		?>
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cancelar',
			array('controller' => 'datos','action' => 'view',$nIdEstudiante),
			array('class' => 'btn bg-maroon btn-flat pull-right','escape' => false)); 
		?>	
	</div>
	<?php echo $this->Form->end();?>
</div>

<script type="text/javascript">
	$('#modulo').text('Graduandos');
</script>