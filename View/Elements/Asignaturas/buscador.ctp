<div class="content">

    <div class="box box-warning box-solid">

        <div class="box-header with-border">
            <h2 class="box-title"><i class='fa fa-search'></i>&nbsp;Buscar Asignatura</h2>
        </div>

        <?php
            echo $this->Form->create('Asignatura',array(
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
                        'label' => 'C&oacute;digo',
                        'class' => 'form-control isUpper')
                    );
                    echo $this->Form->input('nombre',array(
                        'class' => 'form-control isUpper','autocomplete' => false)
                    );
                    echo $this->Form->input('grupo_asignatura_id',array(
                        'label' => 'Grupo de Asignatura',
                        'type' => 'select', 'options' => $aGrupo, 'empty' => '',
                        'style' => 'width: 100%','class' => 'form-control select2',
                        'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-object-group"></i></span>',
                        'afterInput' => '</div>')
                    );
                    echo $this->Form->input('control',array(
                        'label' => 'No. de Control',
                        'class' => 'form-control numeric')
                    );                    
                    echo $this->Form->input('activa',array(
                        'label' => 'Condición','type' => 'select', 
                        'options' => $aEstatus,'empty' => 'Seleccione','style' => 'width: 100%',
                        'class' => 'form-control select2')
                    );
                ?>
            </fieldset>
        </div>

        <div class="box-footer text-center">
            <?php 
                echo $this->Form->button('<i class="fa fa-search"></i>&nbsp;Buscar',array(
                    'type' => 'submit', 'id' => 'btnSubmit',
                    'class' => 'btn btn-success btn-sm','escape' => false)); 
            ?>
            <?php 
                echo $this->Form->button('<i class="fa fa-eraser"></i>&nbsp;Limpiar',array(
                    'type' => 'button', 'id' => 'resetForm',
                    'class' => 'btn btn-danger btn-sm','escape' => false)); 
            ?>
        </div>        

        <?php echo  $this->Form->end(); ?>

    </div>

</div>
