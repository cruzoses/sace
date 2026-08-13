<div class="content">

    <div class="box box-warning box-solid">
        <div class="box-header with-border">
            <h2 class="box-title"><i class='fa fa-user'></i>&nbsp;Buscar Usuario</h2>
            <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" id="closeForm">
                    <i class="fa fa-close"></i>
                </button>
            </div>
        </div>
        <?php
            echo $this->Form->create('Usuario',array(
                'url' => array('action' => 'index'),
                'inputDefaults' => array(
                    'div' => array('class' => 'form-group'),
                    'label' => array('class' => 'col col-md-2 control-label'),
                    'wrapInput' => 'col col-md-10',
                    'class' => 'form-control',
                    'required' => false,
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa-hand-o-right"></i></span>',
                    'afterInput'  => '</div>'
                ),
                'class' => 'form-horizontal',
                'role'  => 'form',
                'id'    => 'buscador'
            ));
        ?>

        <div class="box-body">
            <fieldset>
                <?php
                    echo $this->Form->input('id',array(
                        'label' => 'No. de ID', 'type' => 'text', 'class' => 'form-control numerico')
                    );
                    echo $this->Form->input('cedula',array(
                        'label' => 'Cédula', 'type' => 'text', 'class' => 'form-control numerico')
                    );
                    echo $this->Form->input('nombres',array('class' => 'form-control isUpper','autocomplete' => false));
                    echo $this->Form->input('apellidos',array('class' => 'form-control isUpper','autocomplete' => false));
                    echo $this->Form->input('sexo',array(
                        'label' => 'Sexo','type' => 'select', 
                        'options' => Configure::read('aGeneros'),'empty' => 'Seleccione',
                        'style' => 'width: 100%',
                        'class' => 'form-control select2')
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

</div>
