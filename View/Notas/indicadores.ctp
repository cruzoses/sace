<div class="box box-default box-solid">

	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-calendar"></i>&nbsp;Indicadores de Gesti&oacute;n</h3>
		<div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool btn-cerrar-ajax" title="Cerrar">
                <i class="fa fa-sign-out"></i>
            </button>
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
					<th class="text-center">
						<?php echo $this->Paginator->sort('escala');?>					
					</th>
					<th class="text-center">
						<?php echo $this->Paginator->sort('ponderacion','Poncentaje');?>
					</th>
					<th class="text-center text-primary">Opciones</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($aIndicadores as $contenido): ?>
					<tr>
						<td><?php echo h($contenido['Contenido']['id']); ?>&nbsp;</td>
						<td><?php echo h($contenido['Contenido']['nombre']); ?>&nbsp;</td>
						<td class="text-center">
							<?php echo $this->Time->format('d-m-Y',h($contenido['Contenido']['desde']));?>&nbsp;
						</td>
						<td class="text-center">
							<?php echo $this->Time->format('d-m-Y',h($contenido['Contenido']['hasta']));?>&nbsp;
						</td>
						<td class="text-center">
							<?php echo $aEscala [ h($contenido['Contenido']['escala']) ]; ?>&nbsp;
						</td>
						<td class="text-center">
							<?php echo h($contenido['Contenido']['ponderacion'])." %"; ?>&nbsp;
						</td>
						<td class="actions text-center">
							<?php echo $this->Html->link('<i class="fa fa-pencil"></i>', 
								array(
									'controller' => 'Contenidos',
									'action' => 'editar', $contenido['Contenido']['id'], 
									$contenido['Contenido']['curso_id']
								),
								array('class'=>'btn btn-info btn-xs btn-modal-form','title'=>'Modificar datos','escape'=>false));
							?>&nbsp;
							<?php echo $this->Form->postLink('<i class="fa fa-trash"></i>', 
								array('controller' => 'contenidos','action' => 'eliminar', $contenido['Contenido']['id'],$aCurso['Curso']['id']), 
								array('confirm' => __('¿Estás seguro de que quieres eliminar el registro # %s?', $contenido['Contenido']['id']),'class'=>'btn btn-danger btn-xs','title'=>'Eliminar datos','escape'=>false));
							?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>

	</div>
	
	<div class="box-footer">
		<div class="form-group">
			<?php echo $this->Html->link('<i class="fa fa-plus"></i>&nbsp;Nuevo', 
				array('controller' => 'contenidos', 'action' => 'nuevo', $aCurso['Curso']['id']),
				array('class' => 'btn bg-olive btn-flat pull-left btn-modal-form', 'escape' => false)); 
			?>
			<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cerrar','#',				
				array('class' => 'btn bg-maroon btn-flat pull-right btn-cerrar-ajax', 'escape' => false)); 
			?>
		</div>
	</div>

</div>

<script>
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