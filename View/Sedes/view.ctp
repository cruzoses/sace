		
<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title"><i class="fa fa-home"></i>Consulta Sede</h3>

		<div class="box-tools pull-right">

			<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
				<i class="fa fa-minus"></i>
            </button>

			<?php echo $this->Html->link(__('<i class="fa fa-close fa-lg"></i>'),
				array('action' => 'index'),
				array('class' => 'btn btn-box-tool', 'title'=>'Cerrar', 'escape' => false)); 
			?>

		</div>
				
	</div>
			
	<div class="box-body table-responsive">

		<table id="Sedes" class="table table-bordered table-striped">

			<tbody>

				<tr>
					<td><strong><?php echo __('Id'); ?></strong></td>
					<td><?php echo h($sede['Sede']['id']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Codigo'); ?></strong></td>
					<td><?php echo h($sede['Sede']['codigo']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Nombre'); ?></strong></td>
					<td><?php echo h($sede['Sede']['nombre']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Direccion'); ?></strong></td>
					<td><?php echo h($sede['Sede']['direccion']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Telefonos'); ?></strong></td>
					<td><?php echo h($sede['Sede']['telefonos']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Responsable'); ?></strong></td>
					<td><?php echo h($sede['Sede']['responsable']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Registrado'); ?></strong></td>
					<td><?php echo $this->Time->format('d-m-Y H:m: a',h($sede['Sede']['created'])); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Modificado'); ?></strong></td>
					<td><?php echo $this->Time->format('d-m-Y H:m: a',h($sede['Sede']['modified'])); ?>&nbsp;</td>
				</tr>

			</tbody>

		</table>

	</div>
			
</div>

<script type="text/javascript">
	$('#modulo').text('Sedes');
</script>