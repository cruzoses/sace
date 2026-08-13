<div class="box box-warning box-solid">

	<div class="box-header with-border">

	<h3 class="box-title"><i class="fa fa-calendar-check-o"></i>&nbsp;Modificar Per&iacute;odo</h3>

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

	<?php echo $this->Form->create('Periodo', array(
		'inputDefaults' => array(
			'div' => 'form-group',
			'label' => array(
				'class' => 'col col-sm-2 control-label'
			),
			'wrapInput' => 'col col-sm-10',
			'class' => 'form-control'
		),
		'class' => 'form-horizontal')); 
	?>

	<div class="box-body">

		<fieldset>

			<?php
				echo $this->Form->input('id');
				echo $this->Form->input('codigo',array(
					'label' => 'Código',
					'class' => 'form-control isUpper',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-barcode"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('nombre',array(
					'class' => 'form-control isUpper',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-bookmark"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('lapso',array(
					'type' => 'text','label' => 'Año','class' => 'form-control numerico yearList',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-calendar"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('nota_minima',array(
					'type' => 'text','class' => 'form-control numerico',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-edit"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('inicio',array(
					'label' => 'Fecha de Inicio','type' => 'text', 'class' => 'form-control calendario',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-calendar"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('cierre',array(
					'label' => 'Fecha de Cierre','type' => 'text', 'class' => 'form-control calendario',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-calendar"></i></span>',
					'afterInput' => '</div>')
				);				
				echo $this->Form->input('califica',array(
					'type' => 'select', 'options' => $aCalifica, 'empty' => 'Seleccione',
					'label' => 'Carga Nota',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-edit"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('activo',array(
					'type' => 'checkbox',
					'wrapInput' => 'col col-sm-11 col-sm-offset-1',
					'label' => 'Activo', 'div' => false,
					'class' => false, 'checked' => 'checked')
				);
			?>

		</fieldset>

	</div>

	<div class="box-footer">

		<?php 
			echo $this->Form->button('<i class="fa fa-save"></i>&nbsp;Guardar',
				array('type' => 'submit','class'=>'btn btn-success btn-flat pull-left','escape'=>false)); 
		?>
		<?php 
			echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cancelar',
				array('action' => 'index'),
				array('class' => 'btn bg-maroon btn-flat pull-right','escape' => false)); 
		?>
	</div>

	<?php echo $this->Form->end();?>

</div>
