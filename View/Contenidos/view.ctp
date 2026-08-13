		
<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title"><i class="fa fa-wrench"></i>&nbsp;Ind&iacute;cador de Proceso</h3>

		<div class="box-tools pull-right">

			<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
				<i class="fa fa-minus"></i>
            </button>

			<?php echo $this->Html->link(__('<i class="fa fa-close"></i>'),
				array('action' => 'index',$this->Session->read('CursoActual')),
				array('class' => 'btn btn-box-tool', 'title'=>'Cerrar', 'escape' => false)); 
			?>

		</div>
				
	</div>
			
	<div class="box-body table-responsive">

		<table id="Contenidos" class="table table-bordered table-striped">

			<tbody>

				<tr>
					<td><strong><?php echo __('Id'); ?></strong></td>
					<td><?php echo h($contenido['Contenido']['id']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Curso'); ?></strong></td>
					<td><?php echo h($contenido['Curso']['Asignatura']['nombre']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Nombre'); ?></strong></td>
					<td><?php echo h($contenido['Contenido']['nombre']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Ponderación'); ?></strong></td>
					<td><?php echo h($contenido['Contenido']['ponderacion']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Creado'); ?></strong></td>
					<td><?php echo h($contenido['Contenido']['created']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Modificado'); ?></strong></td>
					<td><?php echo h($contenido['Contenido']['modified']); ?></td>
				</tr>

			</tbody>

		</table>

	</div>
			
</div>

<script type="text/javascript">
	$('#modulo').text('Contenidos');
</script>