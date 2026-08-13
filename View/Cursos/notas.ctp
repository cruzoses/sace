<div class="box bon-info">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-child"></i>&nbsp;Participantes</h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
        </div>
    </div>
    <div class="box-body">        
        <table class="table table-bordered table-hover table-condensed">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>C&eacute;dula</th>
                    <th>Nombres Y Apelidos</th>
                    <th>Calificaci&oacute;n</th>
                    <th>Responsable</th>
                    <th>Opci&oacute;n</th>
                </tr>
            </thead>
            <tbody>
                <?php $nFila = 1 ?>
                <?php foreach ($aNotas as $nota): ?>
                    <tr>
                        <td><?php echo $nFila; ?></td>
                        <td><?php echo $this->Decorate->FNC($nota['Estudiante']['cedula']) ?></td>
                        <td><?php echo h($nota['Estudiante']['name']); ?></td>
                        <td>
                            <?php echo h($nota['EstudianteNota']['calificacion']); ?>
                        </td>
                        <td>
                            <?php echo h($nota['EstudianteNota']['responsable']); ?>
                        </td>
                        <td>
                            <?php echo $this->Html->link('<i class="fa fa-trash"></i>', '#', 
                                array(
                                    'class' => 'btn btn-danger btn-xs borranota', 
                                    'data-id' => $nota['EstudianteNota']['id'], 
                                    'title' => 'Eliminar Nota', 
                                    'escape' => false
                                ));
                            ?>
                        </td>
                    </tr>
                    <?php $nFila++; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="box-footer"></div>
</div>
