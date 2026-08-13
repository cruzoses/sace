<?php if (!empty($planEvaluacion)): ?>
    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>Título</th>
                <th>Fecha</th>
                <th>Detalle</th>
                <th>Ponderación</th>
                <th>Escala</th>
                <th>Responsable</th>
                <?php if ($userActivo['rol_id'] == 1): ?>
                    <th class="text-center">Acciones</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php 
                $totalPonderacion = 0;
                foreach ($planEvaluacion as $contenido): 
                    $contenidoId = $contenido['ContenidoCurso']['id']; // Obtener el ID
                    $totalPonderacion += $contenido['ContenidoCurso']['ponderacion'];
            ?>
                <tr id="contenido-row-<?php echo $contenidoId; ?>"> <td><?php echo h($contenido['ContenidoCurso']['detalle']); ?></td>
                    <td><?php echo $this->Time->format('d/m/Y', $contenido['ContenidoCurso']['fecha']); ?></td>
                    <td><?php echo h($contenido['ContenidoCurso']['descripcion']); ?></td>
                    <td><?php echo $contenido['ContenidoCurso']['ponderacion'] . '%'; ?></td>
                    <td><?php echo Configure::read('aEscala')[$contenido['ContenidoCurso']['escala'] ]; ?></td>
                    <td><?php echo h($contenido['ContenidoCurso']['responsable']); ?></td>
                    <?php if ($userActivo['rol_id'] == 1): ?>    
                    <td class="text-center">
                        <a href="#" 
                           class="btn btn-danger btn-xs eliminar-contenido" 
                           data-id="<?php echo $contenidoId; ?>" 
                           title="Eliminar Evaluación">
                           <i class="icon-trash"></i> Eliminar
                        </a>
                    </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="text-right"><strong>Total Ponderación:</strong></td>
                <td colspan="2"><strong><?php echo $totalPonderacion . '%'; ?></strong></td>
            </tr>
        </tfoot>
    </table>
    <div id="mensaje-eliminacion"></div>
<?php else: ?>
    <div class="alert alert-info">
        No se ha cargado el plan de evaluación para este curso.
    </div>
<?php endif; ?>
