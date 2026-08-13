		
<div class="box box-default box-solid">
	<div class="box-header with-border">
		<h3 class="box-title">Carga Notas</h3>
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
		<table id="CargaNotas" class="table table-bordered table-striped">
			<tbody>
				<tr>
					<td><strong><?php echo __('Id'); ?></strong></td>
					<td><?php echo h($cargaNota['CargaNota']['id']);?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Periodo'); ?></strong></td>
					<td><?php echo h($cargaNota['Periodo']['name']);?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Desde'); ?></strong></td>
					<td><?php echo $this->Time->format('d-m-Y',h($cargaNota['CargaNota']['desde']));?>&nbsp;</td>
				</tr>
				<tr>		
					<td><strong><?php echo __('Hasta'); ?></strong></td>
					<td><?php echo $this->Time->format('d-m-Y',h($cargaNota['CargaNota']['hasta']));?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Responsable'); ?></strong></td>
					<td><?php echo h($cargaNota['CargaNota']['responsable']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Activo'); ?></strong></td>
					<td><?php echo h($cargaNota['CargaNota']['activo']) ? 'SI' : 'NO'; ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Registrado'); ?></strong></td>
					<td><?php echo $this->Time->format('d-m-Y',h($cargaNota['CargaNota']['created']));?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Actualizado'); ?></strong></td>
					<td><?php echo $this->Time->format('d-m-Y',h($cargaNota['CargaNota']['modified']));?>&nbsp;</td>
				</tr>
			</tbody>
		</table>
	</div>
</div>