<div class="content">

    <div class="box box-warning box-solid">

        <div class="box-header with-border">
            <h2 class="box-title"><i class='fa fa-search'></i>&nbsp;Buscar Per&iacute;odo</h2>
        </div>

        <?php
            echo $this->Form->create('Periodo',array(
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
                    echo $this->Form->input('codigo',array(
                        'label' => 'Código', 'class' => 'form-control isUpper')
                    );
                    echo $this->Form->input('nombre',array(
                        'label' => 'Nombre', 'class' => 'form-control isUpper',
                        'autocomplete' => false)
                    );
                    echo $this->Form->input('lapso',array('type' => 'text',array('autocomplete' => false)));
                    echo $this->Form->input('activo',array(
                        'label' => 'Estatus','type' => 'select', 
                        'options' => $aEstatus,'empty' => 'Seleccione',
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
