<div class="box box-info">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-book"></i>&nbsp;Notas de Lapto</h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>            
			<?php echo $this->Html->link('<i class="fa fa-sign-out"></i>',
				array('controller' => 'datos','action' => 'view',$aEstudiante['Estudiante']['id']),
				array('class' => 'btn btn-box-tool', 'title' => 'cerrar', 'escape' => false));
			?>
        </div>
    </div>
    <div class="box-body no-padding">
        <table class="table table-bordered table-condensed text-center">
            <tr>                
                <th class="bg-gray">Datos del Estudiante</th>
                <th class="bg-gray">Documento Identidad</th>
                <th class="bg-gray">Expediente</th>
            </tr>
            <tr>
                <td><?php echo $aEstudiante['Estudiante']['name'];?></td>
                <td><?php echo $this->Decorate->FNC($aEstudiante['Estudiante']['cedula']);?></td>
                <td>
                    <?php echo $this->Html->link($this->Decorate->FNE($aEstudiante['Estudiante']['expediente']),
                        array('controller' => 'datos', 'action' => 'view',$aEstudiante['Estudiante']['id']),
                        array('class' => 'btn btn-default btn-xs'));
                    ?>
                </td>                
            </tr>
        </table>
    </div>
    <div class="box-footer">
    </div>
</div>

