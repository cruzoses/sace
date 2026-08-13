		
<div class="box box-default box-solid">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-bank"></i>&nbsp;Datos del Aula</h3>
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
		<table id="Aulas" class="table table-bordered table-striped">
			<tbody>
				<tr>
					<td><strong><?php echo __('Id'); ?></strong></td>
					<td><?php echo h($aula['Aula']['id']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Codiigo'); ?></strong></td>
					<td><?php echo h($aula['Aula']['codigo']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Nombre'); ?></strong></td>
					<td><?php echo h($aula['Aula']['nombre']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Capacidad'); ?></strong></td>
					<td><?php echo h($aula['Aula']['capacidad']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Ubicacion'); ?></strong></td>
					<td><?php echo h($aula['Aula']['ubicacion']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Registrado'); ?></strong></td>
					<td><?php echo $this->Time->format('d-m-Y',h($aula['Aula']['created']));?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Actualizado'); ?></strong></td>
					<td><?php echo $this->Time->format('d-m-Y',h($aula['Aula']['modified']));?>&nbsp;</td>
				</tr>
			</tbody>
		</table>
	</div>
</div>			
