<div class="box box-warning box-solid">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-child"></i>&nbsp;Estudiantes</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<?php echo $this->Html->link('<i class="fa fa-sign-out"></i>',
				array('controller' => 'Alumnos','action' => 'buscar'),
				array('class'=>'btn btn-box-tool','title'=>'cerrar','escape'=>false));
			?>
        </div>
	</div>
	<div class="box-body table-responsive no-padding">
		<table class="table table-bordered table-hover table-condensed">
			<thead>
				<tr>
                    <th><?php echo $this->Paginator->sort('id'); ?></th>
					<th><?php echo $this->Paginator->sort('cedula','Cédula'); ?></th>					
					<th><?php echo $this->Paginator->sort('apellidos'); ?></th>
                    <th><?php echo $this->Paginator->sort('nombres'); ?></th>
					<th><?php echo $this->Paginator->sort('expediente'); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if( count($aDatos) > 0 ) : ?>
					<?php foreach ($aDatos as $estudiante): ?>
						<tr>
                            <td><?php echo h($estudiante['Estudiante']['id']);?></td>
							<td><?php echo $this->Decorate->FNC(h($estudiante['Estudiante']['cedula'])); ?>&nbsp;</td>
                            <td><?php echo h($estudiante['Estudiante']['apellidos']); ?>&nbsp;</td>
							<td><?php echo h($estudiante['Estudiante']['nombres']); ?>&nbsp;</td>
							<td>
                                <?php echo $this->Html->link($this->Decorate->FNE( h( $estudiante['Estudiante']['expediente'] ) ),
                                    array('controller' => 'datos','action' => 'view', $estudiante['Estudiante']['id'] ),
                                    array('class'=>'btn btn-default btn-xs','title'=>'Ver Opciones','escape'=>false));
                                ?>
                            </td>
						</tr>
					<?php endforeach; ?>
				<?php else: ?>
					<tr><td colspan=4 class="text-center"><h4>No hay informaci&oacute;n</h4></td></tr>
				<?php endif; ?>
			</tbody>
			<tfoot class="no-padding">
				<?php if( count($aDatos) > 0 ) : ?>
					<tr>
						<td colspan="5" class="text-center">
							<?php echo $this->Paginator->counter(array('format' => 'Página {:page} de {:pages}, Mostrando {:current} Registros de {:count} en total, Desde el registro {:start}, Hasta el {:end}'));?>
						</td>
					</tr>
					<tr>
						<td colspan="5" class="text-center">
							<?php echo $this->Paginator->pagination(array('ul' => 'pagination pagination-sm')); ?>
						</td>
					</tr>
				<?php endif; ?>
			</tfoot>
		</table>
	</div>
	<div class="box-footer"></div>
</div>
