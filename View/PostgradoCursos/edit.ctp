<div class="box box-warning box-solid">

	<div class="box-header with-border">

	<h3 class="box-title"><i class="fa fa-cog"></i>&nbsp;Editar Curso Postgrado</h3>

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

	<?php echo $this->Form->create('PostgradoCurso',array(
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
				echo $this->Form->input('postgrado_oferta_id',array(
					'type' => 'select', 'options' => $postgradoOfertas, 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('postgrado_periodo_id',array(
					'type' => 'select', 'options' => $postgradoPeriodos, 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('postgrado_trayecto_id',array(
					'type' => 'select', 'options' => $postgradoTrayectos, 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('postgrado_asignatura_id',array(
					'type' => 'select', 'options' => $postgradoAsignaturas, 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('docente_id',array(
					'type' => 'select', 'options' => $docentes, 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('seccion',array(
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('horario',array(
					'type' => 'select','options' => $horarios,
					'class' => 'form-control select2 multiValue', 'multiple' => 'multiple',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-clock-o"></i></span>',
					'afterInput' => '</div>'
				));
				echo $this->Form->input('cerrado',array(
					'type' => 'select', 'options' => array(0 => 'NO', 1 => 'SI'), 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-check"></i></span>',
					'afterInput' => '</div>')
				);				
				echo $this->Form->input('activo',array(
					'type' => 'select', 'options' => array(0 => 'NO', 1 => 'SI'), 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-check"></i></span>',
					'afterInput' => '</div>')
				);				
				echo $this->Form->hidden('programa_id');
			?>
		</fieldset>

	</div>

	<div class="box-footer">

		<?php echo $this->Form->button('<i class="fa fa-save"></i>&nbsp;Guardar',
			array('type' => 'submit','class'=>'btn btn-success btn-flat pull-left','escape'=>false)); 
		?>
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cancelar',
			array('action' => 'index'),
			array('class' => 'btn bg-maroon btn-flat pull-right','escape' => false)); 
		?>	

	</div>
	
	<?php echo $this->Form->end();?>

</div>

<script type="text/javascript">
	$('#modulo').text('Postgrado Cursos');
</script>