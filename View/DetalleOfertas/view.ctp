		
<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title">Detalle Ofertas</h3>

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

		<table id="DetalleOfertas" class="table table-bordered table-striped">

			<tbody>

				<tr>		<td><strong><?php echo __('Id'); ?></strong></td>
		<td>
			<?php echo h($detalleOferta['DetalleOferta']['id']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Oferta'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($detalleOferta['Oferta']['id'], array('controller' => 'ofertas', 'action' => 'view', $detalleOferta['Oferta']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Asignatura'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($detalleOferta['Asignatura']['nombre'], array('controller' => 'asignaturas', 'action' => 'view', $detalleOferta['Asignatura']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Docente'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($detalleOferta['Docente']['cedula'], array('controller' => 'docentes', 'action' => 'view', $detalleOferta['Docente']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Created'); ?></strong></td>
		<td>
			<?php echo h($detalleOferta['DetalleOferta']['created']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Modified'); ?></strong></td>
		<td>
			<?php echo h($detalleOferta['DetalleOferta']['modified']); ?>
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
	$('#modulo').text('Detalle Ofertas');
</script>