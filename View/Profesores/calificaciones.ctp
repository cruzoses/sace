<?php echo $this->Element('Docentes/ficha') ?>
<div class="box box-default box-solid">
    <div class="box-header with-border">
        <h3 class="box-title">
            <i class="fa fa-info"></i>&nbsp;
            <?php echo 'CALIFICACIONES ' .$aCurso['Asignatura']['nombre']. ' TRAYECTO '.$aCurso['Trayecto']['codigo'] ?>
        </h3>
    </div>
    <div class="box-body table-responsive no-padding">
        <?php $nIdx = 1 ?>
        <table class="table table-bordered table-hover table-condensed">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>C&eacute;dula</th>
                    <th>Nombres Y Apelidos</th>
                    <?php for ($i=0; $i < $nCols ; $i++) : ?>
                        <th class="text-center">
                            <?php echo $nIdx.' ('.$aContenidos[$i]['ContenidoCurso']['ponderacion'].'%)'?>
                        </th>
                        <?php $nIdx++; ?>
                        <?php if( $i == $nCols-1) : ?>
                            <th class="text-center">Total</th>
                            <th class="text-center">Nota</th>
                            <th class="text-center">Responsable</th>
                        <?php endif; ?>
                    <?php endfor; ?> 
                </tr>
            </thead>
            <tbody>
                <?php $nRow = 1; $nValor = 0; $nAcumulado = 0;?>
                <?php foreach($aParticipantes as $key) : ?>
                    <?php $nValor = 0; $nAcumulado = 0; $nTotal = 0;?>
                    <tr>
                        <td><?php echo $nRow ?></td>
                        <td><?php echo $this->Decorate->FNC($key['Estudiante']['cedula']) ?></td>
                        <td><?php echo h($key['Estudiante']['apellidos'].' '.$key['Estudiante']['nombres']) ?></td>                        
                        <?php for($i = 0; $i < $nCols; $i++) : ?>
                            <?php if( isset($key['Nota'][$i]) ) : ?>
                                <?php
                                    $nEscala = intval( $aContenidos[$i]['ContenidoCurso']['escala'] );
                                    $nPonder = intval( $aContenidos[$i]['ContenidoCurso']['ponderacion'] );                                    
                                    $sValue = $key['Nota'][$i]['EstudianteNota']['calificacion'];                                    
                                    if ($nTipoNota == 0) 
                                    {                                        
                                        if($nEscala == 1) 
                                        {
                                            $nMinima = 10;
                                        }elseif($nEscala == 2){
                                            $nMinima = $aContenidos[$i]['ContenidoCurso']['ponderacion'] / 2;
                                        }elseif($nEscala == 3){
                                            $nMinima = 12;
                                        }else{
                                            $nMinima = $sRequisito;
                                        }

                                    }else{
                                        $nMinima = "A";
                                    }
                                    if ( $key['Nota'][$i]['EstudianteNota']['calificacion'] >= $nMinima )
                                    {
                                        $sColorNota = "text-primary";
                                    }else{
                                        $sColorNota = "text-danger";
                                    }
                                ?>
                                <td class="text-center <?php echo $sColorNota ?>">
                                    <?php
                                        if ($sValue != "")
                                        {
                                            if ($nTipoNota == 0)
                                            {
                                                if ($nEscala == 1) 
                                                {
                                                    $nValor = ( floatval($key['Nota'][$i]['EstudianteNota']['calificacion']) * floatval($aContenidos[$i]['ContenidoCurso']['ponderacion'])) / 100;
                                                    $nAcumulado += $nValor;
                                                } elseif($nEscala == 2) {
                                                    $nAcumulado += floatval($key['Nota'][$i]['EstudianteNota']['calificacion']);
                                                } elseif($nEscala == 3) {
                                                    $nAcumulado += floatval($key['Nota'][$i]['EstudianteNota']['calificacion']);
                                                }else{
                                                    $nAcumulado += floatval($key['Nota'][$i]['EstudianteNota']['calificacion']);
                                                }                                            
                                                echo number_format($key['Nota'][$i]['EstudianteNota']['calificacion'],2);
                                            } else {
                                                $nAcumulado = $key['Nota'][$i]['EstudianteNota']['calificacion'];
                                                echo $key['Nota'][$i]['EstudianteNota']['calificacion'];
                                            }                                        
                                        }
                                    ?>
                                </td>
                            <?php endif; ?>
                        <?php endfor; ?>
                        <?php 
                            if ( ($nTipoNota == 0) && ($nAcumulado > 0 ) ) 
                            {
                                if ($nAcumulado > 100) 
                                {
                                    $nAcumulado = $nAcumulado / $nIndicadores;
                                }
                                $nTotal = round($nAcumulado, 0, PHP_ROUND_HALF_UP);
                                if ($nEscala == 2 ) 
                                {
                                    $nTotal = $this->Escala->nota($nAcumulado);
                                } elseif( $nEscala == 3 ) {                                    
                                    if ($nAcumulado > 20) {
                                        $nTotal = $this->Escala->nota($nAcumulado);
                                    }                                    
                                } else{
                                    $nTotal = ($nAcumulado > 0) ? $nAcumulado : "";
                                }                                
                            } else {
                                $nTotal = $nAcumulado;
                            }
                            $sColorNota = $nTotal < $nMinima ? 'text-danger' : 'text-primary';
                            //$sColorNota = ($nTotal >= $sRequisito) ? "text-primary" :  "text-danger";
                        ?>
                        <td class="text-center <?php echo $sColorNota?>">
                            <?php 
                                if ($nAcumulado != "") 
                                {
                                    if ( $nTipoNota == 0 ) {
                                        if( is_numeric($nAcumulado) && $nAcumulado > 0 ) {
                                            echo number_format($nAcumulado,2);
                                        }                                        
                                    } else {
                                        echo $nAcumulado;
                                    }
                                }
                            ?>
                        </td>
                        <td class="text-center <?php echo $sColorNota ?>">
                            <?php 
                                if ($nTotal != "") 
                                {
                                    if ( $nTipoNota == 0 ) {
                                        if( is_numeric($nTotal) && $nTotal > 0 ) {
                                            echo number_format($nTotal,2);
                                        }                                        
                                    } else {
                                        echo $nTotal;
                                    }
                                }
                            ?>
                        </td>
                        <td class="text-center">                            
                            <?php if( $nTotal != "") : ?>
                                <?php 
                                    if( $nTipoNota == 0 && $nTotal > 0 ){
                                        echo $aDocente['Usuario']['username']; 
                                    } elseif( $nTipoNota == 1) {
                                        echo $aDocente['Usuario']['username']; 
                                    }                                        
                                ?>
                            <?php endif ?>
                        </td>
                    </tr>
                    <?php $nRow++; ?>
                <?php endforeach; ?>
            </tbody>
            <tfoot class="no-padding">
                <tr>
                    <td colspan="7" class="text-center">
                        <?php //echo $this->Paginator->counter(array('format' => 'Página {:page} de {:pages}, Mostrando {:current} Registros de {:count} en total, Desde el registro {:start}, Hasta el {:end}'));?>
                    </td>
                </tr>
                <tr>
                    <td colspan="7" class="text-center">
                        <?php //echo $this->Paginator->pagination(array('ul' => 'pagination pagination-sm')); ?>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
	<div class="box-footer">
	    <?php echo $this->Html->link('<i class="fa fa-print"></i>&nbsp;Imprimir Lista', 
			array('controller' => 'reportes','action' => 'notasdecurso',$nCurso,$nDocenteId),
			array('class' => 'btn bg-orange btn-flat pull-left', 'escape' => false)); 
		?>
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Volver',
			array('action' => 'asignaciones', '?' => array('DocenteId' => $nDocenteId)),
			array('class' => 'btn bg-maroon btn-flat pull-right', 'escape' => false)); 
		?>
	</div>
</div>
