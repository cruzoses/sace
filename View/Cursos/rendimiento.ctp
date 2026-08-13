<div class="box box-info">
    <div class="box-header with-border">
        <h3 class="box-title"><i class='fa fa-search'></i>&nbsp;Avances de Procesos</h3>
		<div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
			<?php echo $this->Html->link('<i class="fa fa-sign-out"></i>',
				array('action' => 'avances'),
				array('class' => 'btn btn-box-tool','title' => 'Nuevo','escape' => false));
			?>
        </div>
    </div>
    <div class="box-body table-responsive no-padding">
        <table class="table table-bordered table-hover table-condensed">
            <thead>
                <tr>
                    <th><?php echo h('Curso'); ?></th>
                    <th><?php echo h('Docente'); ?></th>                    
                    <th><?php echo h('Programa'); ?></th>
                    <th><?php echo h('Asignatura'); ?></th>
                    <th class="text-center"><?php echo h('Sección'); ?></th>
                    <th class="text-center"><?php echo h('Inscritos'); ?></th>
                    <th class="text-center"><?php echo h('Contenidos'); ?></th>
                    <th class="text-center"><?php echo h('Evaluaciones'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rendimientos as $rendimiento): ?>
                    <tr>                   
                        <td><?php echo h($rendimiento['Curso']['id']); ?></td>
                        <td><?php echo h($rendimiento['Docente']['full']); ?></td>                        
                        <td><?php echo h($rendimiento['Programa']['codigo']); ?></td>
                        <td><?php echo h($rendimiento['Asignatura']['nombre']); ?></td>
                        <td class="text-center">
                            <?php echo h($rendimiento['Curso']['seccion']); ?>
                        </td>
                        <td class="text-center"><?php echo count($rendimiento['EstudianteCurso']) ?></td>
                        <td class="text-center">
                            <?php if ( count($rendimiento['EstudianteCurso']) > 0 ) : ?>
                                <?php echo $this->Html->link(count($rendimiento['Contenido']),
                                    array(
                                        'controller' => 'Cursos',
                                        'action' => 'contenidos', '?' => array(
                                            'SedeId'  => $rendimiento['Sede']['id'],
                                            'CursoId' => $rendimiento['Curso']['id'],
                                            'PeriodoId' => $rendimiento['Periodo']['id'],
                                            'Docente'   => $rendimiento['Docente']['id'],
                                        )
                                    ),
                                    array(
                                        'class' => 'btn btn-xs btn-default',
                                        'escape' => false)
                                ); ?>
                            <?php else : ?>
                                <?php echo count($rendimiento['Contenido']) ?>
                            <?php endif; ?>
                        </td>                         
                        <td class="text-center"><?php echo count($rendimiento['EstudianteNota']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
			<tfoot class="no-padding">
				<?php if( count($rendimientos) > 0 ) : ?>
					<tr>
						<td colspan="10" class="text-center"> 
							<?php echo $this->Paginator->counter(array('format' => 'Página {:page} de {:pages}, Mostrando {:current} Registros de {:count} en total, Desde el registro {:start}, Hasta el {:end}'));?>
						</td>
					</tr>
					<tr>
						<td colspan="10" class="text-center"><?php echo $this->Paginator->pagination(array('ul' => 'pagination pagination-sm'));?></td>
					</tr>
				<?php endif; ?>				
			</tfoot>
        </table>
    </div>
</div>
