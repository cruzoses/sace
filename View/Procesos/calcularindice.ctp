<div class="box box-warning box-solid">
    <div class="box-header">
        <h3 class="box-title"><i class="fa fa-calculator"></i>&nbsp;Calcular Indice Académico</h3>
        <div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" id="goBack" title="Cerrar">
				<i class="fa fa-sign-out"></i>
			</button>
        </div>
    </div>
	<?php echo $this->Form->create(false, array(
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
				echo $this->Form->input('sede_id',array('label' => 'Sede', 'type' => 'select',
					'options' => $aSedes, 'empty' => '',
					'class' => 'form-control select2', 'required' => 'required',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('carrera_id',array('label' => 'Carrera', 'type' => 'select',
					'options' => $aCarreras, 'empty' => '', 'class' => 'form-control select2', 
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);				
				echo $this->Form->input('programa_id',array('label' => 'Programa', 'type' => 'select',
					'options' => $aProgramas, 'empty' => '', 'class' => 'form-control select2', 
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
            ?>
        </fieldset>
		<div class="text-center oculto" id="procesando">
			<?php echo $this->Html->image('Site/load.gif')?>
		</div>		
    </div>
    <div class="box-footer">
	<?php echo $this->Form->button('<i class="fa fa-cog"></i>&nbsp;Procesar',array(
			'onclick' => 'ProcesarIndices();return false;',
			'class'=>'btn btn-success btn-flat pull-left','escape'=>false)
		); 
		#array('type' => 'submit','class'=>'btn btn-success btn-flat pull-left','escape'=>false)); 
		?>
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cerrar',
			array('controller' => 'pages', 'action' => 'display'),
			array('class' => 'btn bg-maroon btn-flat pull-right','escape' => false)); 
		?>
    </div>
    <?php echo $this->Form->end();?>
</div>

<script type="text/javascript">
	$('#modulo').text('Históricos');
	function ProcesarIndices() {
		if ( $('sede_id').val() == "") {
			showMessage('Seleccione al menos una sede');
			return false;
		}
		$('#procesando').show();
		$('#calcularindiceForm').submit();
	}
</script>
