<div class="box box-warning box-solid">

    <div class="box-header with-border">
        <h3 class="box-title"><i class='fa fa-search'></i>&nbsp;Buscar Docente</h3>
		<div class="box-tools pull-right">
			<?php echo $this->Html->link('<i class="fa fa-file"></i>',
				array('controller' => 'docentes','action' => 'add'),
				array('class' => 'btn btn-box-tool','title' => 'Nuevo','escape' => false));
			?>
			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<button type="button" class="btn btn-box-tool" id="goBack" title="Cerrar">
				<i class="fa fa-sign-out"></i>
			</button>
        </div>        
    </div>

    <?php
        echo $this->Form->create('Docente',array(
            'url' => array('action' => 'index'),
            'inputDefaults' => array(
                'div' => array('class' => 'form-group'),
                'label' => array('class' => 'col col-md-2 control-label'),
                'wrapInput' => 'col col-md-10',
                'class' => 'form-control',
                'required' => false,
                'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa-hand-o-right"></i></span>',                    'afterInput'  => '</div>'
            ),
            'class' => 'form-horizontal',
            'role'  => 'form',
            'id'    => 'buscador'));
    ?>

    <div class="box-body">

        <fieldset>

            <?php
                echo $this->Form->input('cedula',array(
                    'label' => 'No. de Cédula', 'type' => 'text', 'class' => 'form-control numerico')
                );
                echo $this->Form->input('nombres',array(
                    'class' => 'form-control isUpper','autocomplete' => false)
                );
                echo $this->Form->input('apellidos',array(
                    'class' => 'form-control isUpper','autocomplete' => false)
                );
                echo $this->Form->input('id',array('label' => 'No. Registro', 'type' => 'text',
                    'class' => 'form-control numerico','autocomplete' => false)
                );
            ?>

        </fieldset>

    </div>

    <div class="box-footer text-center">
        <?php 
            echo $this->Form->button('<i class="fa fa-search"></i>&nbsp;Buscar',array(
                'type' => 'submit',
                'class' => 'btn btn-success btn-sm','escape' => false)); 
        ?>
        <?php 
            echo $this->Form->button('<i class="fa fa-eraser"></i>&nbsp;Limpiar',array(
                'type' => 'reset',
                'class' => 'btn btn-danger btn-sm','escape' => false)); 
        ?>
    </div>        

    <?php echo  $this->Form->end(); ?>

</div>

