<div class="box box-default box-solid">

    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-child">&nbsp;</i>Lista de Graduandos</h3>
		<div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" id="goSearch" title="Buscar">
				<i class="fa fa-search"></i>
			</button>            
            <button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
				<i class="fa fa-minus"></i>
            </button>
            <button type="button" class="btn btn-box-tool" id="goBack" title="Cerrar">
                <i class="fa fa-sign-out"></i>
            </button>
		</div>
    </div>  					
		<div class="box-body table-responsive">
		    <div class="oculto" id="buscar">
			    <?php echo $this->element('Graduandos/buscador',array(
                    'aInstituciones' => $aInstituciones, 'aCarreras' => $aCarreras, 
                    'aProgramas' => $aProgramas, 'aPromocion' => $aPromocion
                ));?>
		    </div>
			<table class="table table-bordered table-striped table-condensed">
				<thead>
					<tr>
						<th>No.</th>
		                <th>C&eacute;dula</th>
		                <th>Nombres Y Apelldos</th>
                        <th>Expediente</th>
                        <th>Programa</th>
		                <th>Carrera</th>		                
		                <th>Indice</th>
						<th class="text-center"><?php echo __('Opciones'); ?></th>
					</tr>
				</thead>
				<tbody>
                    <?php foreach ($aGraduandos as $key): ?>
                        <tr>
                            <td><?php echo $key['Graduando']['id']?></td>
                            <td><?php echo $this->Decorate->FNC($key['Estudiante']['cedula'])?></td>
                            <td><?php echo $key['Estudiante']['name']?></td>
                            <td><?php echo $this->Decorate->FNE($key['Estudiante']['expediente'])?></td>
                            <td><?php echo $key['Programa']['codigo']?></td>
                            <td><?php echo $key['Carrera']['codigo']?></td>
                            <td><?php echo number_format($key['Graduando']['indice'],4) ?></td>
                            <td class="text-center">
							    <?php echo $this->Html->link('<i class="fa fa-pencil"></i>', 
                                    array('action' => 'editar', $key['Graduando']['id']),
                                    array('class'=>'btn btn-info btn-xs','title'=>'Modificar datos','escape'=>false));
                                ?>&nbsp;
							    <?php echo $this->Form->postLink('<i class="fa fa-trash"></i>',
                                    array('action' => 'delete', $key['Graduando']['id']), 
                                    array('confirm' => __('¿Estás seguro de que quieres eliminar el registro # %s?', 
                                        $key['Graduando']['id']),'class'=>'btn btn-danger btn-xs','title'=>'Eliminar datos','escape'=>false)
                                    ); 
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
				</tbody>
                <tfoot class="no-padding">
                    <?php if( count($aGraduandos) > 0 ) : ?>
                        <tr>
                            <td colspan="8" class="text-center">
                                <?php echo $this->Paginator->counter(array('format' => 'Página {:page} de {:pages}, Mostrando {:current} Registros de {:count} en total, Desde el registro {:start}, Hasta el {:end}'));?>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="8" class="text-center">
                                <?php echo $this->Paginator->pagination(array('ul' => 'pagination pagination-sm')); ?>
                            </td>
                        </tr>
                    <?php endif; ?>				
                </tfoot>                
			</table>
		</div>					
    </div>

</div>

<script type="text/javascript">

	$(document).ready(function () {

		$('#goSearch').click(function (e) {
			e.preventDefault();
			if ( $('#buscar').is(':visible') ) {
				$('#load').hide();
				$('#buscar').hide();
			} else {
				$('#buscar').show();
			}
		});

		$('#buscador').submit(function (e) { 
			$('#load').show();
		});
		
		$('#btnReset').click(function (e) {
			$('#buscador').reset();			
		});

	});

</script>
