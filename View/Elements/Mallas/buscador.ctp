<div class="content">

    <div class="box box-info box-solid">

        <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-book"></i>&nbsp;Buscar Malla Curricular</h3>
        </div>

        <?php echo $this->Form->create('AsignaturaPrograma',array(
            'inputDefaults' => array(
                'div' => 'form-group',
                'label' => array('class' => 'col col-md-2 control-label'),
                'wrapInput' => 'col col-md-10',
                'class' => 'form-control'
            ),
            'class' => 'form-horizontal',
                'form'  => 'role',
                'id'    => 'buscador'));
        ?>

        <div class="box-body">

            <fieldset>
                <?php 
                    echo  $this->Form->input('programa_id',array(
                        'type' => 'select','options' => $programas,'empty' => '',
                        'class' => 'form-control select2','required' => false,'style' => 'width: 100%' )
                    );
                    echo $this->Form->input('trayecto_id',array(
                        'type'  => 'select','options' => $trayectos,'empty' => '',
                        'class' => 'form-control select2','required' => false, 'style' => 'width: 100%' )
                    );
                    echo  $this->Form->input('asignatura_id',array(
                        'type' => 'select','options' => $asignaturas,'empty' => '',
                        'class' => 'form-control select2','required' => false,'style' => 'width: 100%')
                    );
                    echo  $this->Form->input('grupo_asignatura_id',array(
                        'type' => 'select','options' => $grupos,'empty' => '',
                        'class' => 'form-control select2','required' => false,'style' => 'width: 100%' )
                    );
                ?>
                </fieldset>
        </div>

        <div class="box-footer text-center">
            <?php echo $this->Form->button('<i class="fa fa-search"></i> Buscar',array(
                'type' => 'submit',
                'class' => 'btn btn-success btn-sm','escape' => false));
            ?>
            <?php echo $this->Form->button('<i class="fa fa-eraser"></i> Limpiar',array(
                'type' => 'reset',
                'class' => 'btn btn-danger btn-sm','escape' => false));
            ?>
        </div>
        
        <?php echo  $this->Form->end(); ?>

    </div>

</div>
