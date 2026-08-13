<div class="box box-default box-solid">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-cog"></i>&nbsp;Curso Postgrado</h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
                <i class="fa fa-minus"></i>
            </button>
            <?php echo $this->Html->link(__('<i class="fa fa-close"></i>'),
                array('controller' => 'postgrado_ofertas','action' => 'view',$postgradoCurso['PostgradoOferta']['id']),
                array('class' => 'btn btn-box-tool', 'title'=>'Cerrar', 'escape' => false)); 
            ?>
        </div>
    </div>
    <div class="box-body table-responsive">
        <table id="PostgradoCursos" class="table table-bordered table-striped table-condensed">
            <tbody>
                <tr>
                    <td><strong><?php echo __('No. de Contol'); ?></strong></td>
                    <td><?php echo h($postgradoCurso['PostgradoCurso']['id']); ?></td>
                </tr>
                <tr>
                    <td><strong><?php echo __('Oferta'); ?></strong></td>
                    <td><?php echo h($postgradoCurso['PostgradoOferta']['detalle']); ?></td>
                </tr>
                <tr>
                    <td><strong><?php echo __('Período'); ?></strong></td>
                    <td><?php echo h($postgradoCurso['PostgradoPeriodo']['codigo']); ?></td>
                </tr>
                <tr>
                    <td><strong><?php echo __('Asignatura'); ?></strong></td>
                    <td><?php echo h($postgradoCurso['PostgradoAsignatura']['nombre']); ?></td>
                </tr>
                <tr>
                    <td><strong><?php echo __('Docente'); ?></strong></td>
                    <td><?php echo h($postgradoCurso['Docente']['full']); ?></td>
                </tr>
                <tr>
                    <td><strong><?php echo __('Seccion'); ?></strong></td>
                    <td><?php echo h($postgradoCurso['PostgradoCurso']['seccion']); ?></td>
                </tr>
                <tr>
                    <td><strong><?php echo __('Horario'); ?></strong></td>
                    <td><?php echo H($postgradoCurso['PostgradoCurso']['horario'], ); ?></td>
                </tr>
                <tr>
                    <td><strong><?php echo __('Cerrado'); ?></strong></td>
                    <td><?php echo h($postgradoCurso['PostgradoCurso']['cerrado']) ? 'SI' : 'NO'; ?></td>
                </tr>
                <tr>
                    <td><strong><?php echo __('Activo'); ?></strong></td>
                    <td><?php echo h($postgradoCurso['PostgradoCurso']['activo']) ? 'SI' : 'NO'; ?></td>
                </tr>
                <tr>
                    <td><strong><?php echo __('Registrado'); ?></strong></td>
                    <td><?php echo $this->Time->format('d-m-Y H:m: a',h($postgradoCurso['PostgradoCurso']['created']));?></td>
                </tr>
                <tr>
                    <td><strong><?php echo __('Actualizao'); ?></strong></td>
                    <td><?php echo $this->Time->format('d-m-Y H:m: a',h($postgradoCurso['PostgradoCurso']['modified']));?></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
            
<div class="box box-info">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-child"></i>&nbsp;Participantes Registrados</h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
                <i class="fa fa-minus"></i>
            </button>			
        </div>
    </div>
    <?php if (!empty($postgradoCurso['PostgradoCursoParticipante'])): ?>				
        <div class="box-body table-responsive">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr>
                        <th><?php echo 'No. Control' ?></th>
                        <th><?php echo 'Cédula' ?></th>
                        <th><?php echo 'Nombres Y Apellidos' ?></th>
                        <th><?php echo 'Expediente' ?></th>
                        <th><?php echo 'Calificación' ?></th>
                        <th class="text-center"><?php echo __('Inscrito Por'); ?></th>
                        <th class="text-center"><?php echo __('Registrado'); ?></th>
                        <th class="text-center"><?php echo __('Actualizado'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($postgradoCurso['PostgradoCursoParticipante'] as $postgradoCursoParticipante): ?>
                        <tr>
                            <td>
                                <?php echo $postgradoCursoParticipante['id']; ?>
                            </td>
                            <td>
                                <?php echo $this->Decorate->FNC($postgradoCursoParticipante['Participante']['cedula']);?>
                            </td>
                            <td><?php echo $postgradoCursoParticipante['Participante']['full'];?></td>
                            <td>
                                <?php echo $this->Decorate->FNE($postgradoCursoParticipante['Participante']['expediente']);?>
                            </td>
                            <td><?php echo $postgradoCursoParticipante['calificacion'];?></td>
                            <td><?php echo $postgradoCursoParticipante['responsable'];?></td>
                            <td class="text-center">
                                <?php echo $this->Time->format('d-m-Y H:m: a',$postgradoCursoParticipante['created']);?>
                            </td>
                            <td class="text-center">
                                <?php echo $this->Time->format('d-m-Y H:m: a',$postgradoCursoParticipante['modified']);?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>	
    <?php endif; ?>
    <div class="box-footer">
        <?php echo $this->Html->link('<i class="fa fa-print"></i>&nbsp;Imprimir Lista', 
            array('controller' => 'reportes','action' => 'inscritosenpostgrado',$postgradoCurso['PostgradoCurso']['id']),
            array('class' => 'btn bg-orange', 'escape' => false));
        ?>
    </div>
</div>

<script type="text/javascript">
$('#modulo').text('Postgrado Cursos');
</script>