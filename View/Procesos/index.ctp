<div class="box box-warning box-solid">
    <div class="box-header">
        <h3 class="box-title"><i class="fa fa-calendar-plus-o"></i>&nbsp;Generar Historicos</h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse">
                <i class="fa fa-minus"></i>
            </button>
			<button type="button" class="btn btn-box-tool" id="goBack" title="Cerrar">
				<i class="fa fa-sign-out"></i>
			</button>
        </div>
    </div>
	<?php echo $this->Form->create('Proceso', array(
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
				echo $this->Form->input('historial',array(
					'type' => 'select', 'options' => $aEstudios, 'empty' => '',
					'label' => 'Sistema de Estudio','class' => 'form-control select2', 'required' => 'required',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
            ?>
        </fieldset>
    </div>
    <div class="box-footer">
        <?php 
			echo $this->Form->button('<i class="fa fa-cog"></i>&nbsp;Procesar',
				array('type' => 'submit','class'=>'btn btn-success btn-flat pull-left','escape'=>false)
			); 
		?>
		<?php 
			echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cerrar',
				array('controller' => 'pages', 'action' => 'display'),
				array('class' => 'btn bg-maroon btn-flat pull-right','escape' => false)
			); 
		?>
    </div>
    <?php echo $this->Form->end();?>
</div>

<script type="text/javascript">
	$('#modulo').text('Históricos');
</script>
