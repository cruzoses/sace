<div class="content">

    <div class="box box-warning box-solid">

        <div class="box-header with-border">
            <h3 class="box-title"><i class='fa fa-search'></i>&nbsp;Buscar Graduando</h3>
        </div>

        <div class="box-body">
            <?php echo $this->Form->create('Graduando',array(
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
                    echo $this->Form->input('institucion',array(
                        'label' => 'Institución', 'type' => 'select', 'options' => $aInstituciones, 'empty' => '',
                        'class' => 'form-control select2','style' => 'width: 100%')
                    );
                    echo $this->Form->input('acto_id',array(
                        'label' => 'Promocion', 'type' => 'select', 'options' => $aPromocion, 'empty' => '',
                        'class' => 'form-control select2','style' => 'width: 100%')
                    );
                    echo $this->Form->input('estudiante_id',array(
                        'label' => 'No. de Cédula', 'type' => 'text', 
                        'class' => 'form-control numerico', 'placeholder' => 'Ingrese número de cédula')
                    );
                    echo $this->Form->input('carrera_id',array(
                        'label' => 'Carrera', 'type' => 'select', 'options' => $aCarreras, 'empty' => '',
                        'class' => 'form-control select2','style' => 'width: 100%')
                    );
                    echo $this->Form->input('programa_id',array(
                        'label' => 'Programa', 'type' => 'select', 'options' => $aProgramas, 'empty' => '',
                        'class' => 'form-control select2','style' => 'width: 100%')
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

</div>
