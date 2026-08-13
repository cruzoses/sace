		
<div class="box box-default box-solid">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-graduation-cap"></i>&nbsp;Datos de Promoción</h3>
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
		<table id="Actos" class="table table-bordered table-striped">
			<tbody>
				<tr>
					<td><strong><?php echo __('Id'); ?></strong></td>
					<td><?php echo h($acto['Acto']['id']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Nombre'); ?></strong></td>
					<td><?php echo h($acto['Acto']['nombre']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Cohorte'); ?></strong></td>
					<td><?php echo h($acto['Acto']['cohorte']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Lapso'); ?></strong></td>
					<td><?php echo h($acto['Acto']['lapso']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Tipo'); ?></strong></td>
					<td><?php echo Configure::read('aTipoActo')[h($acto['Acto']['tipo'])]; ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Fecha'); ?></strong></td>
					<td><?php echo h($acto['Acto']['fecha']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Activo'); ?></strong></td>
					<td><?php echo h($acto['Acto']['activo']) ? 'SI' : 'NO' ;?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Graduandos'); ?></strong></td>
					<td><?php echo $nGraduandos ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Registrado'); ?></strong></td>
					<td><?php echo $this->Time->format('d-m-Y H:m a',h($acto['Acto']['created']));?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Actualizado'); ?></strong></td>
					<td><?php echo $this->Time->format('d-m-Y H:m a',h($acto['Acto']['modified'])); ?></td>
				</tr>
			</tbody>
		</table>
	</div>
	<div class="box-footer">
		<div class="form-group">
			<?php echo $this->Html->link('<i class="fa fa-child"></i>&nbsp;Lista de Graduandos', 
				array('controller' => 'graduandos','action' => 'lista', '?' => array( 'acto_id' => $acto['Acto']['id'])),
				array('class' => 'btn bg-olive btn-flat pull-left', 'escape' => false)); 
			?>
			<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Volver',
				array('action' => 'index'),
				array('type' => 'submit', 'class' => 'btn bg-maroon btn-flat pull-right', 'escape' => false)); ?>
		</div>
	</div>				
</div>

<script type="text/javascript">
	$('#modulo').text('Actos');
</script>