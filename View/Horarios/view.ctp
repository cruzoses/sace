		
<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title">Horarios</h3>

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

		<table id="Horarios" class="table table-bordered table-striped">

			<tbody>

				<tr>		<td><strong><?php echo __('Id'); ?></strong></td>
		<td>
			<?php echo h($horario['Horario']['id']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Codigo'); ?></strong></td>
		<td>
			<?php echo h($horario['Horario']['codigo']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Dia'); ?></strong></td>
		<td>
			<?php echo h($horario['Horario']['dia']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Turno'); ?></strong></td>
		<td>
			<?php echo h($horario['Horario']['turno']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Desde'); ?></strong></td>
		<td>
			<?php echo h($horario['Horario']['desde']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Hasta'); ?></strong></td>
		<td>
			<?php echo h($horario['Horario']['hasta']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Created'); ?></strong></td>
		<td>
			<?php echo h($horario['Horario']['created']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Modified'); ?></strong></td>
		<td>
			<?php echo h($horario['Horario']['modified']); ?>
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
	$('#modulo').text('Horarios');
</script>