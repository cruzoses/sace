<?php
if( $this->Session->read('aCursoActual.docente') && $this->Session->read('aCursoActual.curso') ) 
	$nTeacher = $this->Session->read('aCursoActual.docente');
	$nCurso = $this->Session->read('aCursoActual.curso');
?>
<div class="box box-primary">

    <div class="box-header with-border">
        <h3 class="box-title">
            <i class="fa fa-book"></i>&nbsp;Ind&iacute;cadores del Plan de Evaluaci&oacute;n
        </h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<?php if( isset($nTeacher) && isset($nCurso) ) : ?>
				<?php echo $this->Html->link('<i class="fa fa-sign-out"></i>',
					array('controller' => 'docentes','action' => 'listadeclase',$nTeacher,$nCurso),
					array('class' => 'btn btn-box-tool', 'title' => 'cerrar', 'escape' => false));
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
        </table>
    </div>

</div>

<div class="box box-default box-solid">

	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-calendar"></i>&nbsp;Planificaci&oacute;n Trimestral</h3>
		<div class="box-tools pull-right">
			<?php echo $this->Html->link('<i class="fa fa-file"></i>',
				array('action' => 'add'),
				array('class' => 'btn btn-box-tool','title' => 'Nuevo','escape' => false));
			?>
			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<?php if( isset($nTeacher) && isset($nCurso) ) : ?>
				<?php echo $this->Html->link('<i class="fa fa-sign-out"></i>',
					array('controller' => 'docentes','action' => 'listadeclase',$nTeacher,$nCurso),
					array('class' => 'btn btn-box-tool', 'title' => 'cerrar', 'escape' => false));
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
		<table class="table table-bordered table-hover table-condensed">
			<thead>
				<tr>
					<th><?php echo $this->Paginator->sort('id','No.Control');?></th>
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
					<th class="text-center text-primary">Opciones</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($contenidos as $contenido): ?>
					<tr>
						<td><?php echo h($contenido['Contenido']['id']); ?>&nbsp;</td>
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
						<td class="actions text-center">
							<?php echo $this->Html->link('<i class="fa fa-eye"></i>', 
								array('action' => 'view', $contenido['Contenido']['id']),
								array('class'=>'btn btn-warning btn-xs','title'=>'Ver datos','escape'=>false));
							?>&nbsp;
							<?php echo $this->Html->link('<i class="fa fa-pencil"></i>', 
								array('action' => 'edit', $contenido['Contenido']['id']),
								array('class'=>'btn btn-info btn-xs','title'=>'Modificar datos','escape'=>false));
							?>&nbsp;
							<?php echo $this->Form->postLink('<i class="fa fa-trash"></i>', 
								array('action' => 'delete', $contenido['Contenido']['id']), 
								array('confirm' => __('¿Estás seguro de que quieres eliminar el registro # %s?', $contenido['Contenido']['id']),'class'=>'btn btn-danger btn-xs','title'=>'Eliminar datos','escape'=>false));
							?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>

			<tfoot class="no-padding">

				<?php if( count($contenidos) > 0 ) : ?>
					<tr>
						<td colspan="7" class="text-center">
							<?php echo $this->Paginator->counter(array('format' => 'Página {:page} de {:pages}, Mostrando {:current} Registros de {:count} en total, Desde el registro {:start}, Hasta el {:end}'));?>
						</td>
					</tr>
					<tr>
						<td colspan="7" class="text-center">
							<?php echo $this->Paginator->pagination(array('ul' => 'pagination pagination-sm')); ?>
						</td>
					</tr>
					<tr>
						<td colspan="7" class="text-center">
							<?php echo $this->Html->link('<i class="fa fa-copy"></i>&nbsp;Copiar Indicadores','#', 
								#array('controller' => 'contenidos','action' => 'copiarindicadores'),
								array('onclick' => 'EnConstruccion();return false;','class'=>'btn btn-success btn-sm','title'=>'Copiar','escape'=>false));
							?>
						</td>
					</tr>
				<?php endif; ?>				
			</tfoot>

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

<script type="text/javascript">
	$('#modulo').text('Docente > Indicadores');
    function EnConstruccion(params) {
        showMessage('En Construcción');
    }
</script>