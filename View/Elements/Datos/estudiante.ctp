<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-eye"></i>&nbsp;Datos del Estudiante</h3>
        <div class="box-tools pull-right">
			<?php echo $this->Html->link('<i class="fa fa-sign-out"></i>',
				array('controller' => 'datos','action' => 'view',$estudiante['Estudiante']['id']),
				array('class' => 'btn btn-box-tool', 'title' => 'cerrar', 'escape' => false));
			?>
        </div>
    </div>
    <div class="box-body no-padding">
        <table class="table table-bordered table-condensed text-center">
            <tr>
                <th class="bg-gray">Expediente</th>
                <th class="bg-gray">Documento Identidad</th>
                <th class="bg-gray">Nombre</th>
            </tr>
            <tr>
                <td>
                    <?php echo $this->Decorate->FNE($estudiante['Estudiante']['expediente']);?>
                </td>
                <td><?php echo $this->Decorate->FNC($estudiante['Estudiante']['cedula']);?></td>
                <td><?php echo $estudiante['Estudiante']['name'];?></td>
            </tr>
        </table>
    </div>
    <div class="box-footer">
        <div id="resultado" class="oculto">
            <?php echo $this->Html->image('Site/loading.gif');?>
        </div>
    </div>
</div>

