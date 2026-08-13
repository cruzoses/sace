
<div class="row">

    <div class="col-xs-12">
		
		<div class="box box-info box-solid">

			<div class="box-header">

				<h3 class="box-title">
					Carreras				</h3>

				<div class="box-tools pull-right">

					<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
						<i class="fa fa-minus fa-lg"></i>
            		</button>

					<?php echo $this->Html->link(__('<i class="fa fa-close fa-lg"></i>'),
							array('action' => 'index'),
							array('class' => 'btn btn-box-tool', 'title'=>'Cerrar', 'escape' => false)); ?>
	            </div>
				
			</div>
			
			<div class="box-body table-responsive">
                <table id="Carreras" class="table table-bordered table-striped">
					<tbody>
						<tr>		<td><strong><?php echo __('Id'); ?></strong></td>
		<td>
			<?php echo h($carrera['Carrera']['id']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Codigo'); ?></strong></td>
		<td>
			<?php echo h($carrera['Carrera']['codigo']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Nombre'); ?></strong></td>
		<td>
			<?php echo h($carrera['Carrera']['nombre']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Mension Carrera'); ?></strong></td>
		<td>
			<?php echo $this->Html->link($carrera['MensionCarrera']['id'], array('controller' => 'mension_carreras', 'action' => 'view', $carrera['MensionCarrera']['id']), array('class' => '')); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Programa Id'); ?></strong></td>
		<td>
			<?php echo h($carrera['Carrera']['programa_id']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Titulo'); ?></strong></td>
		<td>
			<?php echo h($carrera['Carrera']['titulo']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Activa'); ?></strong></td>
		<td>
			<?php echo h($carrera['Carrera']['activa']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Created'); ?></strong></td>
		<td>
			<?php echo h($carrera['Carrera']['created']); ?>
			&nbsp;
		</td>
</tr><tr>		<td><strong><?php echo __('Modified'); ?></strong></td>
		<td>
			<?php echo h($carrera['Carrera']['modified']); ?>
			&nbsp;
		</td>
</tr>					</tbody>
				</table>
			</div>
			
		</div>

			
	</div>

</div>

<script type="text/javascript">
	$('#modulo').text('Carreras');
</script>