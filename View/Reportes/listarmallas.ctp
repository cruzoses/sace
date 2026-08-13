<div class="box box-warning">
    <div class="box-header with-border">
		<h3 class="box-title">Listar Asignaturas X Programa</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
				<i class="fa fa-minus "></i>
            </button>
			<?php echo $this->Html->link('<i class="fa fa-close"></i>',
				Router::url('/'),
				array('class'=>'btn btn-box-tool','title'=>'Cerrar','escape'=>false));
			?>
        </div>
	</div>
    <div class="box-body">
        <?php echo $this->Form->create(false,array(
            'url' => array('controller' => 'reportes','action' => 'listarmallas'),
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
            'class' => 'form-horizontal', 'id' => 'MallaCurricular')); 
        ?>
        <fieldset>
            <?php
                echo $this->Form->input('programa_id',array(
                    'label'   => 'Seleccione el Programa',
                    'type'    => 'select','options' => $aProgramas,'empty' => '',
                    'class'   => 'form-control select2',                    
                    'required' => true
                ));
            ?>
        </fieldset>
        <div id="procesando" class="text-center oculto">
            <?php echo $this->Html->image('Site/load.gif');?>
        </div>        
	</div>
    <div class="box-footer">
        <?php echo $this->Form->button('<i class="fa fa-print"></i>&nbsp;Imprimir',
            array('id' => 'btn-print','type' => 'submit',
                'class' => 'btn bg-olive btn-flat pull-left','escape' => false)
            ); 
        ?>
        <?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cerrar', 
            array('controller' => 'pages', 'action' => 'index'),
            array('class' => 'btn bg-maroon btn-flat pull-right', 'escape' => false)); 
        ?>
        <?php $this->Form->end();?>
    </div>
</div>
