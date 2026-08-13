<div class="box box-warning box-solid">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-cogs"></i>&nbsp;Asignar Programa A Estudiante</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<?php echo $this->Html->link('<i class="fa fa-close"></i>',
				array('controller' => 'datos','action' => 'programas',array_key_first($estudiantes)),
				array('class'=>'btn btn-box-tool','title'=>'cerrar','escape'=>false));
            ?>
		</div>
	</div>
	<?php echo $this->Form->create('EstudiantePrograma',array(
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
				echo $this->Form->input('estudiante_id');
				echo $this->Form->input('programa_id',array(
                    'type' => 'select', 'options' => $programas,'empty' => '',
                    'class' => 'form-control select2', 'required' => 'required'
                ));
				echo $this->Form->input('periodo_id',array(
                    'label' => 'Período',
                    'type' => 'select', 'options' => $periodos,'empty' => '',
                    'class' => 'form-control select2', 'required' => 'required'
                ));
				echo $this->Form->input('sede_id',array(
                    'type' => 'select', 'options' => $sedes,'empty' => '',
                    'class' => 'form-control select2', 'required' => 'required'
                ));
			?>
		</fieldset>
	</div>
	<div class="box-footer">
		<?php echo $this->Form->button('<i class="fa fa-save"></i>&nbsp;Guardar',
			array('type' => 'submit','class'=>'btn btn-success btn-flat pull-left','escape'=>false)); 
        ?>
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cancelar',
			array('controller' => 'datos','action' => 'programas',array_key_first($estudiantes)),
			array('class' => 'btn bg-maroon btn-flat pull-right','escape' => false)); 
        ?>
	</div>	
</div>
