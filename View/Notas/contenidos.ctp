<?php 
	$aEscala = Configure::read('aEscala');
	if ( $this->Session->read('aCursoActual.docente') && $this->Session->read('aCursoActual.curso') ) {
		$nTeacher = $this->Session->read('aCursoActual.docente');
		$nCurso = $this->Session->read('aCursoActual.curso');
	}
?>

<div class="box box-warning">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-book"></i>&nbsp;Plan de Evaluaci&oacute;n</h3>
		<div class="box-tools pull-right">
			<?php if( !empty($aContenidoCurso) ) : ?>
        		<?php echo $this->Html->link('<i class="fa fa-print"></i>',
					array('controller' => 'reportes', 'action' => 'planevaluacion',$aCurso['Curso']['id']),
					array('class' => 'btn btn-box-tool','title'=>'Imprimir Plan','escape'=>false));
				?>&nbsp;
				<?php echo $this->Html->link('<i class="fa fa-file-excel-o"></i>','#',
					array('class' => 'btn btn-box-tool','title'=>'Exportar a Excel','escape'=>false));
				?>&nbsp;
			<?php endif; ?>
            <button type="button" class="btn btn-box-tool btn-cerrar-ajax" title="Cerrar">
                <i class="fa fa-sign-out"></i>
            </button>
        </div>
	</div>

	<div class="box-body table-responsive">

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
				<?php foreach ($aContenidoCurso as $contenidoCurso): ?>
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
								array('controller' => 'contenido_cursos', 'action' => 'view', $contenidoCurso['ContenidoCurso']['id']),
								array('class'=>'btn btn-warning btn-xs','title'=>'Ver datos','escape'=>false)); 
							?>&nbsp;
							<?php echo $this->Html->link('<i class="fa fa-pencil"></i>', 								
								array('controller' => 'contenido_cursos', 'action' => 'editar', $contenidoCurso['ContenidoCurso']['id'],$aCurso['Curso']['id']),
								array('class'=>'btn btn-info btn-xs','title'=>'Modificar datos','escape'=>false)); 
							?>&nbsp;
							<!--
							<?php echo $this->Form->postLink('<i class="fa fa-trash"></i>', 
								array('controller' => 'contenido_cursos', 'action' => 'eliminar', $contenidoCurso['ContenidoCurso']['id']), 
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
				<?php if( !empty($aContenidoCurso) && $nTotal < 100 ) : ?>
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

		</table>

	</div>

	<div class="box-footer">
		<div class="form-group">
			<?php echo $this->Html->link('<i class="fa fa-plus"></i>&nbsp;Nuevo', 
				array('controller' => 'contenido_cursos', 'action' => 'nuevo',$aCurso['Curso']['id']),
				array('class' => 'btn bg-olive btn-flat pull-left btn-modal-form', 'escape' => false)); 
			?>
			<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Volver','#',
				array('type' => 'submit', 'class' => 'btn bg-maroon btn-flat pull-right btn-cerrar-ajax', 'escape' => false)); 
			?>
		</div>
	</div>

</div>

<script type="text/javascript">	
$(document).ready(function() {
    // Escuchamos el clic en "Nuevo" o "Editar"
    $('.btn-modal-form').click(function(e) {
        e.preventDefault(); // Evita que recargue la página completa
        
        var urlFormulario = $(this).attr('href'); // Obtiene la URL (add o edit)
        
        // Reiniciamos el contenedor con el cargando animado
        $('#modalFormContent').html('<div class="modal-body text-center"><i class="fa fa-refresh fa-spin fa-2x"></i><p>Cargando formulario...</p></div>');
        
        // Abrimos el modal flotante
        $('#modalFormulario').modal('show');
        
        // AJAX: Carga el formulario adentro del modal
        $('#modalFormContent').load(urlFormulario);
    });
});
</script>

