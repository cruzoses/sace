		
<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title">Estudiante Programas</h3>

		<div class="box-tools pull-right">

			<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
				<i class="fa fa-minus"></i>
            </button>

			<?php echo $this->Html->link(__('<i class="fa fa-close fa-lg"></i>'),
					array('action' => 'index'),
					array('class' => 'btn btn-box-tool', 'title'=>'Cerrar', 'escape' => false)); ?>

		</div>
				
	</div>
			
	<div class="box-body table-responsive">

		<table id="EstudianteProgramas" class="table table-bordered table-striped">

			<tbody>

				<tr>		<td><strong><?php echo __('Id'); ?></strong></td>
		<td>
			<?php echo h($estudiantePrograma['EstudiantePrograma']['id']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Estudiante'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($estudiantePrograma['Estudiante']['cedula'], array('controller' => 'estudiantes', 'action' => 'view', $estudiantePrograma['Estudiante']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Programa'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($estudiantePrograma['Programa']['nombre'], array('controller' => 'programas', 'action' => 'view', $estudiantePrograma['Programa']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Periodo Id'); ?></strong></td>
		<td>
			<?php echo h($estudiantePrograma['EstudiantePrograma']['periodo_id']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Sede'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($estudiantePrograma['Sede']['nombre'], array('controller' => 'sedes', 'action' => 'view', $estudiantePrograma['Sede']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Created'); ?></strong></td>
		<td>
			<?php echo h($estudiantePrograma['EstudiantePrograma']['created']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Modified'); ?></strong></td>
		<td>
			<?php echo h($estudiantePrograma['EstudiantePrograma']['modified']); ?>
			&nbsp;
		</td>
</tr>
			</tbody>

		</table>

	</div>
			
</div>

		
	</div>

</div>

<script type="text/javascript">
	$('#modulo').text('Estudiante Programas');
</script>