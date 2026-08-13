		
<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title">Firmas</h3>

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

		<table id="Firmas" class="table table-bordered table-striped">

			<tbody>

				<tr>		<td><strong><?php echo __('Id'); ?></strong></td>
		<td>
			<?php echo h($firma['Firma']['id']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Codigo'); ?></strong></td>
		<td>
			<?php echo h($firma['Firma']['codigo']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Nombres'); ?></strong></td>
		<td>
			<?php echo h($firma['Firma']['nombres']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Datos'); ?></strong></td>
		<td>
			<?php echo h($firma['Firma']['datos']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Texto'); ?></strong></td>
		<td>
			<?php echo h($firma['Firma']['texto']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Lugar'); ?></strong></td>
		<td>
			<?php echo h($firma['Firma']['lugar']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Created'); ?></strong></td>
		<td>
			<?php echo h($firma['Firma']['created']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Modified'); ?></strong></td>
		<td>
			<?php echo h($firma['Firma']['modified']); ?>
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
	$('#modulo').text('Firmas');
</script>