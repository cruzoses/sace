		
<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title">Graduandos</h3>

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

		<table id="Graduandos" class="table table-bordered table-striped">

			<tbody>

				<tr>		<td><strong><?php echo __('Id'); ?></strong></td>
		<td>
			<?php echo h($graduando['Graduando']['id']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Acto'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($graduando['Acto']['id'], array('controller' => 'actos', 'action' => 'view', $graduando['Acto']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Programa'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($graduando['Programa']['nombre'], array('controller' => 'programas', 'action' => 'view', $graduando['Programa']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Estudiante'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($graduando['Estudiante']['cedula'], array('controller' => 'estudiantes', 'action' => 'view', $graduando['Estudiante']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Indice'); ?></strong></td>
		<td>
			<?php echo h($graduando['Graduando']['indice']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Created'); ?></strong></td>
		<td>
			<?php echo h($graduando['Graduando']['created']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Modified'); ?></strong></td>
		<td>
			<?php echo h($graduando['Graduando']['modified']); ?>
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
	$('#modulo').text('Graduandos');
</script>