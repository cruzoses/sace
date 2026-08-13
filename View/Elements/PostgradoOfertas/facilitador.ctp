<div class="box box-default">

    <div class="box-header with-border">
        <h3 class="box-title">
            <i class="fa fa-cog"></i>&nbsp;<strong>P.N.F.A&nbsp;<?php echo $aOferta['Postgrado']['nombre']?></strong>
        </h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<?php echo $this->Html->link('<i class="fa fa-sign-out"></i>',
				array('controller' => 'postgrado_ofertas', 'action' => 'view', $aOferta['PostgradoOferta']['id']),
				array('class' => 'btn btn-box-tool', 'title' => 'cerrar', 'escape' => false));
			?>
        </div>
    </div>

    <div class="box-body table-responsive">

        <table class="table table-bordered table-condensed">
            <tr>
                <th class="bg-gray text-center">C&oacute;digo</th>
                <th class="bg-gray text-center">Cr&eacute;ditos</th>
                <th class="bg-gray text-center">Asignatura</th>
                <th class="bg-gray text-center">Secci&oacute;n</th>
            </tr>
            <tr>
                <td class="text-center"><?php echo $aInfoCurso['PostgradoAsignatura']['codigo'];?></td>
                <td class="text-center"><?php echo $aInfoCurso['PostgradoAsignatura']['creditos'];?></td>
                <td class="text-center"><?php echo $aInfoCurso['PostgradoAsignatura']['nombre'];?></td>
                <td class="text-center"><?php echo $aInfoCurso['PostgradoCurso']['seccion'];?></td>
            </tr>
            <tr>
                <th class="bg-gray text-left" colspan="4">Profesor</th>
            </tr>
            <tr>
                <td class="text-left" colspan="4">
                    <?php echo $this->Decorate->FNC($aInfoCurso['Docente']['cedula']).": ".
                        $aInfoCurso['Docente']['nombres'].' '.$aInfoCurso['Docente']['apellidos'];
                    ?>
                </td>
            </tr>
        </table>

    </div>

</div>