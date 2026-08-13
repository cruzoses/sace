		
<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title">Grupo Asignaturas</h3>

		<div class="box-tools pull-right">

			<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
				<i class="fa fa-minus"></i>
            </button>

			<?php echo $this->Html->link(__('<i class="fa fa-close fa-lg"></i>'),
					array('action' => 'index'),
					array('class' => 'btn btn-box-tool', 'title'=>'Cerrar', 'escape' => false)); ?>

		</div>
				
	</div>
			
	<div class="box-body table-responsive">

		<table id="GrupoAsignaturas" class="table table-bordered table-striped">

			<tbody>

				<tr>		<td><strong><?php echo __('Id'); ?></strong></td>
		<td>
			<?php echo h($grupoAsignatura['GrupoAsignatura']['id']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Codigo'); ?></strong></td>
		<td>
			<?php echo h($grupoAsignatura['GrupoAsignatura']['codigo']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Nombre'); ?></strong></td>
		<td>
			<?php echo h($grupoAsignatura['GrupoAsignatura']['nombre']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Created'); ?></strong></td>
		<td>
			<?php echo h($grupoAsignatura['GrupoAsignatura']['created']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Modified'); ?></strong></td>
		<td>
			<?php echo h($grupoAsignatura['GrupoAsignatura']['modified']); ?>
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
	$('#modulo').text('Grupo Asignaturas');
</script>