<?php echo $this->element('Datos/ficha',array('estudiante' => $estudiante, 'showOptions' => true)); ?>
<div class="box box-primary">
    <div class="box-body table-responsive no-padding">
        <table class="table table-bordered table-condensed table-striped">
            <tr>
                <td class="table-sub-title" colspan="2">Datos Personales del Estudiante</td>
            </tr>
            <tr>
                <th class="bg-gray  text-center col-lg-3" style colspan="1">Dato</th>
                <th class="bg-gray  text-center" style colspan="1">Informaci&oacute;n</th>
            </tr>
            <tr>
                <td class=" text-left" style colspan="1">ID</td>
                <td class=" text-left" style colspan="1"><?php echo $estudiante['Estudiante']['id'];?></td>
            </tr>
            <tr>
                <td class=" text-left" style colspan="1">N&uacute;mero de Expediente</td>
                <td class=" text-left" style colspan="1">
                    <?php echo $this->Decorate->FNE($estudiante['Estudiante']['expediente']);?>
                </td>
            </tr>
            <tr>
                <td class=" text-left" style colspan="1">N&uacute;mero de C&eacute;dula </td>
                <td class=" text-left" style colspan="1">
                    <?php echo $this->Decorate->FNC($estudiante['Estudiante']['cedula']);?>
                </td>
            </tr>
            <tr>
                <td class=" text-left" style colspan="1">Apellidos</td>
                <td class=" text-left" style colspan="1"><?php echo $estudiante['Estudiante']['apellidos'];?></td>
            </tr>
            <tr>
                <td class=" text-left" style colspan="1">Nombres</td>
                <td class=" text-left" style colspan="1"><?php echo $estudiante['Estudiante']['nombres'];?></td>
            </tr>
            <tr>
                <td class=" text-left" style colspan="1">Sexo</td>
                <td class=" text-left" style colspan="1"><?php echo Configure::read('aGeneros')[$estudiante['Estudiante']['sexo']];?></td>
            </tr>
            <tr>
                <td class=" text-left" style colspan="1">Tel&eacute;fono</td>
                <td class=" text-left" style colspan="1"><?php echo $estudiante['Estudiante']['telefonos'];?></td>
            </tr>
            <tr>
                <td class=" text-left" style colspan="1">Correo Electr&oacute;nico</td>
                <td class=" text-left" style colspan="1"><?php echo $estudiante['Estudiante']['email'];?></td>
            </tr>
            <tr>
                <td class=" text-left" style colspan="1">Direcci&oacute;n</td>
                <td class=" text-left" style colspan="1"><?php echo $estudiante['Estudiante']['direccion'];?></td>
            </tr>
        </table>
    </div>
</div>
