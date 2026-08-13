		
<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title">Resultados</h3>

		<div class="box-tools pull-right">

			<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
				<i class="fa fa-minus"></i>
            </button>

			<?php echo $this->Html->link(__('<i class="fa fa-close"></i>'),
					array('action' => 'index'),
					array('class' => 'btn btn-box-tool', 'title'=>'Cerrar', 'escape' => false)); ?>

		</div>
				
	</div>
			
	<div class="box-body table-responsive">

		<table id="Resultados" class="table table-bordered table-striped">

			<tbody>

				<tr>		<td><strong><?php echo __('Id'); ?></strong></td>
		<td>
			<?php echo h($resultado['Resultado']['id']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Estudiante'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($resultado['Estudiante']['cedula'], array('controller' => 'estudiantes', 'action' => 'view', $resultado['Estudiante']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Programa'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($resultado['Programa']['nombre'], array('controller' => 'programas', 'action' => 'view', $resultado['Programa']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Periodo'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($resultado['Periodo']['nombre'], array('controller' => 'periodos', 'action' => 'view', $resultado['Periodo']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Trayecto'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($resultado['Trayecto']['nombre'], array('controller' => 'trayectos', 'action' => 'view', $resultado['Trayecto']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Asignatura'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($resultado['Asignatura']['nombre'], array('controller' => 'asignaturas', 'action' => 'view', $resultado['Asignatura']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Seccion'); ?></strong></td>
		<td>
			<?php echo h($resultado['Resultado']['seccion']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Calificacion'); ?></strong></td>
		<td>
			<?php echo h($resultado['Resultado']['calificacion']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Responsable'); ?></strong></td>
		<td>
			<?php echo h($resultado['Resultado']['responsable']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Fecha'); ?></strong></td>
		<td>
			<?php echo h($resultado['Resultado']['fecha']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Created'); ?></strong></td>
		<td>
			<?php echo h($resultado['Resultado']['created']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Modified'); ?></strong></td>
		<td>
			<?php echo h($resultado['Resultado']['modified']); ?>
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
	$('#modulo').text('Resultados');
</script>