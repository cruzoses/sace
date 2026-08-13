<div class="box box-default box-solid">

	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-book"></i>&nbsp;Registrar Plan de Evaluaci&oacute;n</h3>
		<div class="box-tools pull-right">
			<?php echo $this->Html->link('<i class="fa fa-close"></i>',
				array('controller' => 'contenido_cursos', 'action' => 'index', $aCurso['Curso']['id']),
				array('class'=>'btn btn-box-tool','title'=>'cerrar','escape'=>false));
			?>
		</div>
	</div>

	<?php echo $this->Form->create('ContenidoCurso',array(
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

				echo $this->Form->hidden('curso_id',array('value' => $aCurso['Curso']['id']));
				echo $this->Form->hidden('docente_id',array('value' => $aCurso['Docente']['id']));
				echo $this->Form->input('fecha',array(
					'label' => 'Fecha de Evaluaci&oacute;n',
					'type' => 'text', 'class' => 'form-control pull-left calendario',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-calendar"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('detalle',array(
					'label' => 'Nombre de la Evaluaci&oacute;n',
					'rows' => 2,
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>'
				));
				echo $this->Form->input('descripcion',array(
					'label' => 'Detalle de la Evaluaci&oacute;n',
					'rows' => 3,
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>'
				));
				if ( intval($nValores) == 0 && $aCurso['Asignatura']['tipo_nota'] == 0 ) {
					echo $this->Form->input('escala',array(
						'label' => 'Escala de Nota', 'type' => 'select', 'empty' => '',
						'options' => array(1 => '1 - 20', 2 => '1 - 100'), 'class' => 'form-control select2',
						'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
						'afterInput' => '</div>'					
					));
					echo $this->Form->input('ponderacion',array(
						'label' => 'Porcentaje a Evaluar', 'type' => 'select', 'empty' => '',
						'options' => array(5 => '5 %', 10 => '10 %', 15 => '15 %', 20 => '20 %', 25 => '25 %'),
						'class' => 'form-control select2',
						'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
						'afterInput' => '</div>'					
					));
				} elseif( count($aValores) == 1 ) {
					echo $this->Form->hidden('escala',array('value' => '3'));
					echo $this->Form->hidden('ponderacion',array('value' => '100'));
				} else {
					echo $this->Form->hidden('escala',array('value' => '3'));
					echo $this->Form->hidden('ponderacion',array('value' => '100'));
				}
				echo $this->Form->input('observacion',array(
					'label' => 'Observaciones',
					'rows' => 3,
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>'
				));
				echo $this->Form->input('contenido_id',array(
					'label' => 'Vincular con', 'type' => 'select', 'options' => $aValores,
					'empty' => '', 'class' => 'form-control select2', 'required' => true,
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>'
				));
				echo $this->Form->hidden('decimales',array('value' => '0'));
				echo $this->Form->hidden('responsable',array('value' => $this->Tools->getUserAlias($userActivo)));
			?>
		</fieldset>

	</div>

	<div class="box-footer">

		<?php echo $this->Form->button('<i class="fa fa-save"></i>&nbsp;Guardar',
			array('type' => 'submit','class'=>'btn btn-success btn-flat pull-left','escape'=>false)); 
		?>
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cancelar',
			array('controller' => 'contenido_cursos', 'action' => 'index', $aCurso['Curso']['id']),
			array('class' => 'btn bg-maroon btn-flat pull-right','escape' => false)); 
		?>
			
	</div>
	
	<?php echo $this->Form->end();?>

</div>

<script type="text/javascript">
	$('#modulo').text("Docente > Registra Plan de Evaluación");
	$("#ContenidoCursoContenidoId").change(function (e) { 
		e.preventDefault();
		let nValue = $(this).val();
		let nValor = $("#ContenidoCursoPonderacion").val();
		if(nValue != ""){
			$.ajax({
				type: "POST",
				url: basePath + "contenido_cursos/validaporcentaje",
				data: {
					"nCurso" : $("#ContenidoCursoCursoId").val(),
					"nDocente" : $("#ContenidoCursoDocenteId").val(),
					"nProceso" : $("#ContenidoCursoContenidoId").val(),
				},
				dataType: "text",
				success: function (response) {
					console.clear();
					if( response == "vacio"){						
						console.log("Nuevo");
						return true;
					} else if( response == 100) {
						console.log("Completo");
						showMessage('Ya completo el 100% Permitido para el proceso');
						return false;
					} else if( ( response + nValor ) > 100) {
						console.log("Sobre pasa");
						showMessage('Supera el 100% Permitido para el proceso');
						return false;
					} else {
						console.log("Aceptado");
						return true;
					}
				}
			});
		}
	});
</script>