<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-info"></i>&nbsp;Datos del Participante</h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<?php echo $this->Html->link('<i class="fa fa-sign-out"></i>',
				array('controller' => 'participantes','action' => 'buscar'),
				array('class' => 'btn btn-box-tool', 'title' => 'cerrar', 'escape' => false));
			?>
        </div>
    </div>
    <div class="box-body no-padding">
        <table class="table table-bordered table-condensed text-center">
            <tr>
                <th class="bg-gray">Expediente</th>
                <th class="bg-gray">Documento Identidad</th>
                <th width="30%" class="bg-gray">Apellidos Y Nombres</th>
                <th rowspan="4" style="width:95px" class="avatar no-padding">
                    <?php echo $this->Html->image('Site/usuario.jpg',array('class'=>'avatar img-responsive img-lazy', 'alt'=> 'Foto')) ?>
                </th>
            </tr>
            <tr>
                <td>
                    <?php echo $this->Html->link($this->Decorate->FNE($participante['Participante']['expediente']),
                        array('controller' => 'participantes', 'action' => 'view',$participante['Participante']['id']),
                        array('class' => 'btn btn-default btn-xs'));
                    ?>
                </td>
                <td><?php echo $this->Decorate->FNC($participante['Participante']['cedula']);?></td>
                <td><?php echo $participante['Participante']['full'];?></td>
            </tr>
            <tr>
                <th class="bg-gray">Usuario</th>
                <th class="bg-gray">Correo Electr&oacute;nico</th>
                <th class="bg-gray">Tel&eacute;fono</th>
            </tr>
            <tr>
                <td><?php echo $participante['Usuario']['username'];?></td>
                <td><?php echo $participante['Participante']['email'];?></td>
                <td><?php echo $participante['Participante']['telefonos'];?></td>
            </tr>
        </table>
    </div>
    <div class="box-footer">
        <div id="resultado" class="oculto">
            <?php echo $this->Html->image('Site/loading.gif');?>
        </div>
    </div>
</div>

