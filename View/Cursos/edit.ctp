<div class="box box-warning box-solid">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-book"></i>&nbsp;Modificar Curso</h3>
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
	<?php echo $this->Form->create('Curso',array(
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
				echo $this->Form->input('oferta_id',array(
					'type' => 'select', 'options' => $ofertas, 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('sede_id',array(
					'type' => 'select', 'options' => $sedes, 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('periodo_id',array(
					'label' => 'Período',
					'type' => 'select', 'options' => $periodos, 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('programa_id',array(
					'type' => 'select', 'options' => $programas, 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('trayecto_id',array(
					'type' => 'select', 'options' => $trayectos, 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('asignatura_id',array(
					'type' => 'select', 'options' => $asignaturas, 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('escala_minima',array(
					'label' => 'Escala Mínima', 'type' => 'text',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('escala_maxima',array(
					'label' => 'Escala Máxima', 'type' => 'text',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('docentes', array('label' => 'Docentes Asignados',
					'type' => 'select', 'options' => $docentes, 'empty' => '', 
					'class' => 'form-control select2 multiValue', 'multiple' => 'multiple',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('docente_id',array('label' => 'Docente Responsable',
					'type' => 'select', 'options' => $aProfesores, 'empty' => '', 'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('seccion',array(
					'label' => 'Sección', 'placeholder' => 'Sección',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('cupos',array(
					'type' => 'text', 'placeholder' => 'Cupos',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('horario', array(
					'type' => 'select', 'options' => $horarios, 'empty' => '',
					'class' => 'form-control select2 multiValue', 'multiple' => 'multiple',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-clock-o"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('aula_id',array(
					'type' => 'select', 'options' => $aulas, 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-clock-o"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('activo',array(
					'type' => 'select', 'options' => array(0 => 'NO', 1 => 'SI'), 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-clock-o"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->hidden('carrera_id',array('value' => '0'));
				//echo $this->Form->hidden('docente_id',array('Value' => $this->request->data['Curso']['docente_id']));
				echo $this->Form->hidden('cerrado',array('Value' => '0'));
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
