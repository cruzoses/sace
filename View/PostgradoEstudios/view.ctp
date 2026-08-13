		
<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title">Postgrado Estudios</h3>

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

		<table id="PostgradoEstudios" class="table table-bordered table-striped">

			<tbody>

				<tr>		<td><strong><?php echo __('Id'); ?></strong></td>
		<td>
			<?php echo h($postgradoEstudio['PostgradoEstudio']['id']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Nombre'); ?></strong></td>
		<td>
			<?php echo h($postgradoEstudio['PostgradoEstudio']['nombre']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Credenciales'); ?></strong></td>
		<td>
			<?php echo h($postgradoEstudio['PostgradoEstudio']['credenciales']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Creditos'); ?></strong></td>
		<td>
			<?php echo h($postgradoEstudio['PostgradoEstudio']['creditos']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Activo'); ?></strong></td>
		<td>
			<?php echo h($postgradoEstudio['PostgradoEstudio']['activo']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Created'); ?></strong></td>
		<td>
			<?php echo h($postgradoEstudio['PostgradoEstudio']['created']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Modified'); ?></strong></td>
		<td>
			<?php echo h($postgradoEstudio['PostgradoEstudio']['modified']); ?>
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
	$('#modulo').text('Postgrado Estudios');
</script>