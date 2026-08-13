
<div class="box box-default box-solid">

	<div class="box-header">

		<h3 class="box-title"><i class="fa fa-book"></i>&nbsp;Consulta Asignatura</h3>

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

        <table id="Asignaturas" class="table table-bordered table-striped">

			<tbody>

				<tr>
					<td><strong><?php echo __('Id'); ?></strong></td>
					<td><?php echo h($asignatura['Asignatura']['id']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Codigo'); ?></strong></td>
					<td><?php echo h($asignatura['Asignatura']['codigo']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Nombre'); ?></strong></td>
					<td><?php echo h($asignatura['Asignatura']['nombre']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Creditos'); ?></strong></td>
					<td><?php echo h($asignatura['Asignatura']['creditos']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Costo'); ?></strong></td>
					<td><?php echo h($asignatura['Asignatura']['costo']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Horas Teoricas'); ?></strong></td>
					<td><?php echo h($asignatura['Asignatura']['horas_teoricas']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Horas Practicas'); ?></strong></td>
					<td><?php echo h($asignatura['Asignatura']['horas_practicas']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Frecuencia'); ?></strong></td>
					<td><?php echo Configure::read('aFrecuencia')[h($asignatura['Asignatura']['frecuencia'])]; ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Calificación'); ?></strong></td>
					<td><?php echo Configure::read('aTipoNota')[h($asignatura['Asignatura']['tipo_nota'])]; ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Grupo de Asignatura'); ?></strong></td>
					<td><?php echo h($asignatura['GrupoAsignatura']['nombre']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Requisitos'); ?></strong></td>
					<td><?php echo h($asignatura['Asignatura']['requisitos']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Convalidacion'); ?></strong></td>
					<td><?php echo h($asignatura['Asignatura']['convalidacion']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Activa'); ?></strong></td>
					<td><?php echo h($asignatura['Asignatura']['activa']) ? 'SI' : 'NO'; ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Registrada'); ?></strong></td>
					<td><?php echo h($asignatura['Asignatura']['created']); ?>&nbsp;</td>
				</tr>
				<tr>
					<td><strong><?php echo __('Actualizada'); ?></strong></td>
					<td><?php echo h($asignatura['Asignatura']['modified']); ?>&nbsp;</td>
				</tr>

			</tbody>

		</table>

	</div>
			
</div>

			

<script type="text/javascript">
	$('#modulo').text('Asignaturas');
</script>