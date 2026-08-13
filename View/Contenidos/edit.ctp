<div class="box box-warning box-solid">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-cogs"></i>&nbsp;Modificar Indicador de Proceso</h3>
		<div class="box-tools pull-right">
			<?php echo $this->Html->link('<i class="fa fa-close"></i>',
				array('action' => 'index',$this->Session->read('CursoActual')),
				array('class'=>'btn btn-box-tool','title'=>'cerrar','escape'=>false));
			?>
		</div>
	</div>
	<?php echo $this->Form->create('Contenido',array(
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
				echo $this->Form->hidden('id');
				echo $this->Form->hidden('curso_id',array('value' => $this->Session->read('CursoActual')));
				echo $this->Form->input('nombre',array(
					'label' => 'Tipo de Proceso', 'type' => 'select', 'options' => $aProcesos, 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>'
				));
				echo $this->Form->input('desde',array(
					'label' => 'Fecha de Inicio','type' => 'text','class' => 'form-control datepicker',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-calendar"></i></span>',
					'afterInput' => '</div>'
				));
				echo $this->Form->input('hasta',array(
					'label' => 'Fecha de Cierre','type' => 'text','class' => 'form-control datepicker',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-calendar"></i></span>',
					'afterInput' => '</div>'					
				));
				echo $this->Form->input('escala',array(
					'label' => 'Escala', 'type' => 'select', 'empty' => '',
					'options' => array( 1 => '1-20', 2 => '1-100'),
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>'
				));
				echo $this->Form->input('ponderacion',array(
					'label' => 'Poncentaje', 'type' => 'select', 'empty' => '',
					'options' => array( 30 => '30 %', 40 => '40 %', 50 => '50 %', 100 => '100%'),
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>'
				));
				echo $this->Form->hidden('docente_id',array('value' => $aDocente['id']));
				if( $this->request->data['Contenido']['nombre'] == "P.E.R" || $this->request->data['Contenido']['nombre'] == "C.I.U"){
					$sTipo = "C";
				} else {
					$sTipo = "T";
				}
				echo $this->Form->hidden('tipo',array('value' => $sTipo));
			?>
		</fieldset>
	</div>

	<div class="box-footer">

		<?php echo $this->Form->button('<i class="fa fa-save"></i>&nbsp;Guardar',
				array('type' => 'submit','class'=>'btn btn-success btn-flat pull-left','escape'=>false)); ?>
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cerrar',
			array('action' => 'index',$this->Session->read('CursoActual')),
			array('class' => 'btn bg-maroon btn-flat pull-right','escape' => false)); 
		?>

	</div>
	
	<?php echo $this->Form->end();?>


</div>

<?php echo $this->Html->script('site/indicadores'); ?>
