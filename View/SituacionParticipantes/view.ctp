		
<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title">Situacion Participantes</h3>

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

		<table id="SituacionParticipantes" class="table table-bordered table-striped">

			<tbody>

				<tr>		<td><strong><?php echo __('Id'); ?></strong></td>
		<td>
			<?php echo h($situacionParticipante['SituacionParticipante']['id']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Postgrado'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($situacionParticipante['Postgrado']['id'], array('controller' => 'postgrados', 'action' => 'view', $situacionParticipante['Postgrado']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Participante'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($situacionParticipante['Participante']['id'], array('controller' => 'participantes', 'action' => 'view', $situacionParticipante['Participante']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Postgrado Asignatura'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($situacionParticipante['PostgradoAsignatura']['id'], array('controller' => 'postgrado_asignaturas', 'action' => 'view', $situacionParticipante['PostgradoAsignatura']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Periodo'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($situacionParticipante['Periodo']['nombre'], array('controller' => 'periodos', 'action' => 'view', $situacionParticipante['Periodo']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Seccion'); ?></strong></td>
		<td>
			<?php echo h($situacionParticipante['SituacionParticipante']['seccion']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Responsable'); ?></strong></td>
		<td>
			<?php echo h($situacionParticipante['SituacionParticipante']['responsable']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Calificacion'); ?></strong></td>
		<td>
			<?php echo h($situacionParticipante['SituacionParticipante']['calificacion']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Created'); ?></strong></td>
		<td>
			<?php echo h($situacionParticipante['SituacionParticipante']['created']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Modified'); ?></strong></td>
		<td>
			<?php echo h($situacionParticipante['SituacionParticipante']['modified']); ?>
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
	$('#modulo').text('Situacion Participantes');
</script>