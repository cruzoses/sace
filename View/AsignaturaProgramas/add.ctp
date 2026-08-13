<div class="box box-warning box-solid">

	<div class="box-header with-border">

		<h3 class="box-title"><i class="fa fa-sitemap"></i>&nbsp;Registrar Asignatura X Programa</h3>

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

	<?php echo $this->Form->create('AsignaturaPrograma',array(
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
				echo $this->Form->input('programa_id',array(
					'label' => 'Programa',
					'type' => 'select', 'options' => $programas, 'empty' => '',
					'class' => 'form-control select2', 'required' => 'required',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
			?>
			<div id="contenido" class="oculto">
				<?php
					echo $this->Form->input('trayecto_id',array(
						'label' => 'Trayecto',
						'type' => 'select', 'options' => $trayectos, 'empty' => '',
						'class' => 'form-control select2', 'style' => 'width: 100%', 'required' => 'required',
						'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
						'afterInput' => '</div>')
					);
					echo $this->Form->input('asignatura_id',array(
						'label' => 'Asignatura',
						'type' => 'select', 'options' => $asignaturas, 'empty' => '',
						'class' => 'form-control select2', 'style' => 'width: 100%','required' => 'required',
						'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
						'afterInput' => '</div>')
					);
					echo $this->Form->input('grupo_asignatura_id',array(
						'label' => 'Grupo de Asignatura',
						'type' => 'select', 'options' => $grupoAsignaturas, 'empty' => '',
						'class' => 'form-control select2', 'style' => 'width: 100%',
						'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
						'afterInput' => '</div>')
					);
					echo $this->Form->input('prelacion',array(
						'label' => 'Regla de Prelación', 'rows' => '2',
						'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
						'afterInput' => '</div>')
					);
					echo $this->Form->input('convalidacion',array(
						'label' => 'Regla de Convalidación', 'rows' => '2',
						'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
						'afterInput' => '</div>')
					);
					echo $this->Form->input('nota_minima',array(
						'label' => 'Nota Miníma',
						'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-lock"></i></span>',
						'afterInput' => '</div>')
					);
				?>
			</div>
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

<script>
	$(document).ready(function () {
		$('#AsignaturaProgramaProgramaId').val(null).trigger('change');
		$('#AsignaturaProgramaProgramaId').change(function (e) { 
			let nOption = $(this).val();
			if (nOption != "") {
				$('#contenido').show('slow');
			}else{
				$('#contenido').hide();	
			}
			e.preventDefault();
			
		});
	});
</script>