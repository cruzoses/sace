		
<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title"><i class="fa fa-list"></i>&nbsp;Postgrado Y Participantes</h3>

		<div class="box-tools pull-right">

			<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
				<i class="fa fa-minus"></i>
            </button>

			<?php echo $this->Html->link(__('<i class="fa fa-close"></i>'),
				array('action' => 'index'),
				array('class' => 'btn btn-box-tool', 'title'=>'Cerrar', 'escape' => false)); 
			?>

		</div>
				
	</div>
			
	<div class="box-body table-responsive">

		<table id="PostgradoParticipantes" class="table table-bordered table-striped table-condensed">

			<tbody>

				<tr>		
					<td><strong><?php echo __('Id'); ?></strong></td>
					<td><?php echo h($postgradoParticipante['PostgradoParticipante']['id']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Postgrado'); ?></strong></td>
					<td><?php echo $this->Html->link($postgradoParticipante['Postgrado']['codigo'], array('controller' => 'postgrados', 'action' => 'view', $postgradoParticipante['Postgrado']['id']), array('class' => '')); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Participante'); ?></strong></td>
					<td><?php echo $this->Html->link($postgradoParticipante['Participante']['name'], array('controller' => 'participantes', 'action' => 'view', $postgradoParticipante['Participante']['id']), array('class' => '')); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Created'); ?></strong></td>
					<td><?php echo h($postgradoParticipante['PostgradoParticipante']['created']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Modified'); ?></strong></td>
					<td><?php echo h($postgradoParticipante['PostgradoParticipante']['modified']); ?></td>
				</tr>
			</tbody>

		</table>

	</div>
			
</div>

<script type="text/javascript">
	$('#modulo').text('Postgrado Participantes');
</script>