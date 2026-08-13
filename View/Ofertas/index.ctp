<div class="box box-default box-solid">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-cog"></i>&nbsp;Oferta Acad&eacute;mica</h3>
		<div class="box-tools pull-right">
			<?php echo $this->Html->link('<i class="fa fa-file"></i>',
				array('action' => 'add'),
				array('class' => 'btn btn-box-tool','title' => 'Nuevo','escape' => false));?>
            <button type="button" class="btn btn-box-tool" data-widget="collapse" title="Buscar">
				<i class="fa fa-search"></i>
			</button>
			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<button type="button" class="btn btn-box-tool" id="goBack" title="Cerrar">
				<i class="fa fa-sign-out"></i>
			</button>
        </div>
	</div>
	<div class="box-body table-responsive no-padding">
		<div class="oculto" id="buscar">
			<?php echo $this->element('Ofertas/buscador');?>
		</div>
		<table class="table table-bordered table-hover table-condensed">
			<thead>
				<tr>
					<th><?php echo $this->Paginator->sort('id'); ?></th>
					<th><?php echo $this->Paginator->sort('nombre'); ?></th>
					<th class="text-center">
						<?php echo $this->Paginator->sort('periodo_id'); ?>
					</th>
					<!--
					<th><?php echo $this->Paginator->sort('sede_id'); ?></th>
					<th><?php echo $this->Paginator->sort('programa_id'); ?></th>
					<th><?php echo $this->Paginator->sort('trayecto_id'); ?></th>
					-->
					<th class="text-center">
						<?php echo $this->Paginator->sort('hasta','Valido Hasta'); ?>
					</th>
					<th class="text-center">
						<?php echo $this->Paginator->sort('created','Registrado'); ?>
					</th>
					<th class="text-center">
						<?php echo $this->Paginator->sort('modified','Actualizado'); ?>
					</th>
					<th class="text-center text-primary">Opciones</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($ofertas as $oferta): ?>
					<tr>
						<td><?php echo h($oferta['Oferta']['id']);?></td>
						<td><?php echo h($oferta['Oferta']['nombre']);?></td>
						<td class="text-center">
							<?php echo h($oferta['Periodo']['codigo']);?>
						</td>
						<!--
						<td><?php echo h($oferta['Sede']['nombre']);?>&nbsp;</td>
						<td><?php echo h($oferta['Programa']['codigo']);?>&nbsp;</td>
						<td><?php echo h($oferta['Trayecto']['nombre']);?>&nbsp;</td>
						-->
						<td class="text-center">
							<?php echo $this->Time->format('d-m-Y',h($oferta['Oferta']['hasta']));?>
						</td>
						<td class="text-center">
							<?php echo $this->Time->format('d-m-Y',h($oferta['Oferta']['created']));?>
						</td>
						<td class="text-center">
							<?php echo $this->Time->format('d-m-Y',h($oferta['Oferta']['modified']));?>
						</td>
						<td class="actions text-center">
							<?php echo $this->Html->link('<i class="fa fa-eye"></i>',
								array('action' => 'view', $oferta['Oferta']['id']),
								array('class'=>'btn btn-warning btn-xs','title'=>'Ver datos','escape'=>false)); 
							?>&nbsp;
							<?php echo $this->Html->link('<i class="fa fa-pencil"></i>',
								array('action' => 'edit', $oferta['Oferta']['id']),
								array('class'=>'btn btn-info btn-xs','title'=>'Modificar datos','escape'=>false)); 
							?>&nbsp;
							<?php echo $this->Form->postLink('<i class="fa fa-trash"></i>',
								array('action' => 'delete', $oferta['Oferta']['id']),
								array('confirm' => __('¿Estás seguro de que quieres eliminar el registro # %s?', $oferta['Oferta']['id']),'class'=>'btn btn-danger btn-xs','title'=>'Eliminar datos','escape'=>false)); 
							?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
			<tfoot class="no-padding">
				<?php if( count($ofertas) > 0 ) : ?>
					<tr>
						<td colspan="7" class="text-center">
							<?php echo $this->Paginator->counter(array('format' => 'Página {:page} de {:pages}, Mostrando {:current} Registros de {:count} en total, Desde el registro {:start}, Hasta el {:end}'));?>
						</td>
					</tr>
					<tr>
						<td colspan="7" class="text-center">
							<?php echo $this->Paginator->pagination(array('ul' => 'pagination pagination-sm')); ?>
						</td>
					</tr>
				<?php endif; ?>				
			</tfoot>
		</table>
	</div>
	<div class="box-footer">
		<div class="form-group">
			<?php echo $this->Html->link('<i class="fa fa-plus"></i>&nbsp;Nuevo', 
				array('action' => 'add'),
				array('class' => 'btn bg-olive btn-flat pull-left', 'escape' => false)); 
			?>
			<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Volver',
				Router::url('/'),
				array('type' => 'submit', 'class' => 'btn bg-maroon btn-flat pull-right', 'escape' => false)); 
			?>
		</div>
	</div>
</div>
