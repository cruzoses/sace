<div class="box box-default box-solid">
	<div class="box-header with-border">
		<h3 class="box-title">Postgrado Asignaturas</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
				<i class="fa fa-minus"></i>
            </button>
			<?php echo $this->Html->link(__('<i class="fa fa-close"></i>'),
				array('action' => 'index'),
				array('class' => 'btn btn-box-tool', 'title'=>'Cerrar', 'escape' => false)); 
			?>
		</div>	
	</div>
	<div class="box-body table-responsive">
		<table id="PostgradoAsignaturas" class="table table-bordered table-striped">
			<tbody>
				<tr>
					<td><strong><?php echo __('Id'); ?></strong></td>
					<td>
						<?php echo h($postgradoAsignatura['PostgradoAsignatura']['id']); ?>			
					</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Postgrado'); ?></strong></td>
					<td>
						<?php echo h($postgradoAsignatura['Postgrado']['nombre']); ?>
					</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Postgrado Trayecto'); ?></strong></td>
				<td>
					<?php echo h($postgradoAsignatura['PostgradoTrayecto']['nombre']); ?>
				</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Codigo'); ?></strong></td>
				<td>
					<?php echo h($postgradoAsignatura['PostgradoAsignatura']['codigo']); ?>
				</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Nombre'); ?></strong></td>
					<td>
						<?php echo h($postgradoAsignatura['PostgradoAsignatura']['nombre']); ?>
					</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Creditos'); ?></strong></td>
					<td>
						<?php echo h($postgradoAsignatura['PostgradoAsignatura']['creditos']); ?>
					</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Requerida'); ?></strong></td>
					<td>
						<?php echo h($postgradoAsignatura['PostgradoAsignatura']['requerida']) ? 'SI' : 'NO' ?>	
					</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Activo'); ?></strong></td>
					<td>
						<?php echo h($postgradoAsignatura['PostgradoAsignatura']['activa']) ? 'SI' : 'NO'; ?>
					</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Created'); ?></strong></td>
					<td>
						<?php echo h($postgradoAsignatura['PostgradoAsignatura']['created']); ?>
					</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Modified'); ?></strong></td>
					<td>
						<?php echo h($postgradoAsignatura['PostgradoAsignatura']['modified']); ?>
					</td>
				</tr>
			</tbody>
		</table>
	</div>
</div>
<script type="text/javascript">
	$('#modulo').text('Postgrado Asignaturas');
</script>