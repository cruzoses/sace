<div class="box box-default box-solid">
    <div class="box-header with-border">
        <h3 class="box-title">Cursos Asignados</h3>
    </div>
    <div class="box-body table-responsive no-padding">
        <table class="table table-condensed">
            <thead>
                <tr>
                    <th class="text-center"><b>C&oacute;digo</b></th>
                    <th class="text-center"><b>Nombre</b></th>
                    <th class="text-center"><b>Secci&oacute;n</b></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($aCursos as $curso) : ?>
                    <tr>
                        <td><?php echo $curso['Asignatura']['codigo'];?></td>
                        <td><?php echo $curso['Asignatura']['nombre'];?></td>
                        <td class="text-center">
                            <?php echo $this->Html->link($curso['Curso']['seccion'],'#',array('class' => 'btn btn-default btn-xs'));?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="box-footer"></div>
</div>