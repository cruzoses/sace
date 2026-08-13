		
<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title"><i class="fa fa-cogs"></i>&nbsp;Plan de Evaluaci&oacute;n</h3>

		<div class="box-tools pull-right">

			<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
				<i class="fa fa-minus"></i>
            </button>

			<?php echo $this->Html->link(__('<i class="fa fa-close"></i>'),
				array('action' => 'index',$aCurso['Curso']['id']),
				array('class' => 'btn btn-box-tool', 'title'=>'Cerrar', 'escape' => false)); 
			?>

		</div>
				
	</div>
			
	<div class="box-body table-responsive">

		<table id="ContenidoCursos" class="table table-bordered table-striped">

			<tbody>

				<tr>
					<td><strong><?php echo __('Id'); ?></strong></td>
					<td><?php echo h($contenidoCurso['ContenidoCurso']['id']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Curso'); ?></strong></td>
					<td><?php echo $aCurso['Asignatura']['name']; ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Fecha'); ?></strong></td>
					<td><?php echo h($contenidoCurso['ContenidoCurso']['fecha']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Detalle'); ?></strong></td>
					<td><?php echo h($contenidoCurso['ContenidoCurso']['detalle']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Descripción'); ?></strong></td>
					<td><?php echo h($contenidoCurso['ContenidoCurso']['descripcion']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Escala'); ?></strong></td>
					<td>
						<?php echo Configure::read('aEscala')[h($contenidoCurso['ContenidoCurso']['escala'])];?>
					</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Decimales'); ?></strong></td>
					<td><?php echo h($contenidoCurso['ContenidoCurso']['decimales']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Ponderación'); ?></strong></td>
					<td><?php echo h($contenidoCurso['ContenidoCurso']['ponderacion']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Proceso'); ?></strong></td>
					<td><?php echo h($contenidoCurso['Contenido']['nombre']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Responsable'); ?></strong></td>
					<td><?php echo h($contenidoCurso['ContenidoCurso']['responsable']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Observación'); ?></strong></td>
					<td><?php echo h($contenidoCurso['ContenidoCurso']['observacion']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Creado'); ?></strong></td>
					<td><?php echo h($contenidoCurso['ContenidoCurso']['created']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Modificado'); ?></strong></td>
					<td><?php echo h($contenidoCurso['ContenidoCurso']['modified']); ?></td>
				</tr>

			</tbody>

		</table>

	</div>
			
</div>

<script type="text/javascript">
	$('#modulo').text('Contenido Cursos');
</script>