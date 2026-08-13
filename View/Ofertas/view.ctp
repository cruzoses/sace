		
<div class="box box-default box-solid">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-cogs"></i>&nbsp;Oferta Acad&eacute;mica</h3>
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
		<table id="Ofertas" class="table table-bordered table-striped">
			<tbody>
				<tr>
					<td><strong><?php echo __('Id'); ?></strong></td>
					<td><?php echo h($oferta['Oferta']['id']);?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Detalle'); ?></strong></td>
					<td><?php echo h($oferta['Oferta']['nombre']);?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Periodo'); ?></strong></td>
					<td><?php echo h($oferta['Periodo']['nombre']);?></td>
				</tr>
				<!--
				<tr>
					<td><strong><?php echo __('Sede'); ?></strong></td>
					<td><?php echo h($oferta['Sede']['nombre']);?></td>
				</tr>				
				<tr>
					<td><strong><?php echo __('Programa'); ?></strong></td>
					<td><?php echo h($oferta['Programa']['nombre']);?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Trayecto'); ?></strong></td>
					<td><?php echo h($oferta['Trayecto']['name']);?></td>
				</tr>
				-->
				<tr>
					<td><strong><?php echo __('Valida Hasta'); ?></strong></td>
					<td><?php echo $this->Time->format('d-m-Y',h($oferta['Oferta']['hasta']));?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Activa'); ?></strong></td>
					<td><?php echo h($oferta['Oferta']['activa']) ? 'SI' : 'NO';?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Registrada'); ?></strong></td>
					<td><?php echo $this->Time->format('d-m-Y',h($oferta['Oferta']['created']));?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Actualizada'); ?></strong></td>
					<td><?php echo $this->Time->format('d-m-Y',h($oferta['Oferta']['modified']));?></td>
				</tr>
			</tbody>
		</table>
	</div>
</div>
