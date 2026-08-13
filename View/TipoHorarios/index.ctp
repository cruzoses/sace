<div class="tipoHorarios index">
	<h2><?php echo __('Tipo Horarios'); ?></h2>
	<table cellpadding="0" cellspacing="0">
	<thead>
	<tr>
			<th><?php echo $this->Paginator->sort('id'); ?></th>
			<th><?php echo $this->Paginator->sort('nombre'); ?></th>
			<th><?php echo $this->Paginator->sort('activo'); ?></th>
			<th><?php echo $this->Paginator->sort('created'); ?></th>
			<th><?php echo $this->Paginator->sort('modified'); ?></th>
			<th class="actions"><?php echo __('Actions'); ?></th>
	</tr>
	</thead>
	<tbody>
	<?php foreach ($tipoHorarios as $tipoHorario): ?>
	<tr>
		<td><?php echo h($tipoHorario['TipoHorario']['id']); ?>&nbsp;</td>
		<td><?php echo h($tipoHorario['TipoHorario']['nombre']); ?>&nbsp;</td>
		<td><?php echo h($tipoHorario['TipoHorario']['activo']); ?>&nbsp;</td>
		<td><?php echo h($tipoHorario['TipoHorario']['created']); ?>&nbsp;</td>
		<td><?php echo h($tipoHorario['TipoHorario']['modified']); ?>&nbsp;</td>
		<td class="actions">
			<?php echo $this->Html->link(__('View'), array('action' => 'view', $tipoHorario['TipoHorario']['id'])); ?>
			<?php echo $this->Html->link(__('Edit'), array('action' => 'edit', $tipoHorario['TipoHorario']['id'])); ?>
			<?php echo $this->Form->postLink(__('Delete'), array('action' => 'delete', $tipoHorario['TipoHorario']['id']), array('confirm' => __('Are you sure you want to delete # %s?', $tipoHorario['TipoHorario']['id']))); ?>
		</td>
	</tr>
<?php endforeach; ?>
	</tbody>
	</table>
	<p>
	<?php
	echo $this->Paginator->counter(array(
		'format' => __('Page {:page} of {:pages}, showing {:current} records out of {:count} total, starting on record {:start}, ending on {:end}')
	));
	?>	</p>
	<div class="paging">
	<?php
		echo $this->Paginator->prev('< ' . __('previous'), array(), null, array('class' => 'prev disabled'));
		echo $this->Paginator->numbers(array('separator' => ''));
		echo $this->Paginator->next(__('next') . ' >', array(), null, array('class' => 'next disabled'));
	?>
	</div>
</div>
<div class="actions">
	<h3><?php echo __('Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('New Tipo Horario'), array('action' => 'add')); ?></li>
	</ul>
</div>
