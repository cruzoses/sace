<?php 
    echo $this->element('Datos/ficha',array(
        'estudiante' => $estudiante,
        'showOptions' => true,
        'historep' => true)
    ); 
?>
<?php
    if ( count($historicos) > 0) {
        $nIdx = 0; 
        $nRows = count($historicos) ;
        while ( $nIdx < $nRows ) { 
            $nPos = $nIdx;
            $nPeriodo = $historicos[$nIdx]['Historico']['periodo_id'];
            $nTotalCre = 0; $nTotalCreA = 0; $nTotalAsi = 0; $nTotalAsiA = 0; ?>
            <div class="box box-primary">
                <div class="box-body table-responsive">
                    <table class="table table-hover table-bordered table-condensed table-striped">
                        <tr>
                            <td class="table-sub-title" colspan="4">
                                <?php echo $historicos[$nIdx]['Periodo']['name'];?>
                            </td>
                        </tr>
                        <tr>
                            <th class="gb-gray text-center" width="10%">Asignatura Id</th>
                            <th class="gb-gray text-center" width="60%">Unidad Curricular</th>
                            <th class="gb-gray text-center" width="10%">Cr&eacute;ditos</th>
                            <th class="gb-gray text-center" width="10%">Secci&oacute;n</th>
                            <th class="gb-gray text-center" width="10%">Calificaci&oacute;n</th>
                        </tr><?php
                        while ( $nPos < $nRows && $historicos[$nPos]['Historico']['periodo_id'] == $nPeriodo ) {
                            if( $historicos[$nPos]['Historico']['calificacion'] == 'A'){
                                $cColor = "text-primary";
                            }elseif( $historicos[$nPos]['Historico']['calificacion'] >= $historicos[$nPos]['Periodo']['nota_minima'] ){
                                $cColor = "text-primary";
                            }else{
                                $cColor = "text-danger";
                            } 
                        ?>
                        <tr>
                            <td class="text-center" width="10%"><?php echo $historicos[$nPos]['Asignatura']['id'];?></td>
                            <td class="text-left" width="60%"><?php echo $historicos[$nPos]['Asignatura']['name'];?></td>
                            <td class="text-center" width="10%"><?php echo $historicos[$nPos]['Asignatura']['creditos'];?></td>
                            <td class="text-center" width="10%"><?php echo $historicos[$nPos]['Historico']['seccion'];?></td>
                            <td class="text-center <?php echo $cColor;?>" width="10%">
                                <?php echo $historicos[$nPos]['Historico']['calificacion'];?>
                            </td>
                        </tr><?php
                        if($historicos[$nPos]['Historico']['calificacion'] == 'A'){
                            $nTotalAsiA ++;
                            $nTotalCreA += $historicos[$nPos]['Asignatura']['creditos'];
                        } elseif ($historicos[$nPos]['Historico']['calificacion'] >= $historicos[$nPos]['Periodo']['nota_minima']){
                            $nTotalAsiA ++;
                            $nTotalCreA += $historicos[$nPos]['Asignatura']['creditos'];
                        }
                        $nTotalAsi++;
                        $nTotalCre += $historicos[$nPos]['Asignatura']['creditos'];
                        $nPos++;}?>
                    </table>
                    <div class="box-footer">
                        <table class="table table-bordered table-condensed">
                            <tr>
                                <td class="text-right" colspan="3" width="90%">Total Cr&eacute;ditos </td>
                                <td class="text-center" colspan="1" width="10%"><?php echo $nTotalCre;?></td>
                            </tr>
                            <tr>
                                <td class="text-right" colspan="3" width="90%">Total Asignaturas </td>
                                <td class="text-center" colspan="1" width="10%"><?php echo $nTotalAsi;?></td>
                            </tr>
                            <tr>
                                <td class="text-right" colspan="3" width="90%">Total Cr&eacute;ditos Aprobados </td>
                                <td class="text-center" colspan="1" width="10%"><?php echo $nTotalCreA;?></td>
                            </tr>
                            <tr>
                                <td class="text-right" colspan="3" width="90%">Total Asignaturas Aprobadas </td>
                                <td class="text-center" colspan="1" width="10%"><?php echo $nTotalAsiA;?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div><?php
            $nIdx = $nPos;
        }
        SessionComponent::write('aHistorico',$historicos);
    }
?>
<script type="text/javascript">
    $(document).ready(function () {
        $('#Indicador').show();
        $('#Indicador').hide(1000);
    });
</script>