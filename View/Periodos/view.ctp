<div class="box box-default box-solid">

	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-calendar"></i>&nbsp;Per&iacute;odo</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
				<i class="fa fa-minus"></i>
            </button>
			<?php 
				echo $this->Html->link(__('<i class="fa fa-close"></i>'),
					array('action' => 'index'),
					array('class' => 'btn btn-box-tool', 'title'=>'Cerrar', 'escape' => false)); 
			?>
	    </div>				
	</div>
			
	<div class="box-body table-responsive">

	<table id="Periodos" class="table table-bordered table-striped">

		<tbody>
				<tr>
					<td><strong><?php echo __('Control'); ?></strong></td>
					<td><?php echo h($periodo['Periodo']['id']); ?>&nbsp;</td>
					</tr><tr><td><strong><?php echo __('Código'); ?></strong></td>
					<td><?php echo h($periodo['Periodo']['codigo']); ?>&nbsp;</td>
					</tr><tr><td><strong><?php echo __('Nombre'); ?></strong></td>
					<td><?php echo h($periodo['Periodo']['nombre']); ?>&nbsp;</td>
					</tr><tr><td><strong><?php echo __('Año'); ?></strong></td>
					<td><?php echo h($periodo['Periodo']['lapso']); ?>&nbsp;</td>
					</tr><tr><td><strong><?php echo __('Nota Miníma'); ?></strong></td>
					<td><?php echo h($periodo['Periodo']['nota_minima']); ?>&nbsp;</td>
					</tr><tr><td><strong><?php echo __('Fecha de Inicio'); ?></strong></td>
					<td><?php echo h($periodo['Periodo']['inicio']); ?>&nbsp;</td>
					</tr><tr><td><strong><?php echo __('Fecha de Cierre'); ?></strong></td>
					<td><?php echo h($periodo['Periodo']['cierre']); ?>&nbsp;</td></tr><tr>
					<td><strong><?php echo __('Califica'); ?></strong></td>
					<td><?php echo h($periodo['Periodo']['califica']) ? 'SI' : 'NO'; ?>&nbsp;</td>
					</tr><tr><td><strong><?php echo __('Activo'); ?></strong></td>
					<td><?php echo h($periodo['Periodo']['activo']) ? 'SI' : 'NO'; ?>&nbsp;</td>
					</tr><tr><td><strong><?php echo __('Registrado'); ?></strong></td>
					<td><?php echo $this->Time->format('d-m-Y h:m A',h($periodo['Periodo']['created'])); ?>&nbsp;</td>
					</tr><tr><td><strong><?php echo __('Actualizado'); ?></strong></td>
					<td><?php echo $this->Time->format('d-m-Y h:m A',h($periodo['Periodo']['modified'])); ?>&nbsp;</td>
				</tr>
			</tbody>
		</table>

	</div>
			
</div>

			




<script type="text/javascript">
	$('#modulo').text('Periodos');
</script>