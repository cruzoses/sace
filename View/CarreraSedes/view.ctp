		
<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title">Carrera Sedes</h3>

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

		<table id="CarreraSedes" class="table table-bordered table-striped">

			<tbody>

				<tr>		<td><strong><?php echo __('Id'); ?></strong></td>
		<td>
			<?php echo h($carreraSede['CarreraSede']['id']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Sede'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($carreraSede['Sede']['nombre'], array('controller' => 'sedes', 'action' => 'view', $carreraSede['Sede']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Carrera'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($carreraSede['Carrera']['nombre'], array('controller' => 'carreras', 'action' => 'view', $carreraSede['Carrera']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Created'); ?></strong></td>
		<td>
			<?php echo h($carreraSede['CarreraSede']['created']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Modified'); ?></strong></td>
		<td>
			<?php echo h($carreraSede['CarreraSede']['modified']); ?>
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
	$('#modulo').text('Carrera Sedes');
</script>