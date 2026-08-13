<div class="tipoHorarios form">
<?php echo $this->Form->create('TipoHorario'); ?>
	<fieldset>
		<legend><?php echo __('Edit Tipo Horario'); ?></legend>
	<?php
		echo $this->Form->input('id');
		echo $this->Form->input('nombre');
		echo $this->Form->input('activo');
	?>
	</fieldset>
<?php echo $this->Form->end(__('Submit')); ?>
</div>
<div class="actions">
	<h3><?php echo __('Actions'); ?></h3>
	<ul>

		<li><?php echo $this->Form->postLink(__('Delete'), array('action' => 'delete', $this->Form->value('TipoHorario.id')), array('confirm' => __('Are you sure you want to delete # %s?', $this->Form->value('TipoHorario.id')))); ?></li>
		<li><?php echo $this->Html->link(__('List Tipo Horarios'), array('action' => 'index')); ?></li>
	</ul>
</div>
