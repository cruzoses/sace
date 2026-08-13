<?php //echo $this->element('Datos/estudiante',array('estudiante' => $aEstudiante)); ?>
<div class="box box-default">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-book"></i>&nbsp;Constancia de Estudio</h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<?php echo $this->Html->link('<i class="fa fa-sign-out"></i>',
				array('controller' => 'datos','action' => 'view',$nIdEstudiante),
				array('class' => 'btn btn-box-tool', 'title' => 'cerrar', 'escape' => false));
			?>
        </div>
    </div>
    <div class="box-body">
        <table class="table table-bordered table-condensed text-center">
            <tr>
                <th class="bg-gray">Expediente</th>
                <th class="bg-gray">Documento Identidad</th>
                <th class="bg-gray">Nombre</th>
            </tr>
            <tr>
                <td>
                    <?php echo $this->Decorate->FNE($aEstudiante['Estudiante']['expediente']);?>
                </td>
                <td><?php echo $this->Decorate->FNC($aEstudiante['Estudiante']['cedula']);?></td>
                <td><?php echo $aEstudiante['Estudiante']['name'];?></td>
            </tr>
        </table>        
        <?php echo $this->Form->create(false,array(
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
            'class' => 'form-horizontal'));
        ?>
        <fieldset>
            <?php
                echo $this->Form->input('programa',array(
                    'label' => 'Programa',
                    'type' => 'text', 'value' => $aProgramas['Programa']['nombre'], 
                    'required' => 'required', 'readonly' => true,
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
                    'afterInput' => '</div>')
                );
                echo $this->Form->input('trayecto_id',array(
                    'label' => 'Trayecto',
                    'type' => 'select', 'options' => $aTrayectos, 'empty' => '',
                    'class' => 'form-control select2', 'required' => 'required',
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
                    'afterInput' => '</div>')
                );
                echo $this->Form->input('periodo_id',array(
                    'label' => 'Período',
                    'type' => 'select', 'options' => $aPeriodos, 'empty' => '',
                    'class' => 'form-control select2', 'required' => 'required',
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
                    'afterInput' => '</div>')
                );                
                echo $this->Form->hidden('nIdEstudiante',array('value' => $nIdEstudiante));
                echo $this->Form->hidden('nIdPrograma',array('value' => $nIdPrograma));
            ?>
        </fieldset>
    </div>
    <div class="box-footer">
        <?php echo $this->Form->button('<i class="fa fa-print"></i>&nbsp;Imprimir',
			array('type' => 'submit','class'=>'btn btn-success btn-flat pull-left','escape'=>false)); 
		?>
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cerrar',
			array('controller' => 'datos','action' => 'view',$nIdEstudiante),
			array('class' => 'btn bg-maroon btn-flat pull-right','escape' => false)); 
		?>
        <?php echo $this->Form->end();?>
    </div>
</div>