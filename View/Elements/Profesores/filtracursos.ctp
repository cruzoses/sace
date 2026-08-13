<div class="content">

    <div class="box box-warning box-solid">

        <div class="box-header with-border">
            <h3 class="box-title"><i class='fa fa-search'></i>&nbsp;<?= $aDocente['Docente']['full'] ?></h3>
        </div>

        <?php
            echo $this->Form->create(false,array(
                'type' => 'GET',
                'url' => array('action' => 'asignaciones'),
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
                    echo $this->Form->input('DocenteId',array('label' => 'Docente Id',
                        'type' => 'text', 'value' => $DocenteId, 'readonly' => true)
                    );
                    echo $this->Form->input('PeriodoId',array(
                        'label' => 'Período', 'type' => 'select', 'options' => $aPeriodos,
                        'style' => 'width: 100%','class' => 'form-control select2', 'empty' => ' ')
                    );
                    echo $this->Form->input('ProgramaId',array(
                        'label' => 'Programa', 'type' => 'select', 'options' => $aProgramas,
                        'style' => 'width: 100%','class' => 'form-control select2', 'empty' => ' ')
                    );
                    echo $this->Form->input('AsignacionId',array('label' => 'No de Asignación',
                        'type' => 'text', 'placeholder' => 'Número de Asignación' )
                    );
                ?>
            </fieldset>
        </div>

        <div class="box-footer text-center">
            <?php 
                echo $this->Form->button('<i class="fa fa-search"></i>&nbsp;Buscar',array(
                    'type' => 'submit','class' => 'btn btn-success btn-sm','escape' => false)); 
            ?>
            <?php 
                echo $this->Form->button('<i class="fa fa-eraser"></i>&nbsp;Limpiar',array(
                    'type' => 'reset','class' => 'btn btn-danger btn-sm','escape' => false)); 
            ?>
        </div>        

        <?php echo  $this->Form->end(); ?>

    </div>

</div>
