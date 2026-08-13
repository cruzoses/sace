<div class="box box-default box-solid">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-print"></i>&nbsp;Reporte de Nuevos Ingresos</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<button type="button" class="btn btn-box-tool" id="goBack" title="Cerrar">
				<i class="fa fa-sign-out"></i>
			</button>
        </div>
    </div>
	<?php echo $this->Form->create(false,array(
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
                    'label' => 'Per&iacute;odo a Reportar',
                    'type' => 'select', 'options' => $aPeriodos, 'empty' => '',
                    'class' => 'form-control select2'
                ));
                echo $this->Form->input('programa_id',array(
                    'label' => 'P.N.F. a Consultar',
                    'type' => 'select', 'options' => $aProgramas, 'empty' => '',
                    'class' => 'form-control select2'
                ));
                echo $this->Form->input('sede_id',array(
                    'label' => 'Sede a Consultar',
                    'type' => 'select', 'options' => $aSedes, 'empty' => '',
                    'class' => 'form-control select2'
                ));
                echo $this->Form->input('desde',array('type' => 'text',
                    'class' => 'form-control calendario','placeholder' => 'dd-mm-yyyy')
                );
                echo $this->Form->input('hasta',array('type' => 'text',
                    'class' => 'form-control calendario','placeholder' => 'dd-mm-yyyy')
                );                
            ?>
        </fieldset>
    </div>
    <div class="box-footer">
        <?php echo $this->Form->button('<i class="fa fa-print"></i>&nbsp;Generar',
			array('type' => 'submit','class'=>'btn btn-success btn-flat pull-left','escape'=>false));
		?>
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cerrar',
			array('controller' => 'pages','action' => 'index'),
			array('class' => 'btn bg-maroon btn-flat pull-right','escape' => false)); 
		?>
    </div>
	<?php echo $this->Form->end() ?>
</div>