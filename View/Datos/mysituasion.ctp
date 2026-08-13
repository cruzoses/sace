<?php echo $this->element('Datos/ficha',array('estudiante' => $estudiante, 'showOptions' => true));?>

<div class="oculto" id="printFile">
    <div class="box box-warning">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-graduation-cap"></i>&nbsp;Situaci&oacute;n Acad&eacute;mica</h3>
            <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse">
                    <i class="fa fa-minus"></i>
                </button>
                <button type="button" class="btn btn-box-tool closeFrame">
                    <i class="fa fa-close"></i>
                </button>
            </div>
        </div>
        <div class="box-body">
            <div class="embed-responsive embed-responsive-16by9" id="viewPdf">
			</div>
        </div>
        <div class="box-footer"></div>
    </div>
</div>

<?php if( count($aSituacion) > 0) : ?>

    <?php 
        $nIdx = 0; 
        $aResult = array(); 
        do { 
            $nPrograma = $aProgramas[$nIdx]['EstudiantePrograma']['programa_id'];
            $aName[$nIdx] = $aProgramas[$nIdx]['Programa']['nombre']; 
        ?>
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-cog"></i>&nbsp;<?php echo $aSituacion[$nIdx]['Programa']['name'];?></h3>
                <div class="box-tools pull-right">
                    <button type="button" id="Exportar<?php echo $nIdx;?>" class="btn btn-box-tool btnExport" title="Exportar A Excel">
                        <i class="fa fa-file-excel-o"></i>
                    </button>
                    <!--
                    <button type="button" id="XImprimir<?php echo $nIdx;?>" class="btn btn-box-tool btnPrint" data-widget="print">
                        <i class="fa fa-print"></i>
                    </button>
                    -->
                    <div class="btn-group btn-xs">
                        <button type="button" class="btn btn-default btn-xs btnPrint"><i class="fa fa-print"></i></button>
                        <button type="button" class="btn btn-default btn-xs dropdown-toggle" data-toggle="dropdown">
                                <span class="caret"></span>
                                <span class="sr-only">Toggle Dropdown</span>
                            </button>
                            <ul class="dropdown-menu" role="menu">
                                <li><a class="btnPrint" id="Imprimir<?php echo $nIdx;?>" href="#">Situaci&oacute;n</a></li>
                                <li><a id="Certificacion<?php echo $nIdx;?>" href="#">Certificaci&oacute;n</a></li>
                                <li><a id="Culminacion<?php echo $nIdx;?>" href="#">Culminaci&oacute;n</a></li>
                                <li class="divider"></li>
                                <li><a href="#">Historico</a></li>
                            </ul>
                    </div>
                    <button type="button" class="btn btn-box-tool" data-widget="collapse">
                        <i class="fa fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="box-body table-responsive no-padding">
                <table class="table table-bordered table-condensed" id="Tabla<?php echo $nIdx;?>">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tra</th>
                            <th>Grupo</th>
                            <th>C&oacute;digo</th>
                            <th>Creditos</th>
                            <th>Unidad Curricular</th>
                            <th>Nota</th>
                            <th class="text-center">Lapso</th>
                            <th class="text-center">Secci&oacute;n</th>
                        </tr>
                    </thead>
                    <tbody id="Situacion<?php echo $nIdx;?>">
                        <?php 
                            $nCont = 0; $nTotCre = 0; $nTotCreA = 0; $nAprobadas = 0;
                            $nIdxSA = 0; $nIdxPR = 0;
                            do { ?>
                            <!--
                            <?php
                                $sColor  = '';
                                $sNota   = $aSituacion[$nIdx]['Asignatura'][$nCont]['nota'];
                                $sRegla  = $aSituacion[$nIdx]['Programa']['nota_minima'];
                                $sMinima = $aSituacion[$nIdx]['Asignatura'][$nCont]['nota_minima'];
                                if (null == $sMinima && $sNota === 'A') {
                                    $sColor = "text-primary";
                                    $nTotCre += $aSituacion[$nIdx]['Asignatura'][$nCont]['creditos'];
                                    $nAprobadas++;
                                } elseif( null == $sMinima && is_numeric($sNota) && $sNota >= $sRegla) {
                                    $sColor = "text-primary";                                                                                                            
                                    $nIdxSA += $sNota * $aSituacion[$nIdx]['Asignatura'][$nCont]['creditos'];
                                    $nIdxPR += $sNota * $aSituacion[$nIdx]['Asignatura'][$nCont]['creditos'];
                                    $nTotCreA += $aSituacion[$nIdx]['Asignatura'][$nCont]['creditos'];
                                    $nTotCre += $aSituacion[$nIdx]['Asignatura'][$nCont]['creditos'];
                                    $nAprobadas++;
                                } elseif( !empty($sMinima) && is_numeric($sNota) && $sNota >= $sMinima) {
                                    $sColor = "text-primary";
                                    $nIdxSA += $sNota * $aSituacion[$nIdx]['Asignatura'][$nCont]['creditos'];
                                    $nIdxPR += $sNota * $aSituacion[$nIdx]['Asignatura'][$nCont]['creditos'];
                                    $nTotCreA += $aSituacion[$nIdx]['Asignatura'][$nCont]['creditos'];
                                    $nTotCre += $aSituacion[$nIdx]['Asignatura'][$nCont]['creditos'];
                                    $nAprobadas++;
                                } else {
                                    $sColor = "text-danger";
                                }
                                //$nTotCre += $aSituacion[$nIdx]['Asignatura'][$nCont]['creditos'];
                            ?>
                            <tr>                                
                                <td><?php echo $nCont+1 ?></td>                                
                                <td><?php echo $aSituacion[$nIdx]['Asignatura'][$nCont]['trayecto']?></td>
                                <td><?php echo $aSituacion[$nIdx]['Asignatura'][$nCont]['grupo']?></td>
                                <td><?php echo $aSituacion[$nIdx]['Asignatura'][$nCont]['codigo']?></td>
                                <td><?php echo $aSituacion[$nIdx]['Asignatura'][$nCont]['creditos']?></td>
                                <td><?php echo $aSituacion[$nIdx]['Asignatura'][$nCont]['nombre']?></td>
                                <td class="<?php echo $sColor?>">
                                    <?php echo $aSituacion[$nIdx]['Asignatura'][$nCont]['nota']?>
                                </td>
                                <td class="text-center">
                                    <?php echo $aSituacion[$nIdx]['Asignatura'][$nCont]['periodo']?>
                                </td>
                                <td class="text-center">
                                    <?php echo $aSituacion[$nIdx]['Asignatura'][$nCont]['seccion']?>
                                </td>
                            </tr>-->
                            <?php $nCont++; ?>
                        <?php } while ($nCont <= count($aSituacion[$nIdx]['Asignatura'])-1 ); ?>
                    </tbody>
                </table>
            </div>
            <div class="box-footer">
                <!--
                <table class="table table-bordered table-condensed">
                    <?php $aResult['totcre'][$nIdx] = $aIndices[$nIdx][0]; ?>
                    <tr>                        
                        <td class=" text-right" style colspan="1">Total Cr&eacute;ditos </td>
                        <td class=" text-center" style=" width:10%" colspan="1"><?php echo $aIndices[$nIdx][0] ;?></td>
                    </tr>
                    <?php $aResult['totasi'][$nIdx] = $nCont; ?>
                    <tr>
                        <td class=" text-right" style colspan="1">Total Asignaturas </td>
                        <td class=" text-center" style=" width:10%" colspan="1"><?php echo $nCont;?></td>
                    </tr>
                    <?php $aResult['creapr'][$nIdx] = $nTotCre; ?>
                    <tr>
                        <td class=" text-right" style colspan="1">Total Cr&eacute;ditos Aprobados </td>
                        <td class=" text-center" style=" width:10%" colspan="1"><?php echo $nTotCre;?></td>
                    </tr>
                    <?php $aResult['asiapr'][$nIdx] = $nAprobadas; ?>
                    <tr>
                        <td class=" text-right" style colspan="1">Total Asignaturas Aprobadas </td>
                        <td class=" text-center" style=" width:10%" colspan="1"><?php echo $nAprobadas;?></td>
                    </tr>
                    <tr>
                        <?php $ISA = $nIdxSA > 0 ? $nIdxSA / $nTotCreA : 0 ?>
                        <td class=" text-right" style colspan="1">Indice de Situaci&oacute;n Acad&eacute;mica</td>
                        <td class=" text-center" style=" width:10%" colspan="1"><?php echo number_format($ISA,4);?></td>
                    </tr>
                    <?php $IRA = $aIndices[$nIdx][1]; $aResult['indpro'][$nIdx] = $aIndices[$nIdx][1]; ?>
                    <tr>                        
                        <td class=" text-right" style colspan="1">Indice de Proceso</td>
                        <td class=" text-center" style=" width:10%" colspan="1"><?php echo number_format($IRA,4);?></td>
                    </tr>
                    <?php $nPorcentaje = ($nAprobadas * 100) / $nCont; $aResult['porapr'][$nIdx] = $nPorcentaje;?>
                    <tr>                        
                        <td class=" text-right" style colspan="1">Porcentaje Aprobado</td>
                        <td class=" text-center" style=" width:10%" colspan="1"><?php echo number_format($nPorcentaje,2)."%";?></td>
                    </tr>
                </table>
                -->
            </div>
        </div>
        <br>

        <?php $nIdx++; ?>

    <?php } while ($nIdx <= $nKeys); ?>

<?php endif; ?>

<?php echo $this->Html->script('site/tabletoexcel'); ?>

<script>
    $(document).ready(function () {
        $('.btnPrint').click(function (e) {
            let nElement = $(this).attr('id').substr(-1);
            let sElement = "Tabla" + nElement;
            let oContent = "Situacion" + nElement;
            let nFilas   = document.getElementById(oContent).rows;
            let aFilas   = new Array();
            let aSituacion = new Array();
            let aIndices = <?php echo json_encode($aResult)?>;
            let aCarrera = <?php echo json_encode($aName)?>;
            let aPrograma = { 
                nombre : aCarrera[nElement]
            };
            let aEstudiante = {
                id         : "<?php echo $estudiante['Estudiante']['id']?>",
                cedula     : "<?php echo $estudiante['Estudiante']['cedula']?>",
                nombres    : "<?php echo $estudiante['Estudiante']['nombres']?>",
                apellidos  : "<?php echo $estudiante['Estudiante']['apellidos']?>",
                expediente : "<?php echo $estudiante['Estudiante']['expediente']?>",
                name       : "<?php echo $estudiante['Estudiante']['name']?>",
            };
            // Obtengo los datos de la situacion
            for (let i = 0; i < nFilas.length; i++) {
                aFilas = { 
                    'trayecto' : nFilas[i].cells[1].innerHTML,
                    'grupo'    : nFilas[i].cells[2].innerHTML, 
                    'codigo'   : nFilas[i].cells[3].innerHTML,
                    'creditos' : nFilas[i].cells[4].innerHTML,
                    'nombre'   : nFilas[i].cells[5].innerHTML,
                    'nota'     : nFilas[i].cells[6].innerHTML.split("\n").join("").trim(),
                    'lapso'    : nFilas[i].cells[7].innerHTML,
                    'seccion'  : nFilas[i].cells[8].innerHTML
                };
                aSituacion.push(aFilas);
            }
            let aResultado = {
                totcre : aIndices['totcre'][nElement],
                totasi : aIndices['totasi'][nElement],
                creapr : aIndices['creapr'][nElement],
                asiapr : aIndices['asiapr'][nElement],
                indpro : aIndices['indpro'][nElement],
                porapr : aIndices['porapr'][nElement],
            };
            // Creo el Archivo PDF
            $.ajax({
                cache: false,
                type: "POST",
                url: basePath + "reportes/situacion",
                data: {
                    'Programa'   : aPrograma,
                    'Estudiante' : aEstudiante,
                    'Situacion'  : aSituacion,
                    'Resultado'  : aResultado
                },
                dataType: "text",
                beforeSend: function(){
					$("#Indicador").show();
				},
                success: function (response, status, xhr) {
                    var iframe = document.createElement("iframe");
                    iframe.width = '100%';
                    //iframe.height = '700px';
                    iframe.src = response;
                    $('#Contenido').hide();
                    $('#Indicador').hide();
                    $('#printFile').show();
                    $('#viewPdf').append(iframe);
                },
                error: function(jqXHR, textStatus, errorThrown){
                    if (jqXHR.status === 0) {
                        showMessage('Not connect: Verify Network.');
                    } else if (jqXHR.status == 404) {
                        showMessage('Requested page not found [404]');
                    } else if (jqXHR.status == 500) {
                        showMessage('Internal Server Error [500].');
                    } else if (textStatus === 'parsererror') {
                        showMessage('Requested JSON parse failed.');
                    } else if (textStatus === 'timeout') {
                        showMessage('Time out error.');
                    } else if (textStatus === 'abort') {
                        showMessage('Ajax request aborted.');
                    } else {
                        showMessage('Uncaught Error: ' + jqXHR.responseText);
                    }
                }
            });            
            e.preventDefault();
        });
        $('.btnExport').click(function (e) { 
            let sName = $(this).attr('id');
            let nChar = sName.substr(-1);
            let sData = "Tabla" + nChar;
            let oTable = document.getElementById(sData);
            //console.log();
            //debugger;
            let sFile = "V" + "<?php echo $estudiante['Estudiante']['cedula']?>" + ".xlsx";
            TableToExcel.convert(oTable, {
                //name: `UserManagement.xlsx`,
                name: sFile,
                sheet: {
                    name: 'Rendimiento'
                }
            });
            e.preventDefault();
        });
        $('.btnCert').click(function (e) {            
            let nElement = $(this).attr('id').substr(-1);
            let sElement = "Tabla" + nElement;
            let oContent = "Situacion" + nElement;
            let nFilas   = document.getElementById(oContent).rows;
            let aFilas   = new Array();
            let aSituacion = new Array();
            let aIndices = <?php echo json_encode($aResult)?>;
            let aCarrera = <?php echo json_encode($aName)?>;
            let aPrograma = { 
                nombre : aCarrera[nElement]
            };            
            let aEstudiante = {
                id         : "<?php echo $estudiante['Estudiante']['id']?>",
                cedula     : "<?php echo $estudiante['Estudiante']['cedula']?>",
                nombres    : "<?php echo $estudiante['Estudiante']['nombres']?>",
                apellidos  : "<?php echo $estudiante['Estudiante']['apellidos']?>",
                expediente : "<?php echo $estudiante['Estudiante']['expediente']?>",
                name       : "<?php echo $estudiante['Estudiante']['name']?>",
            };
            // Obtengo los datos de la situacion
            for (let i = 0; i < nFilas.length; i++) {
                aFilas = { 
                    'trayecto' : nFilas[i].cells[1].innerHTML,
                    'grupo'    : nFilas[i].cells[2].innerHTML, 
                    'codigo'   : nFilas[i].cells[3].innerHTML,
                    'creditos' : nFilas[i].cells[4].innerHTML,
                    'nombre'   : nFilas[i].cells[5].innerHTML,
                    'nota'     : nFilas[i].cells[6].innerHTML.split("\n").join("").trim(),
                    'lapso'    : nFilas[i].cells[7].innerHTML,
                    'seccion'  : nFilas[i].cells[8].innerHTML
                };
                aSituacion.push(aFilas);
            }
            let aResultado = {
                totcre : aIndices['totcre'][nElement],
                totasi : aIndices['totasi'][nElement],
                creapr : aIndices['creapr'][nElement],
                asiapr : aIndices['asiapr'][nElement],
                indpro : aIndices['indpro'][nElement],
                porapr : aIndices['porapr'][nElement],
            };
            // Creo el Archivo PDF
            $.ajax({
                cache: false,
                type: "POST",
                url: basePath + "reportes/situacion",
                data: {
                    'Programa'   : aPrograma,
                    'Estudiante' : aEstudiante,
                    'Situacion'  : aSituacion,
                    'Resultado'  : aResultado
                },
                dataType: "text",
                beforeSend: function(){
					$("#Indicador").show();
				},
                success: function (response, status, xhr) {
                    var iframe = document.createElement("iframe");
                    iframe.width = '100%';
                    //iframe.height = '700px';
                    iframe.src = response;
                    $('#Contenido').hide();
                    $('#Indicador').hide();
                    $('#printFile').show();
                    $('#viewPdf').append(iframe);
                },
                error: function(jqXHR, textStatus, errorThrown){
                    if (jqXHR.status === 0) {
                        showMessage('Not connect: Verify Network.');
                    } else if (jqXHR.status == 404) {
                        showMessage('Requested page not found [404]');
                    } else if (jqXHR.status == 500) {
                        showMessage('Internal Server Error [500].');
                    } else if (textStatus === 'parsererror') {
                        showMessage('Requested JSON parse failed.');
                    } else if (textStatus === 'timeout') {
                        showMessage('Time out error.');
                    } else if (textStatus === 'abort') {
                        showMessage('Ajax request aborted.');
                    } else {
                        showMessage('Uncaught Error: ' + jqXHR.responseText);
                    }
                }
            });            
            e.preventDefault();
        });        
        $('.closeFrame').click(function (e) {
            $('#viewPdf').empty();
            $('#printFile').hide();
            $('#Contenido').show();
            e.preventDefault();
        });
    });
</script>

<!-- 
$('#tabla_impuestos tbody tr').each(function (index2) {

var pk = $(this).find("td").eq(0).html();
var nombre = $(this).find("td").eq(1).html();
var apellidos = $(this).find("td").eq(3).html();
if (index2>0)
showMessage(pk);
});    
-->