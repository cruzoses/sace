<div class="box box-info"">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-cogs"></i>&nbsp;
            <?php echo $aSituacion[$nPostgrado]['Postgrado']['nombre'];?>
        </h3>
		<div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse">
                <i class="fa fa-minus"></i>
            </button>
        </div>        
    </div>
    <div class="box-body table-responsive no-padding">
        <table class="table table-bordered table-hover table-condensed" id="TablePostgrado">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Postgrado</th>
                    <th>Trayecto</th>
                    <th>C&oacute;digo</th>
                    <th>Nombre de la Asignatura</th>
                    <th>Créditos</th>
                    <th>Calificación</th>
                    <th>Período</th>
                    <th>Sección</th>
                    <th>Responsble</th>
                </tr>
            </thead>            
            <tbody>
                <?php $nRow = 1; $nCredA = 0; ?>
                <?php foreach($aSituacion AS $key) : ?>
                    <?php                         
                        $sColor = "text-default";
                        $sNotaM = $key['PostgradoAsignatura']['nota_minima'];
                        $sNotaP = $key['Postgrado']['nota_minima'];
                        $sNota = $key['SituacionParticipante']['calificacion'];
                        if ($sNota != "" ) {
                            if ( $sNotaM != "" && $sNota >= $sNotaM ) {
                                $nCredA += $key['PostgradoAsignatura']['creditos'];
                                $sColor = "text-primary";
                            }elseif( $sNotaM == "" && $sNota >= $sNotaP ){
                                $nCredA += $key['PostgradoAsignatura']['creditos'];
                                $sColor = "text-primary";
                            }else{
                                $sColor = "text-danger";
                            }
                        }
                    ?>
                    <tr>
                        <td><?php echo $nRow;?></td>
                        <td><?php echo $key['Postgrado']['codigo'];?></td>
                        <td class="text-center">
                            <?php echo $key['SituacionParticipante']['postgrado_trayecto_id'];?>
                        </td>
                        <td><?php echo $key['PostgradoAsignatura']['codigo'];?></td>
                        <td><?php echo $key['PostgradoAsignatura']['nombre'];?></td>
                        <td class="text-center">
                            <?php echo $key['PostgradoAsignatura']['creditos'];?>
                        </td>
                        <td class="text-center <?php echo $sColor;?>">
                            <?php echo $key['SituacionParticipante']['calificacion'];?>
                        </td>
                        <td>
                            <?php echo $key['SituacionParticipante']['calificacion'] != '' ? $key['PostgradoPeriodo']['codigo'] : '';?>
                        </td>
                        <td class="text-center">
                            <?php echo $key['SituacionParticipante']['calificacion'] != '' ? $key['SituacionParticipante']['seccion'] : '';?>
                        </td>
                        <td><?php echo $key['SituacionParticipante']['responsable']?></td>                            
                    </tr>
                    <?php $nRow++ ?>
                <?php endforeach; ?>
            </tbody>        
        </table>
    </div>
    <div class="box-footer">
        <table class="table table-bordered table-condensed">
            <tr>                        
                <td class="text-right" style colspan="1">Total Cr&eacute;ditos </td>
                <td class="text-center" style=" width:10%" colspan="1"><?php echo $nCredA;?></td>
            </tr>
        </table>
        <?php echo $this->Html->link('<i class="fa fa-print"></i>&nbsp;Imprimir Situación',
            array('controller' => 'postgrarep','action' => 'situacion',
                $aSituacion[$nPostgrado]['Participante']['id'],
                $aSituacion[$nPostgrado]['Postgrado']['id']
            ),
			array('class' => 'btn bg-orange', 'escape' => false, 'target' => '_blank')); 
		?>
        <?php echo $this->Html->link('<i class="fa fa-check"></i>&nbsp;Notas Certificadas',
            array('controller' => 'postgrarep','action' => 'notas',
                $aSituacion[$nPostgrado]['Participante']['id'],
                $aSituacion[$nPostgrado]['Postgrado']['id']
            ),
			array('class' => 'btn bg-olive', 'escape' => false)); 
		?>
    </div>
</div>
