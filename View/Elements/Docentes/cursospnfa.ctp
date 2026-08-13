<div class="box box-default box-solid">

<div class="box-header with-border">
    <h3 class="box-title"><i class="fa fa-book"></i>&nbsp;P.N.F.A</h3>
</div>

<div class="box-body table-responsive">

    <table class="table table-condensed">

        <thead>
            <tr>
                <th><strong>Asignaci&oacute;n</strong></th>
                <th><strong>Per&iacute;odo</strong></th>
                <th><strong>Asignatura</strong></th>
                <th><strong>Nombre de la Asignatura</strong></th>
                <th class="text-center"><strong>Cr&eacute;ditos</strong></th>
                <th class="text-center"><strong>Secci&oacute;n</strong></th>
            </tr>
        </thead>

        <tbody>
            <?php foreach($aCursosPostgrado as $aCurso) : ?>
                <tr>
                    <td><?php echo h($aCurso['PostgradoCurso']['id']);?></td>
                    <td><?php echo h($aCurso['PostgradoPeriodo']['codigo']);?></td>
                    <td><?php echo $aCurso['PostgradoAsignatura']['codigo'];?></td>
                    <td><?php echo $aCurso['PostgradoAsignatura']['nombre'];?></td>
                    <td class="text-center">
                        <?php echo $aCurso['PostgradoAsignatura']['creditos'];?>
                    </td>
                    <td class="text-center">
                        <?php echo $this->Html->link($aCurso['PostgradoCurso']['seccion'],
                            array('action' => 'listadeclase',$aDocente['Docente']['id'],$aCurso['PostgradoCurso']['id']),
                            array('class' => 'btn btn-default btn-xs'));
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>

    </table>

</div>

<div class="box-footer"></div>

</div>