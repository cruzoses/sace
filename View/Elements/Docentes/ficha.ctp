<div class="box box-primary">

    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-eye"></i>&nbsp;Datos del Docente</h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<?php echo $this->Html->link('<i class="fa fa-sign-out"></i>',
				'/',
				array('class' => 'btn btn-box-tool', 'title' => 'cerrar', 'escape' => false));
			?>
        </div>
    </div>

    <div class="box-body no-padding">

        <table class="table table-bordered table-condensed text-center">
            <tr>
                <th class="bg-gray">C&eacute;dula</th>
                <th class="bg-gray" colspan="2">Nombres Y Apellidos</th>
                <th rowspan="4" style="width:95px" class="avatar no-padding">
                    <?php echo $this->Html->image('Site/usuario.jpg',array('class'=>'avatar img-responsive img-lazy', 'alt'=> 'Foto')) ?>
                </th>
            </tr>
            <tr>
                <td>
                    <?php echo $this->Html->link($this->Decorate->FNC($aDocente['Docente']['cedula']),
                        array('controller' => 'Docentes','action' => 'view',$aDocente['Docente']['id']),
                        array('class' => 'btn btn-default btn-xs','title' => 'Datos del Docente')); 
                    ?>
                </td>
                <td colspan="2">
                    <?php echo $aDocente['Docente']['nombres'].' '.$aDocente['Docente']['apellidos'];?>
                </td>
            </tr>
            <tr>
                <th class="bg-gray">Usuario</th>
                <th class="bg-gray">Correo Electr&oacute;nico</th>
                <th class="bg-gray">Tel&eacute;fono</th>
            </tr>
            <tr>
                <td><?php echo $aDocente['Usuario']['username'];?></td>
                <td><?php echo $aDocente['Docente']['email'];?></td>
                <td><?php echo $aDocente['Docente']['telefonos'];?></td>
            </tr>

        </table>

    </div>

    <div class="box-footer">

        <div id="resultado" class="oculto">
            <?php echo $this->Html->image('Site/loading.gif');?>
        </div>

    </div>

</div>
