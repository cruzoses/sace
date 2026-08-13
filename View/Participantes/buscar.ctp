<div class="box box-warning box-solid">

    <div class="box-header with-border">
        <h3 class="box-title"><i class='fa fa-search'></i>&nbsp;Buscar Participante</h3>
		<div class="box-tools pull-right">

			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>

			<?php echo $this->Html->link('<i class="fa fa-close"></i>',
				Router::url('/'),
				array('class'=>'btn btn-box-tool','title'=>'cerrar','escape'=>false));
			?>

		</div>
    </div>

    <div class="box-body">
        <?php echo $this->Form->create('Participante',array(
            'url' => array('action' => 'buscar'),
            'inputDefaults' => array(
                'div' => array('class' => 'form-group'),
                'label' => array('class' => 'col col-md-2 control-label'),
                'wrapInput' => 'col col-md-10',
                'class' => 'form-control',
                'required' => false,
                'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa-hand-o-right"></i></span>',
                'afterInput'  => '</div>'
            ),
            'class' => 'form-horizontal'));
        ?>
        <fieldset>
            <?php
                echo $this->Form->input('expediente',array(
                    'label' => 'No. de Expediente', 'type' => 'text', 'class' => 'form-control numerico')
                );
                echo $this->Form->input('cedula',array(
                    'label' => 'No. de Cédula', 'type' => 'text', 
                    'class' => 'form-control numerico', 'autocomplete' => true)
                );
                echo $this->Form->input('nombres',array(
                    'class' => 'form-control isUpper','autocomplete' => true)
                );
                echo $this->Form->input('apellidos',array(
                    'class' => 'form-control isUpper','autocomplete' => true)
                );
            ?>
        </fieldset>            
    </div>
    <div class="box-footer text-center">
        <?php echo $this->Form->button('<i class="fa fa-search"></i>&nbsp;Buscar',
            array('type' => 'submit','class' => 'btn btn-success btn-sm','escape' => false)); 
        ?>
        <?php echo $this->Form->button('<i class="fa fa-eraser"></i>&nbsp;Limpiar',
            array('type' => 'button', 'id' => 'resetForm', 'class' => 'btn btn-danger btn-sm','escape' => false));
        ?>
    </div>        

    <?php echo  $this->Form->end(); ?>

</div>
