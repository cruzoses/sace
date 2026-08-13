<div class="tipoHorarios view">
<h2><?php echo __('Tipo Horario'); ?></h2>
	<dl>
		<dt><?php echo __('Id'); ?></dt>
		<dd>
			<?php echo h($tipoHorario['TipoHorario']['id']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Nombre'); ?></dt>
		<dd>
			<?php echo h($tipoHorario['TipoHorario']['nombre']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Activo'); ?></dt>
		<dd>
			<?php echo h($tipoHorario['TipoHorario']['activo']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Created'); ?></dt>
		<dd>
			<?php echo h($tipoHorario['TipoHorario']['created']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Modified'); ?></dt>
		<dd>
			<?php echo h($tipoHorario['TipoHorario']['modified']); ?>
			&nbsp;
		</dd>
	</dl>
</div>
<div class="actions">
	<h3><?php echo __('Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Edit Tipo Horario'), array('action' => 'edit', $tipoHorario['TipoHorario']['id'])); ?> </li>
		<li><?php echo $this->Form->postLink(__('Delete Tipo Horario'), array('action' => 'delete', $tipoHorario['TipoHorario']['id']), array('confirm' => __('Are you sure you want to delete # %s?', $tipoHorario['TipoHorario']['id']))); ?> </li>
		<li><?php echo $this->Html->link(__('List Tipo Horarios'), array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Tipo Horario'), array('action' => 'add')); ?> </li>
	</ul>
</div>
