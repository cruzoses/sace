<div class="box box-info" id="infoPostgrado">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-cogs"></i>&nbsp;Postgrados</h3>
		<div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
        </div>        
    </div>
    <div class="box-body table-responsive no-padding">
        <table class="table table-bordered table-hover table-condensed" id="TablePostgrado">
            <thead>
                <tr>
                    <th>Control</th>
                    <th>C&oacute;digo</th>
                    <th>Nombre del Postgrado</th>
                    <th class="text-center">Fecha Ingreso</th>
                    <th class="text-center">Fecha Egreso</th>
                    <th class="text-center">Opciones</th>
                </tr>
            </thead>
            
            <tbody>
                <?php if( count($aPostgrados) > 0 ) : ?>
                    <?php foreach($aPostgrados AS $key) : ?>
                        <tr>
                            <td><?php echo $key['PostgradoParticipante']['id'];?></td>
                            <td><?php echo $key['Postgrado']['codigo'];?></td>
                            <td><?php echo $key['Postgrado']['nombre'];?></td>
                            <td class="text-center">
                                <?php echo $this->Time->format('d-m-Y',$key['PostgradoParticipante']['created']);?>
                            </td>
                            <td></td>
                            <td class="text-center">
                                <?php if($key['PostgradoParticipante']['activo']) : ?>
                                    <?php echo $this->Html->link('Inscripción',
                                        array('controller' => 'participantes','action'=>'inscripcion',$key['PostgradoParticipante']['participante_id']),
                                        array('class' => 'btn bg-navy btn-xs','escape' => false,'title' => 'Inscripción')) 
                                    ?>&nbsp;
                                <?php endif;?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>        
        </table>
    </div>
    <div class="box-footer">
        <?php echo $this->Html->link('<i class="fa fa-plus"></i>&nbsp;Registrar Postgrado',
            array('controller' => 'postgrado_participantes',
                'action' => 'registro',$participante['Participante']['id']
            ),
			array('class' => 'btn bg-olive', 'escape' => false)); 
		?>
    </div>
</div>
