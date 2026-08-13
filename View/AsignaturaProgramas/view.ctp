<div class="box box-default box-solid">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-book"></i>&nbsp;Asignatura Programas</h3>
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
		<table id="AsignaturaProgramas" class="table table-bordered table-striped">
			<tbody>
				<tr>
					<td><strong><?php echo __('Id'); ?></strong></td>
					<td><?php echo h($asignaturaPrograma['AsignaturaPrograma']['id']); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Programa'); ?></strong></td>
					<td><?php echo h($asignaturaPrograma['Programa']['nombre']);?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Trayecto'); ?></strong></td>
					<td><?php echo h($asignaturaPrograma['Trayecto']['nombre']);?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Asignatura'); ?></strong></td>
					<td><?php echo h($asignaturaPrograma['Asignatura']['nombre']);?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Grupo Asignatura'); ?></strong></td>
					<td><?php echo h($asignaturaPrograma['GrupoAsignatura']['nombre']);?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Prelacion'); ?></strong></td>
					<td><?php echo h($asignaturaPrograma['AsignaturaPrograma']['prelacion']);?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Convalidacion'); ?></strong></td>
					<td><?php echo h($asignaturaPrograma['AsignaturaPrograma']['convalidacion']);?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Nota Minima'); ?></strong></td>
					<td><?php echo h($asignaturaPrograma['AsignaturaPrograma']['nota_minima']);?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Created'); ?></strong></td>
					<td><?php echo h($asignaturaPrograma['AsignaturaPrograma']['created']);?></td>
				</tr>
				<tr>
					<td><strong><?php echo __('Modified'); ?></strong></td>
					<td><?php echo h($asignaturaPrograma['AsignaturaPrograma']['modified']);?></td>
				</tr>
			</tbody>
		</table>
	</div>
</div>
