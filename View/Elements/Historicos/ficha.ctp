<div class="box no-shadow no-border no-bg">
    <table>
        <tr>
            <td class="pad"><strong>Estudiante</strong></td>
            <td>
                <?php echo $this->Html->link('Datos',
                    array('action' => 'view',$estudiante['Estudiante']['id']),
                    array('class' => 'btn btn-primary btn-sm menuh','role' => 'button')); 
                ?>
                <?php echo $this->Html->link('Histórico',
                    array('action' => 'historico',$estudiante['Estudiante']['id']),
                    array('class' => 'btn bg-olive btn-sm menuh','title' => 'Histórico de Notas','role' => 'button')); 
                ?>
                <?php echo $this->Html->link('Notas de Lapso',
                    array('action' => 'historico',$estudiante['Estudiante']['id']),
                    array('class' => 'btn bg-navy btn-sm menuh','title' => 'Notas de Lapso','role' => 'button')); 
                ?>
                <?php echo $this->Html->link('Programas',
                    array('action' => 'programas',$estudiante['Estudiante']['id']),
                    array('class' => 'btn bg-maroon btn-sm menuh','title' => 'Notas de Lapso','role' => 'button')); 
                ?>
            </td>
        </tr>
    </table>
</div>

<div class="box box-primary">

    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-eye"></i>&nbsp;Datos del Estudiante</h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<?php echo $this->Html->link('<i class="fa fa-sign-out"></i>',
				array('controller' => 'datos','action' => 'index'),
				array('class' => 'btn btn-box-tool', 'title' => 'cerrar', 'escape' => false));
			?>
        </div>
    </div>

    <div class="box-body no-padding">

        <table class="table table-bordered table-condensed text-center">

            <tr>
                <th class="bg-gray">Expediente</th>
                <th class="bg-gray">Documento Identidad</th>
                <th width="30%" class="bg-gray">Nombre</th>
                <th rowspan="4" style="width:95px" class="avatar no-padding">
                <?php echo $this->Html->image('Site/avatar_generico.png',array('class'=>'avatar img-responsive img-lazy', 'alt'=> 'Foto')) ?></th>
            </tr>
            <tr>
                <td><?php echo $this->Decorate->FNE($estudiante['Estudiante']['expediente']);?></td>
                <td><?php echo $this->Decorate->FNC($estudiante['Estudiante']['cedula']);?></td>
                <td><?php echo $estudiante['Estudiante']['name'];?></td>
            </tr>
            <tr>
                <th class="bg-gray">Usuario</th>
                <th class="bg-gray">Correo Electr&oacute;nico</th>
                <th class="bg-gray">Tel&eacute;fono</th>
            </tr>
            <tr>
                <td><?php echo $estudiante['Usuario']['username'];?></td>
                <td><?php echo $estudiante['Estudiante']['email'];?></td>
                <td><?php echo $estudiante['Estudiante']['telefonos'];?></td>
            </tr>

        </table>

    </div>

</div>
