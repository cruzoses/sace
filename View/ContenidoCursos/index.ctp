<?php 
	$aEscala = Configure::read('aEscala');
	if ( $this->Session->read('aCursoActual.docente') && $this->Session->read('aCursoActual.curso') ) {
		$nTeacher = $this->Session->read('aCursoActual.docente');
		$nCurso = $this->Session->read('aCursoActual.curso');
	}
?>
<div class="box box-info">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-info"></i>
			PLAN DE EVALUACION&nbsp;<b><?php echo $aCurso['Periodo']['name'];?></b>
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
	<div class="box-body table-responsive no-padding">
		<table class="table table-bordered table-condensed">
			<tr>
				<th class="bg-gray text-center">Asignatura Id</th>
				<th class="bg-gray text-center">C&oacute;digo</th>
				<th class="bg-gray text-center">Cr&eacute;ditos</th>
				<th class="bg-gray text-center">Asignatura</th>
				<th class="bg-gray text-center">Secci&oacute;n</th>
			</tr>
			<tr>
				<td class="text-center"><?php echo $aCurso['Asignatura']['id'];?></td>
				<td class="text-center"><?php echo $aCurso['Asignatura']['codigo'];?></td>
				<td class="text-center"><?php echo $aCurso['Asignatura']['creditos'];?></td>
				<td class="text-center"><?php echo $aCurso['Asignatura']['nombre'];?></td>
				<td class="text-center"><?php echo $aCurso['Curso']['seccion'];?></td>
			</tr>
			<tr>
				<th class="bg-gray text-left" colspan="5">Docente</th>
			</tr>
			<tr>
				<td class="text-left" colspan="5"><?php echo $aDocente['name'];?></td>
			</tr>
		</table>
	</div>

</div>

<?php if( !empty($contenidoCursos) ) : ?>
    <div class="box no-shadow no-border no-bg">
        <?php echo $this->Html->link('<i class="fa fa-print"></i>&nbsp;Imprimir Plan',
			array('controller' => 'reportes', 'action' => 'planevaluacion',$aCurso['Curso']['id']),
			array('class' => 'btn btn-sm bg-orange','escape'=>false));
		?>&nbsp;
		<?php echo $this->Html->link('<i class="fa fa-file-excel-o"></i>&nbsp;Exportar a Excel',
			'#',
			array('class' => 'btn btn-sm btn-success','escape'=>false));
		?>&nbsp;
		<?php if( isset($nTeacher) && isset($nCurso) ) : ?>
			<?php echo $this->Html->link('<i class="fa fa-list"></i>&nbsp;Lista de Clase',
            	array('controller' => 'docentes','action' => 'listadeclase',$nTeacher,$nCurso),
            	array('class' => 'btn btn-sm btn-primary','escape'=>false));
        	?>&nbsp;
		<?php else: ?>
			<?php echo $this->Html->link('<i class="fa fa-list"></i>&nbsp;Cursos Asignados',
				array('controller' => 'docentes','action' => 'cursosasignados',$aDocente['id']),
				array('class' => 'btn btn-sm btn-primary','escape'=>false));
			?>&nbsp;
		<?php endif ?>
    </div>
<?php endif; ?>

<div class="box box-warning">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-book"></i>&nbsp;Plan de Evaluaci&oacute;n</h3>
		<div class="box-tools pull-right">
			<?php echo $this->Html->link('<i class="fa fa-file"></i>',
				array('action' => 'add',$aCurso['Curso']['id']),
				array('class' => 'btn btn-box-tool','title' => 'Nuevo','escape' => false));
			?>
            <button type="button" class="btn btn-box-tool" id="goSearch" title="Buscar">
				<i class="fa fa-search"></i>
			</button>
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

		<div class="oculto" id="buscar">
			<?php //echo $this->element('Contenidos/buscador');?>
		</div>

		<table class="table table-bordered table-hover table-condensed">

			<thead>
				<tr>
					<th>No.</th>
					<th>No. Control</th>
					<th class="text-center">Fecha</th>
					<th>Evaluaci&oacute;n</th>
					<th>Escala</th>
					<th>Peso</th>
					<th>Proceso</th>
					<th>Responsable</th>					
					<th class="text-center">Modificado</th>
					<th class="text-center">Opciones</th>
				</tr>
			</thead>

			<tbody>
				<?php $nIdx = 1; $nTotal = 0;?>
				<?php foreach ($contenidoCursos as $contenidoCurso): ?>
					<tr>
						<td><?php echo $nIdx; ?>&nbsp;</td>
						<td><?php echo h($contenidoCurso['ContenidoCurso']['id']); ?></td>
						<td class="text-center">
							<?php echo $this->Time->format('d-m-Y',h($contenidoCurso['ContenidoCurso']['fecha']));?>
						</td>
						<td><?php echo h($contenidoCurso['ContenidoCurso']['detalle']); ?></td>
						<td><?php echo $aEscala[ h($contenidoCurso['ContenidoCurso']['escala']) ]; ?></td>
						<td><?php echo h($contenidoCurso['ContenidoCurso']['ponderacion']).'%'; ?></td>
						<td><?php echo h($contenidoCurso['Contenido']['nombre']);?></td>
						<td><?php echo h($contenidoCurso['ContenidoCurso']['responsable']); ?></td>
						<td class="text-center">
							<?php echo $this->Time->format('d-m-Y',h($contenidoCurso['ContenidoCurso']['modified']));?>
						</td>
						<td class="actions text-center">
							<?php echo $this->Html->link('<i class="fa fa-eye"></i>', 
								array('action' => 'view', $contenidoCurso['ContenidoCurso']['id']),
								array('class'=>'btn btn-warning btn-xs','title'=>'Ver datos','escape'=>false)); 
							?>&nbsp;
							<?php echo $this->Html->link('<i class="fa fa-pencil"></i>', 								
								array('action' => 'edit', $contenidoCurso['ContenidoCurso']['id']),
								array('class'=>'btn btn-info btn-xs','title'=>'Modificar datos','escape'=>false)); 
							?>&nbsp;
							<!--
							<?php echo $this->Form->postLink('<i class="fa fa-trash"></i>', 
								array('action' => 'delete', $contenidoCurso['ContenidoCurso']['id']), 
								array(
									'confirm' => __('¿Estás seguro de que quieres eliminar el registro # %s?', 
									$contenidoCurso['ContenidoCurso']['id']),'class'=>'btn btn-danger btn-xs','title'=>'Eliminar datos','escape'=>false)
								); 
							?>&nbsp;-->
							<?php echo $this->Html->link('<i class="fa fa-trash"></i>','#',
								array(
									'onclick' => 'verificaNotas('.$contenidoCurso['ContenidoCurso']['id'].')',
									'class'=>'btn bg-maroon btn-xs','title' => 'Eliminar datos', 'escape'=>false )
								); 
							?>&nbsp;
						</td>
					</tr>
					<?php $nIdx++; $nTotal += $contenidoCurso['ContenidoCurso']['ponderacion'];?>
				<?php endforeach; ?>
				<?php if( !empty($contenidoCursos) && $nTotal < 100 ) : ?>
					<tr>
						<td colspan="10">
							<div class="callout callout-danger">
          						<h4>PLAN DE EVALUACION INCOMPLETO!</h4>
          						<p>
								  El Plan de Evaluaci&oacute;n est&aacute; incompleto, faltan evaluaciones por definir. Hasta el momento s&oacute;lo tiene definido el <?php echo $nTotal;?>%.<br>
								  Debe definir las evaluaciones correspondientes al <?php echo 100 - $nTotal ?>% faltante.
								</p>
        					</div>
						</td>
					</tr>
				<?php endif; ?>
			</tbody>

			<tfoot class="no-padding">

				<?php if( count($contenidoCursos) > 0 ) : ?>
					<tr>
						<td colspan="10" class="text-center">
							<?php echo $this->Paginator->counter(array('format' => 'Página {:page} de {:pages}, Mostrando {:current} Registros de {:count} en total, Desde el registro {:start}, Hasta el {:end}'));?>
						</td>
					</tr>
					<tr>
						<td colspan="10" class="text-center">
							<?php echo $this->Paginator->pagination(array('ul' => 'pagination pagination-sm')); ?>						</td>
					</tr>
				<?php endif; ?>				
			</tfoot>

		</table>

	</div>

	<div class="box-footer">
		<div class="form-group">
			<?php echo $this->Html->link('<i class="fa fa-plus"></i>&nbsp;Nuevo', 
				array('action' => 'add',$aCurso['Curso']['id']),
				array('class' => 'btn bg-olive btn-flat pull-left', 'escape' => false)); 
			?>
			<?php if( isset($nTeacher) && isset($nCurso) ) : ?>
				<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Volver',
					array('controller' => 'docentes', 'action' => 'listadeclase',$nTeacher,$nCurso),
					array('type' => 'submit', 'class' => 'btn bg-maroon btn-flat pull-right', 'escape' => false)); 
				?>
			<?php else: ?>
				<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Volver',
					array('controller' => 'docentes', 'action' => 'cursosasignados',$aDocente['id']),
					array('type' => 'submit', 'class' => 'btn bg-maroon btn-flat pull-right', 'escape' => false)); 
				?>
			<?php endif; ?>
		</div>
	</div>

</div>

<div class="box box-primary">
	<div class="box-body table-responsive no-padding">
		<table class="table table-hover table-bordered table-condensed table-striped">
			<tr>
				<td class="table-sub-title" colspan="4">Resumen</td>
			</tr>
			<tr>
				<th class="bg-gray text-center" style colspan="1">Descripci&oacute;n</th>
				<th class="bg-gray text-center" style colspan="1">Mínimo</th>
				<th class="bg-gray text-center" style colspan="1">M&aacute;ximo</th>
				<th class="bg-gray text-center" style colspan="1">Definido</th>
			</tr>
			<tr>
				<td class="text-left" style colspan="1">Cantidad de Indicadores</td>
				<td class="text-center" style colspan="1">1</td>
				<td class="text-center" style colspan="1">3</td>
				<td class="text-center" style colspan="1"><?php echo $nIndicadores;?></td>
			</tr>
			<tr>
				<td class="text-left" style colspan="1">Cantidad de Evaluaciones</td>
				<td class="text-center" style colspan="1">1</td>
				<td class="text-center" style colspan="1">20</td>
				<td class="text-center" style colspan="1"><?php echo $nIdx-1;?></td>
			</tr>
			<tr>
				<td class="text-left" style colspan="1">Porcentaje Definido </td>
				<td class="text-center" style colspan="1">100</td>
				<td class="text-center" style colspan="1">100</td>
				<td class="text-center" style colspan="1">
					<?php echo ($nTotal) > 100 ? $nTotal/$nIndicadores : $nTotal ;?>
				</td>
			</tr>
			<tr>
				<td class="text-left" style colspan="1">Rango de Escalas </td>
				<td class="text-center" style colspan="1">1</td>
				<td class="text-center" style colspan="1">100</td>
				<td class="text-center" style colspan="1">&nbsp;</td>
			</tr>
			<tr>
				<td class="text-left" style colspan="1">Rango de Pesos </td>
				<td class="text-center" style colspan="1">5</td>
				<td class="text-center" style colspan="1">25</td>
				<td class="text-center" style colspan="1">&nbsp;</td>
			</tr>
		</table>
	</div>
</div>

<?php echo $this->Element('Contenidos/escala');?>

<script type="text/javascript">	
	var nCursoActual = "<?php echo $this->Session->read('CursoActual') ?>"
	$(document).ready(function () {
		$('#modulo').text("Docente > Plan de Evaluación");
		$('#goSearch').click(function (e) {
			e.preventDefault();
			if ( $('#buscar').is(':visible') ) {
				$('#load').hide();
				$('#buscar').hide();
			} else {
				$('#buscar').show();
			}
		});
		$('#buscador').submit(function (e) { 
			$('#load').show();
		});
		$('#btnReset').click(function (e) {
			$('#buscador').reset();
		});		
	});
	function verificaNotas(nContenido) {		
		$.ajax({
			type: "POST",
			url: basePath + "contenido_cursos/getnotascargadas",
			data: {'nContenido' : nContenido},
			dataType: "json",
			success: function (response) {
				let sLink = basePath + 'contenido_cursos/ajaxdelete/' + nContenido;				
				if (response > 0) {					
					let sText = "¿Existen notas asignadas a este contenido, seguro de querer eliminarno?";
					let lResult = confirmaBorrar(sText);
					if ( lResult instanceof Promise ) {
						lResult.then( response => {
							if (response) {
								$(location).attr('href', sLink);
							}
						});
					}
				} else {
					let sText = "¿Seguro de eliminar este contenido?";
					let lResult = confirmaBorrar(sText);
					if ( lResult instanceof Promise ) {
						lResult.then( response => {
							if (response) {
								$.ajax({
									type: "POST",
									url: basePath + 'contenido_cursos/delete/' + nContenido,
									data: {'nContenido' : nContenido},
									dataType: "html",
									success: function (response) {
										let sLink = basePath + 'evaluaciones/' + nCursoActual;
										response.HTML;
										$(location).attr('href', sLink);
									}
								});
							}
						});
					}
				}
			}
		});	
	}
</script>