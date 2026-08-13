<div class="box box-warning" id="ProgramasRegistrados">

    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-cogs"></i>&nbsp;Programas</h3>
		<div class="box-tools pull-right">
			<?php echo $this->Html->link('<i class="fa fa-plus"></i>&nbsp;Asignar Programa', 
				array(
					'controller' => 'estudiante_programas', 
					'action' => 'registro',$estudiante['Estudiante']['id']
				), 
				array('class' => 'btn btn-primary', 'escape' => false)); 
			?>
		</div>
    </div>

    <div class="box-body table-responsive no-padding">
        <table class="table table-bordered table-hover table-condensed" id="TablePro">
            <thead>
                <tr>
                    <th>C&oacute;digo</th>
                    <th>Nombre del Programa</th>
                    <th>Ingreso</th>
                    <th>Egreso</th>
                    <th>Estatus</th>
                    <th>Condici&oacute;n</th>
                    <th>Opciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if( count($programas) > 0 ) : ?>
                    <?php foreach ($programas as $programa): ?>
                        <tr>
							<?php if( $programa['EstudiantePrograma']['activo'] && $programa['Programa']['califica'] ) : ?>
                            	<td>
									<?php echo $this->Html->link($programa['Programa']['codigo'],'#',
										array('class' => 'btn bg-orange btn-xs notaFinal','id' => $programa['Programa']['id']));
									?>
								</td>
							<?php else: ?>
								<td><?php echo $programa['Programa']['codigo'];?></td>
							<?php endif; ?>
                            <td><?php echo $programa['Programa']['nombre'];?></td>
                            <td><?php echo $this->Time->format('d-m-Y',$programa['EstudiantePrograma']['created']);?></td>
                            <td><?php echo $this->Time->format('d-m-Y',$programa['EstudiantePrograma']['fecha_egreso']);?></td>
                            <td><?php echo $programa['EstudiantePrograma']['culminado'] ? 'CULMINADO' : 'EN CURSO';?></td>
                            <td class="text-center <?php echo $programa['EstudiantePrograma']['activo'] ? "text-success" : "text-danger"?>">
								<?php echo $programa['EstudiantePrograma']['activo'] ? 'ACTIVO' : 'INACTIVO';?>
							</td>
                            <td class="actions text-center">
                                <?php
                                    if ( $programa['EstudiantePrograma']['activo'] == 1 && $programa['EstudiantePrograma']['culminado'] == 0) {
										echo $this->Html->link('<i class="fa fa-shield"></i>','#',
                                            array(
                                                'id' => $programa['EstudiantePrograma']['id'],
                                                'class' => 'btn btn-warning btn-xs inacPro',
												'title' => 'Suspender P.N.F','escape' => false
                                            )
										);?>&nbsp;<?php
                                        echo $this->Html->link('<i class="fa fa-pencil"></i>',array(
                                            'controller' => 'estudiante_programas', 
                                            'action' => 'edit',$programa['EstudiantePrograma']['id']),
                                            array('class' => 'btn btn-info btn-xs','title' => 'Modificar Datos','escape' => false)
                                        );
                                    } elseif( $programa['EstudiantePrograma']['culminado'] == 1 ) {
                                        echo $this->Html->link('<i class="fa fa-lock"></i>',array(
                                            'controller' => 'datos', 
                                            'action' => 'programas',$estudiante['Estudiante']['id']),
                                            array('class' => 'btn btn-danger btn-xs','title' => 'Programa Completo','escape' => false)
                                        );?>&nbsp;<?php
                                        echo $this->Html->link('<i class="fa fa-print"></i>',array(
                                            'controller' => 'datos', 
                                            'action' => 'programas',$estudiante['Estudiante']['id']),
                                            array('class' => 'btn bg-olive btn-xs printPensum','title' => 'Programa Completo','escape' => false)
                                        );
                                    } else { 
										echo $this->Html->link('<i class="fa fa-check"></i>','#',
                                            array('id' => $programa['EstudiantePrograma']['id'],
												'class' => 'btn btn-primary btn-xs actiPro',
												'title' => 'Ativar P.N.F','escape' => false
											)
										);
                                    }                                     
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>

                    <tr><td colspan="4" class="text-center"><h4>No hay informaci&oacute;n</h4></td></tr>

                <?php endif; ?>

            </tbody>
        </table>        
    </div>

	<div class="box-footer">
		<div id="resultado" class="oculto">
			<?php echo $this->Html->image('Site/loading.gif'); ?>
		</div>
	</div>

</div>