<div class="box box-warning box-solid">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-book"></i>&nbsp;Modificar Asignatura</h3>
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
	<?php echo $this->Form->create('Asignatura',array(
		'inputDefaults' => array(
			'wrapInput' => false,
			'format' => array('before', 'label', 'between', 'input', 'error', 'after'),
			'div' => array('class' => 'form-group'),
			'class' => 'form-control',
			'label' => array('class' => 'col col-md-2 control-label'),
			'between' => '<div class="col col-md-10">',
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
				echo $this->Form->input('creditos',array(
					'label' => 'Créditos', 'type' => 'text', 'class' => 'form-control isNumber',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-shield"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('costo',array(
					'type' => 'text',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-odnoklassniki"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('horas_teoricas',array(
					'label' => 'Horas Teóricas', 'type' => 'text', 
					'class' => 'form-control isNumber',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-clock-o"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('horas_practicas',array(
					'label' => 'Horas Practicas', 'type' => 'text', 
					'class' => 'form-control isNumber',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-clock-o"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('frecuencia',array(
					'label' => 'Frecuencia',
					'type' => 'select', 'options' => $aFrecuencia, 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-clock-o"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('tipo_nota',array(
					'label' => 'Tipo de Nota',
					'type' => 'select', 'options' => $aTipoNota, 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-commenting-o"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('grupo_asignatura_id',array(
					'label' => 'Grupo de Asignatura',
					'type' => 'select', 'options' => $grupoAsignaturas, 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-object-group"></i></span>',
					'afterInput' => '</div>')
				);	
				echo $this->Form->input('requisitos',array('rows' => '2'));
				echo $this->Form->input('convalidacion',array('rows' => '2'));
				echo $this->Form->input('activa',array(
					'wrapInput' => 'col col-md-10 col-md-offset-2',
					'class' => false)
				);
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
