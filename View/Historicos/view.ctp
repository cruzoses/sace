		
<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title">Historicos</h3>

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

		<table id="Historicos" class="table table-bordered table-striped">

			<tbody>

				<tr>		<td><strong><?php echo __('Id'); ?></strong></td>
		<td>
			<?php echo h($historico['Historico']['id']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Estudiante'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($historico['Estudiante']['cedula'], array('controller' => 'estudiantes', 'action' => 'view', $historico['Estudiante']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Periodo'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($historico['Periodo']['nombre'], array('controller' => 'periodos', 'action' => 'view', $historico['Periodo']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Asignatura'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($historico['Asignatura']['nombre'], array('controller' => 'asignaturas', 'action' => 'view', $historico['Asignatura']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Seccion'); ?></strong></td>
		<td>
			<?php echo h($historico['Historico']['seccion']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Calificacion'); ?></strong></td>
		<td>
			<?php echo h($historico['Historico']['calificacion']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Responsable'); ?></strong></td>
		<td>
			<?php echo h($historico['Historico']['responsable']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Created'); ?></strong></td>
		<td>
			<?php echo h($historico['Historico']['created']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Modified'); ?></strong></td>
		<td>
			<?php echo h($historico['Historico']['modified']); ?>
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
	$('#modulo').text('Historicos');
</script>