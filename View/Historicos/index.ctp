<div class="box box-warning box-solid">

	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-calendar"></i>&nbsp;Crear Hist&oacute;rico</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" id="goBack" title="Cerrar">
				<i class="fa fa-sign-out"></i>
			</button>
        </div>
	</div>

	<?php echo $this->Form->create('Historico',array(
		'url' => array('controller' => 'historicos', 'action' => 'index'),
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
				echo $this->Form->input('periodo_id',array(
					'label' => 'Período Académico',
					'type' => 'select', 'options' => $aPeriodos, 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-calendar"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('sede_id',array(
					'label' => 'Sede',
					'type' => 'select', 'options' => $aSedes, 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-home"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('programa_id',array(
					'label' => 'Programa',
					'type' => 'select', 'options' => $aProgramas, 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-cog"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('trayecto_id',array(
					'label' => 'Trayecto',
					'type' => 'select', 'options' => $aTrayectos, 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-tree"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('frecuencia',array(
					'label' => 'Tipo de Período',
					'type' => 'select', 'options' => Configure::read('aFrecuencia'), 'empty' => '',
					'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-random"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('estudiante',array(
					'label' => 'Estudinte ID',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-bars"></i></span>',
					'afterInput' => '</div>')
				);
			?>
		</fieldset>
		<div class="text-center oculto" id="procesando">
			<?php echo $this->Html->image('Site/load.gif')?>
		</div>
	</div>

	<div class="box-footer">
		<!--
		<?php echo $this->Form->button('<i class="fa fa-cogs"></i>&nbsp;Procesar',array(			
			'type' => 'submit','class'=>'btn btn-success btn-flat pull-left','escape'=>false)); 
			#array('type' => 'submit','class'=>'btn btn-success btn-flat pull-left','escape'=>false)); 
		?>&nbsp;
		-->
		<?php echo $this->Form->button('<i class="fa fa-cog"></i>&nbsp;Procesar',array(
			'onclick' => 'ProcesarHistorico();return false;',
			'class'=>'btn btn-success btn-flat pull-left','escape'=>false)
		); 
		#array('type' => 'submit','class'=>'btn btn-success btn-flat pull-left','escape'=>false)); 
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
	function ProcesarHistorico() {
		if ( $('#HistoricoPeriodoId').val() == "") {
			showMessage('Seleccione al menos un periodo');
			return false;
		}
		$('#procesando').show();
		$('#HistoricoIndexForm').submit();
	}
</script>
