<?php echo $this->Element('Docentes/ficha') ?>
<div class="box box-default box-solid">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-list"></i>&nbsp;Cursos Asignados</h3>
		<div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" id="goSearch" title="Buscar">
				<i class="fa fa-search"></i>
			</button>
			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<button type="button" class="btn btn-box-tool" id="goBack" title="Cerrar">
				<i class="fa fa-sign-out"></i>
			</button>
        </div>
    </div>
    <div class="box-body table-responsive">
		<div class="oculto" id="buscar">
			<?php echo $this->element('Profesores/filtracursos',array(
				'DocenteId' => $nDocenteId, 'aPeriodos' => $aPeriodos, 
				'aProgramas' => $aProgramas, 'aDocente' => $aDocente
			));?>
		</div>
    	<table class="table table-bordered table-hover table-condensed">
			<thead>
				<tr>
					<th>Asignaci&oacute;n</th>
					<th>Per&iacute;odo</th>
					<th>Program</th>
					<th>Trayecto</th>
					<th>Asignatura</th>
                    <th>Nombre de la Asignatura</th>
					<th class="text-center">Secci&oacute;n</th>
					<th class="text-center text-primary">Opciones</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($aCursos as $curso): ?>
					<tr>
						<td><?php echo h($curso['Curso']['id']); ?>&nbsp;</td>
						<td class="tool-tip" title = "<?php echo $curso['Periodo']['nombre']?>">
							<?php echo h($curso['Periodo']['codigo']);?>
						</td>
						<td class="tool-tip" title = "<?php echo $curso['Programa']['nombre']?>">
							<?php echo h($curso['Programa']['codigo']);?>
						</td>
						<td><?php echo h($curso['Trayecto']['nombre']);?></td>
						<td><?php echo h($curso['Asignatura']['codigo']);?></td>
                        <td><?php echo h($curso['Asignatura']['nombre']);?></td>
                        <td class="text-center">

							<?php echo $this->Html->link($curso['Curso']['seccion'],'#',
								array('class'=>'btn btn-default btn-xs contenido',									
									'data-curso-id' => $curso['Curso']['id'],
									'data-seccion' => $curso['Curso']['seccion'],
									'title'=>'Indicadores del Curso','escape'=>false
								)); 
							?>&nbsp;

						</td>
						<td class="actions text-center">
							<?php echo $this->Html->link('<i class="fa fa-book"></i>', 
								array('action' => 'participantes_cursos', '?' => array(
                                    'DocenteId' => $nDocenteId, 'CursoId' => $curso['Curso']['id'] )
                                ),
								array('class'=>'btn bg-purple btn-xs','title'=>'Lista de Participantes','escape'=>false)); 
							?>&nbsp;
							<!--
							<?php echo $this->Html->link('<i class="fa fa-database"></i>',
								array('action' => 'calificaciones', '?' => array( 
                                    'DocenteId' => $nDocenteId, 'CursoId' => $curso['Curso']['id'])),
								array('class'=>'btn bg-olive btn-xs','title'=>'Acta de Notas','escape'=>false)); 
							?>&nbsp;
							-->
							<?php echo $this->Html->link('<i class="fa fa-database"></i>',
								array('action' => 'resultados', '?' => array( 
									'CursoId' => $curso['Curso']['id'],
                                    'DocenteId' => $nDocenteId ) 
								),
								array('class'=>'btn bg-olive btn-xs','title'=>'Acta de Notas','escape'=>false)); 
							?>&nbsp;
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
			<tfoot class="no-padding">
				<?php if( count($aCursos) > 0 ) : ?>
					<tr>
						<td colspan="8" class="text-center">
							<?php echo $this->Paginator->counter(array('format' => 'Página {:page} de {:pages}, Mostrando {:current} Registros de {:count} en total, Desde el registro {:start}, Hasta el {:end}'));?>
						</td>
					</tr>
					<tr>
						<td colspan="8" class="text-center"><?php echo $this->Paginator->pagination(array('ul' => 'pagination pagination-sm'));?></td>
					</tr>
				<?php endif; ?>				
			</tfoot>
		</table>
    </div>
    <div class="box-footer"></div>
</div>

<div id="modalPlanEvaluacion" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="modalLabel">Plan de Evaluación - Sección <span id="seccion-display"></span></h4>
            </div>
            <div class="modal-body">
                <div id="contenidoPlanEvaluacion">
                    Cargando plan de evaluación...
                </div>
            </div>
            <div class="modal-footer">
				<button type="button" class="btn bg-orange" data-dismiss="modal" id="printButton">Imprimir</button>
                <button type="button" class="btn bg-olive" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">

	$(document).ready(function () {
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

		$('.contenido').on('click', function(e) {
			e.preventDefault(); // Previene la acción por defecto del enlace

			var cursoId = $(this).data('curso-id');
			var seccion = $(this).data('seccion');
			
			// 1. Mostrar la sección en el título del modal
			$('#seccion-display').text(seccion);

			// 2. Limpiar y mostrar mensaje de carga
			$('#contenidoPlanEvaluacion').html('Cargando plan de evaluación...');

			// 3. Llamada AJAX al Controller
			$.ajax({
				type: 'POST',
				//url: '<?php echo $this->Html->url(array('controller' => 'Cursos', 'action' => 'obtenerPlanEvaluacion')); ?>',
				url: basePath + 'profesores/evaluaciones/',
				data: { curso_id: cursoId },
				dataType: 'html',
				success: function(response) {
					// 4. Insertar la respuesta HTML en el cuerpo del modal
					$('#contenidoPlanEvaluacion').html(response);
				},
				error: function() {
					$('#contenidoPlanEvaluacion').html('<div class="alert alert-danger">Error al cargar el plan de evaluación.</div>');
				}
			});

			// 5. Abrir el modal
			$('#modalPlanEvaluacion').modal('show');
		});
	});

    document.getElementById('printButton').addEventListener('click', function() {
        window.print();
    });

	$(document).on('click', '.eliminar-contenido', function(e) {
		e.preventDefault();
		var contenidoId = $(this).data('id');
		var row = $('#contenido-row-' + contenidoId); // Referencia a la fila
		
		if (confirm('¿Estás seguro de que deseas eliminar este elemento de evaluación?')) {
			
			$.ajax({
				type: 'POST',
				//url: basePath + '<?php echo $this->Html->url(array('controller' => 'CursoContenidos', 'action' => 'eliminar')); ?>',
				url: basePath + 'ContenidoCursos/eliminar',
				data: { id: contenidoId },
				dataType: 'json',
				success: function(response) {
					if (response.success) {
						// 1. Eliminar la fila de la tabla (actualización dinámica)
						row.fadeOut(300, function() {
							$(this).remove();
							// Opcional: Recalcular la ponderación total si es necesario
						});
						
						// 2. Mostrar mensaje de éxito
						$('#mensaje-eliminacion').html('<div class="alert alert-success">Elemento eliminado con éxito.</div>').fadeIn().delay(3000).fadeOut();

					} else {
						// 3. Mostrar mensaje de error
						$('#mensaje-eliminacion').html('<div class="alert alert-danger">Error: ' + response.message + '</div>').fadeIn();
					}
				},
				error: function() {
					$('#mensaje-eliminacion').html('<div class="alert alert-danger">Error de conexión al eliminar.</div>').fadeIn();
				}
			});
		}
	});

</script>

