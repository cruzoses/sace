<div class="content">

    <div class="box box-warning box-solid">

        <div class="box-header with-border">
            <h2 class="box-title"><i class='fa fa-search'></i>&nbsp;Buscar Oferta</h2>
        </div>

        <?php
            echo $this->Form->create('Curso',array(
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
                    echo $this->Form->input('sede_id',array(
                        'type' => 'select', 'options' => $aSedes, 'empty' => '',
                        'class' => 'form-control select2','style' => 'width: 100%')
                    );
                    echo $this->Form->input('periodo_id',array(
                        'type' => 'select', 'options' => $aPeriodos, 'empty' => '',
                        'class' => 'form-control select2','style' => 'width: 100%')
                    );
                    echo $this->Form->input('carrera_id',array(
                        'type' => 'select', 'options' => $aCarreras, 'empty' => '',
                        'class' => 'form-control select2','style' => 'width: 100%')
                    );
                    echo $this->Form->input('programa_id',array(
                        'type' => 'select', 'options' => $aProgramas, 'empty' => '',
                        'class' => 'form-control select2','style' => 'width: 100%')
                    );
                    echo $this->Form->input('trayecto_id',array(
                        'type' => 'select', 'options' => $aTrayectos, 'empty' => '',
                        'class' => 'form-control select2','style' => 'width: 100%')
                    );
                    echo $this->Form->input('docente_id',array(
                        'type' => 'select', 'options' => $aDocentes, 'empty' => '',
                        'class' => 'form-control select2','style' => 'width: 100%')
                    );
                    echo $this->Form->input('docentes',array(
                        'label' => 'C&eacute;dula', 'autocomplete' => 'off')
                    );
                    echo $this->Form->input('asignatura_id',array('type' => 'text',
                        'label' => 'Asignatura')
                    );                    
                    echo $this->Form->input('seccion',array(
                        'label' => 'Secci&oacute;n', 'autocomplete' => 'off')
                    );                    
                    echo $this->Form->input('control',array(
                        'label' => 'No. Control', 'autocomplete' => 'off')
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
                    'type' => 'reset', 'id' => 'btnReset',
                    'class' => 'btn btn-danger btn-sm','escape' => false)); 
            ?>
        </div>        

        <?php echo  $this->Form->end(); ?>

    </div>

</div>
