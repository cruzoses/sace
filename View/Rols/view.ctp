<div class="box box-info box-solid">

	<div class="box-header with-border">

		<h3 class="box-title"><i class="fa fa-user-secret"></i>&nbsp;Tipo de Usuario</h3>&nbsp;

		<div class="box-tools pull-right">

			<button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
			<?php
				echo $this->Html->link("<i class=\"fa fa-sign-out\"></i>",array("action" => "index"),array("class" => "btn btn-box-tool","title" => "Cerrar","escape" => false));
			?>

		</div>

	</div>

	<div class="box-body">

		<table class="table  table-bordered table-condensed table-striped">
			<tr>
				<td class="table-sub-title" colspan="2">Informaci&oacute;n</td>
			</tr>
			<tr>
				<th class="bg-gray  text-center col-lg-3" style colspan="1">Descripci&oacute;n</th>
				<th class="bg-gray  text-center" style colspan="1">Dato</th>
			</tr>
			<tr>
				<td class=" text-left" style colspan="1">N&uacute;mero de Control</td>
				<td class=" text-left" style colspan="1"><?php echo h($rol['Rol']['id']); ?></td>
			</tr>
			<tr>
				<td class=" text-left" style colspan="1">Tipo de Usuario</td>
				<td class=" text-left" style colspan="1"><?php echo h($rol['Rol']['nombre']); ?></td>
			</tr>
			<tr>
				<td class=" text-left" style colspan="1">Activo</td>
				<td class=" text-left" style colspan="1"><?php echo h($rol['Rol']['activo']) ? 'SI' : 'NO'; ?></td>
			</tr>
			<tr>
				<td class=" text-left" style colspan="1">Registrado</td>
				<td class=" text-left" style colspan="1"><?php echo $this->Time->format('d-m-Y h:i A',h($rol['Rol']['created'])); ?></td>
			</tr>
			<tr>
				<td class=" text-left" style colspan="1">Actualizado</td>
				<td class=" text-left" style colspan="1"><?php echo $this->Time->format('d-m-Y h:i A',h($rol['Rol']['modified'])); ?></td>
			</tr>
		</table>		
	</div>

	<div class="box-footer clear-fix">

		<?php 
			echo $this->Html->link('<i class="fa fa-close"></i>&nbsp;Cerrar',
				array('action' => 'index'), array('class' => 'btn btn-danger pull-right','escape' => false));
		?>
		
	</div>

</div>

<!--
<div class="rols view">
<h2><?php echo __('Rol'); ?></h2>
	<dl>
		<dt><?php echo __('Id'); ?></dt>
		<dd>
			<?php echo h($rol['Rol']['id']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Nombre'); ?></dt>
		<dd>
			<?php echo h($rol['Rol']['nombre']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Activo'); ?></dt>
		<dd>
			<?php echo h($rol['Rol']['activo']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Created'); ?></dt>
		<dd>
			<?php echo h($rol['Rol']['created']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Modified'); ?></dt>
		<dd>
			<?php echo h($rol['Rol']['modified']); ?>
			&nbsp;
		</dd>
	</dl>
</div>
<div class="actions">
	<h3><?php echo __('Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Edit Rol'), array('action' => 'edit', $rol['Rol']['id'])); ?> </li>
		<li><?php echo $this->Form->postLink(__('Delete Rol'), array('action' => 'delete', $rol['Rol']['id']), array('confirm' => __('Are you sure you want to delete # %s?', $rol['Rol']['id']))); ?> </li>
		<li><?php echo $this->Html->link(__('List Rols'), array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Rol'), array('action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Usuarios'), array('controller' => 'usuarios', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Usuario'), array('controller' => 'usuarios', 'action' => 'add')); ?> </li>
	</ul>
</div>
<div class="related">
	<h3><?php echo __('Related Usuarios'); ?></h3>
	<?php if (!empty($rol['Usuario'])): ?>
	<table cellpadding = "0" cellspacing = "0">
	<tr>
		<th><?php echo __('Id'); ?></th>
		<th><?php echo __('Cedula'); ?></th>
		<th><?php echo __('Nombres'); ?></th>
		<th><?php echo __('Apellidos'); ?></th>
		<th><?php echo __('Email'); ?></th>
		<th><?php echo __('Username'); ?></th>
		<th><?php echo __('Password'); ?></th>
		<th><?php echo __('Activo'); ?></th>
		<th><?php echo __('Rol Id'); ?></th>
		<th><?php echo __('Ultimo Imgreso'); ?></th>
		<th><?php echo __('Created'); ?></th>
		<th><?php echo __('Modified'); ?></th>
		<th class="actions"><?php echo __('Actions'); ?></th>
	</tr>
	<?php foreach ($rol['Usuario'] as $usuario): ?>
		<tr>
			<td><?php echo $usuario['id']; ?></td>
			<td><?php echo $usuario['cedula']; ?></td>
			<td><?php echo $usuario['nombres']; ?></td>
			<td><?php echo $usuario['apellidos']; ?></td>
			<td><?php echo $usuario['email']; ?></td>
			<td><?php echo $usuario['username']; ?></td>
			<td><?php echo $usuario['password']; ?></td>
			<td><?php echo $usuario['activo']; ?></td>
			<td><?php echo $usuario['rol_id']; ?></td>
			<td><?php echo $usuario['ultimo_imgreso']; ?></td>
			<td><?php echo $usuario['created']; ?></td>
			<td><?php echo $usuario['modified']; ?></td>
			<td class="actions">
				<?php echo $this->Html->link(__('View'), array('controller' => 'usuarios', 'action' => 'view', $usuario['id'])); ?>
				<?php echo $this->Html->link(__('Edit'), array('controller' => 'usuarios', 'action' => 'edit', $usuario['id'])); ?>
				<?php echo $this->Form->postLink(__('Delete'), array('controller' => 'usuarios', 'action' => 'delete', $usuario['id']), array('confirm' => __('Are you sure you want to delete # %s?', $usuario['id']))); ?>
			</td>
		</tr>
	<?php endforeach; ?>
	</table>
<?php endif; ?>

	<div class="actions">
		<ul>
			<li><?php echo $this->Html->link(__('New Usuario'), array('controller' => 'usuarios', 'action' => 'add')); ?> </li>
		</ul>
	</div>
</div>
-->