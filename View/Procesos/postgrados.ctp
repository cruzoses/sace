<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title"><i class="fa fa-calendar"></i>&nbsp;Crear Postgrado Hist&oacute;rico </h3>

		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<button type="button" class="btn btn-box-tool" id="goBack" title="Cerrar">
				<i class="fa fa-sign-out"></i>
			</button>
        </div>

	</div>

	<?php echo $this->Form->create('Proceso',array(
		'url' => array('controller' => 'procesos', 'action' => 'postHistorico'),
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
				echo $this->Form->input('postgrado_id',array(
					'label' => 'Seleccione el Postgrado',
					'type' => 'select', 'options' => $aPostgrados, 'empty' => '',
					'class' => 'form-control select2', 'required' => 'required',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('periodo_id',array(
					'label' => 'Período a Procesar',
					'type' => 'select', 'options' => $aPeriodos, 'empty' => '',
					'class' => 'form-control select2', 'required' => 'required',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-calendar-o"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('trayecto_id',array(
					'label' => 'Indique el Trayecto',
					'type' => 'select', 'options' => $aTrayectos, 'empty' => '',
					'class' => 'form-control select2', 'required' => 'required',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
			?>
		</fieldset>
	</div>

	<div class="box-footer">
		<?php echo $this->Form->button('<i class="fa fa-cog"></i>&nbsp;Procesar',
			array('type' => 'submit','class'=>'btn btn-success btn-flat pull-left','escape'=>false)); 
		?>
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cancelar',
			array('controller' => 'procesos','action' => 'index'),
			array('class' => 'btn bg-maroon btn-flat pull-right','escape' => false)); 
		?>			
	</div>

	<?php echo $this->Form->end();?>

</div>

<script type="text/javascript">
	$('#modulo').text('Históricos');
</script>
