<?php
if( $this->Session->read('aCursoActual.docente') && $this->Session->read('aCursoActual.curso') ) 
	$nTeacher = $this->Session->read('aCursoActual.docente');
	$nCurso = $this->Session->read('aCursoActual.curso');
?>
<div class="box box-primary">

    <div class="box-header with-border">
        <h3 class="box-title">
            <i class="fa fa-book"></i>&nbsp;Copiar Indicadores
        </h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<?php if( isset($nTeacher) && isset($nCurso) ) : ?>
				<?php echo $this->Html->link('<i class="fa fa-sign-out"></i>',
					#array('controller' => 'docentes','action' => 'listadeclase',$nTeacher,$nCurso),
					array('onclick' => 'EnConstruccion();return false;','class' => 'btn btn-box-tool', 'title' => 'cerrar', 'escape' => false));
				?>
			<?php else : ?>
				<?php echo $this->Html->link('<i class="fa fa-sign-out"></i>',
					array('controller' => 'docentes','action' => 'cursosasignados',$aDocente['id']),
					array('class' => 'btn btn-box-tool', 'title' => 'cerrar', 'escape' => false));
				?>
			<?php endif; ?>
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
                <td class="text-center"><?php echo $aCurso['Asignatura']['codigo'];?></td>
                <td class="text-center"><?php echo $aCurso['Asignatura']['creditos'];?></td>
                <td class="text-center"><?php echo $aCurso['Asignatura']['nombre'];?></td>
                <td class="text-center"><?php echo $aCurso['Curso']['seccion'];?></td>
            </tr>
            <tr>
                <td colspan="4">
                    <table class="table table-bordered table-hover table-condensed">
                        <thead>
                            <tr>
                                <th><?php echo $this->Paginator->sort('nombre','Período');?></th>
                                <th class="text-center">
                                    <?php echo $this->Paginator->sort('desde','Fecha de Inicio');?>
                                </th>
                                <th class="text-center">
                                    <?php echo $this->Paginator->sort('hasta','Fecha de Cierre');?>
                                </th>
                                <th><?php echo $this->Paginator->sort('escala');?></th>
                                <th class="text-center">
                                    <?php echo $this->Paginator->sort('ponderacion','Poncentaje');?>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($aIndicadores as $contenido): ?>
                                <tr>
                                    <td><?php echo h($contenido['Contenido']['nombre']); ?>&nbsp;</td>
                                    <td class="text-center">
                                        <?php echo $this->Time->format('d-m-Y',h($contenido['Contenido']['desde']));?>&nbsp;
                                    </td>
                                    <td class="text-center">
                                        <?php echo $this->Time->format('d-m-Y',h($contenido['Contenido']['hasta']));?>&nbsp;
                                    </td>
                                    <td><?php echo $aEscala [ h($contenido['Contenido']['escala']) ]; ?>&nbsp;</td>
                                    <td class="text-center">
                                        <?php echo h($contenido['Contenido']['ponderacion'])." %"; ?>&nbsp;
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </td>
            </tr>
        </table>
    </div>

	<div class="box-footer">
		<div class="form-group">
			<?php echo $this->Html->link('<i class="fa fa-plus"></i>&nbsp;Nuevo', 
				array('action' => 'add'),
				array('class' => 'btn bg-olive btn-flat pull-left', 'escape' => false)); 
			?>
			<?php if( $this->Session->read('aCursoActual.docente') ) : ?>
				<?php 
					$nTeacher = $this->Session->read('aCursoActual.docente');
					$nCurso = $this->Session->read('aCursoActual.curso');
					echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Volver',
					array('controller' => 'docentes','action' => 'listadeclase',$nTeacher,$nCurso),
					array('class' => 'btn bg-maroon btn-flat pull-right', 'escape' => false)); 
				?>
			<?php else : ?>
				<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Volver',
					array('controller' => 'docentes','action' => 'cursosasignados',$aDocente['id']),
					array('class' => 'btn bg-maroon btn-flat pull-right', 'escape' => false)); 
				?>
			<?php endif; ?>
		</div>
	</div>

</div>
<script>
    function EnConstruccion(params) {
        showMessage('En Construcción');
    }
</script>