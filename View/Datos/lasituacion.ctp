<?php echo $this->element('Datos/ficha',array('estudiante' => $estudiante, 'showOptions' => true));?>

<div class="progress progress-striped oculto" id="Indicador">
    <div class="progress-bar progress-bar-success" role="progressbar" style="width:100%">100%</div>
</div>

<div id="Contenido">

    <?php if( count($historicos) > 0) : ?>

    <?php
        $nProg = 0;
        $aName = array();
        $nKeys = count($aProgramas);
        while ($nProg < $nKeys) {
            $nPrograma = $aProgramas[$nProg]['EstudiantePrograma']['programa_id']; 
            $aName[$nProg] = $aProgramas[$nProg]['Programa']['nombre']; ?>
            <div class="box box-primary">
                <div class="box-header">
                    <h3 class="box-title"><i class="fa fa-cog"></i>&nbsp;<?php echo $aName[$nProg];?></h3>
                    <div class="box-tools pull-right">
                        <button type="button" id="Exportar<?php echo $nProg;?>"class="btn btn-box-tool btnExport" title="Exportar A Excel">
                            <i class="fa fa-file-excel-o"></i>
                        </button>
                        <button type="button" id="Imprimir<?php echo $nProg;?>" class="btn btn-box-tool btnPrint" data-widget="print">
                            <i class="fa fa-print"></i>
                        </button>
                        <button type="button" class="btn btn-box-tool" data-widget="collapse">
                            <i class="fa fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="box-body table-responsive no-padding">
                    <table class="table table-hover table-bordered table-condensed table-striped" id="Tabla<?php echo $nProg;?>">
                        <?php 
                            $nIdx  = 0;
                            $nRow  = 1;
                            $nCont = count($historicos);
                            $nTotalCre = 0; $nTotalCreA = 0; $nTotalAsi = 0; $nTotalAsiA = 0;                        
                        ?>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tra</th>
                                <th>Grupo</th>
                                <th>C&oacute;digo</th>
                                <th>Creditos</th>
                                <th>Unidad Curricular</th>
                                <th>Nota</th>
                                <th>Lapso</th>
                                <th>Secci&oacute;n</th>
                            </tr>
                        </thead>
                        <tbody id="Situacion<?php echo $nProg;?>">
                        <?php
                            do {
                                if( $historicos[$nIdx]['Programa']['id'] == $nPrograma ) {

                                    if( $historicos[$nIdx]['Historico']['calificacion'] == 'A'){
                                        $cColor = "text-primary";
                                    }elseif( $historicos[$nIdx]['Historico']['calificacion'] >= $historicos[$nIdx]['Periodo']['nota_minima'] ){
                                        $cColor = "text-primary";
                                    }else{
                                        $cColor = "text-danger";
                                    }

                                    if( $historicos[$nIdx]['Historico']['calificacion'] == 'A' ){
                                        $nTotalAsiA ++;
                                        $nTotalCreA += $historicos[$nIdx]['Asignatura']['creditos'];
                                    } elseif( $historicos[$nIdx]['Historico']['calificacion'] >= $historicos[$nIdx]['Periodo']['nota_minima']){
                                        $nTotalAsiA ++;
                                        $nTotalCreA += $historicos[$nIdx]['Asignatura']['creditos'];
                                    }
                                    $nTotalAsi++;
                                    $nTotalCre += $historicos[$nIdx]['Asignatura']['creditos'];
                                ?>
                                <?php if( $historicos[$nIdx]['Historico']['calificacion'] == "A" || $historicos[$nIdx]['Historico']['calificacion'] >= $historicos[$nIdx]['Periodo']['nota_minima']) : ?>
                                    <tr id="<?php echo $nRow; ?>">
                                        <td><?php echo $nRow; ?></td>
                                        <td><?php echo $historicos[$nIdx]['Trayecto']['codigo'];?></td>
                                        <td></td>
                                        <td><?php echo $historicos[$nIdx]['Asignatura']['codigo'];?></td>
                                        <td><?php echo $historicos[$nIdx]['Asignatura']['creditos'];?></td>
                                        <td><?php echo $historicos[$nIdx]['Asignatura']['nombre'];?></td>
                                        <td class="<?php echo $cColor;?>">
                                            <?php echo $historicos[$nIdx]['Historico']['calificacion'];?>
                                        </td>
                                        <td><?php echo $historicos[$nIdx]['Periodo']['codigo'];?></td>
                                        <td><?php echo $historicos[$nIdx]['Historico']['seccion'];?></td>
                                        <?php $nRow++; ?>
                                    </tr>
                                <?php endif; ?>
                            <?php }
                                $nIdx++;
                            } while ($nIdx < $nCont);
                        ?>
                        </tbody>
                    </table>
                </div>
                <div class="box-footer">
                    <table class="table table-hover table-bordered table-condensed table-striped">
                        <tr>
                            <td class=" text-right" style colspan="1">Total Cr&eacute;ditos </td>
                            <td class=" text-center" style=" width:51" colspan="1"><?php echo $nTotalCre;?></td>
                        </tr>
                        <tr>
                            <td class=" text-right" style colspan="1">Total Asignaturas </td>
                            <td class=" text-center" style=" width:51" colspan="1"><?php echo $nTotalAsi;?></td>
                        </tr>
                        <tr>
                            <td class=" text-right" style colspan="1">Total Cr&eacute;ditos Aprobados </td>
                            <td class=" text-center" style=" width:51" colspan="1"><?php echo $nTotalCreA;?></td>
                        </tr>
                        <tr>
                            <td class=" text-right" style colspan="1">Total Asignaturas Aprobadas </td>
                            <td class=" text-center" style=" width:51" colspan="1"><?php echo $nTotalAsiA;?></td>
                        </tr>
                    </table>
                    <?php $nTotalCre = 0; $nTotalCreA = 0; $nTotalAsi = 0; $nTotalAsiA = 0; ?>
                </div>
            </div>
            <?php $nProg++;
        }
    ?>

    <?php else: ?>

        <div class="box box-default box-solid">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-cog">&nbsp;Situaci&oacute;n Acad&eacute;mica</i></h3>
            </div>
            <div class="box-body table-responsive no-padding">
            <table class="table table-hover table-bordered table-condensed table-striped">
                    <tr>
                        <th>No</th>
                        <th>Grupo</th>
                        <th>C&oacute;digo</th>
                        <th>Creditos</th>
                        <th>Unidad Curricular</th>
                        <th>Nota</th>
                        <th>Lapso</th>
                        <th>Secci&oacute;n</th>
                    </tr>
                    <tr>
                        <td class="text-center" colspan="8"><h4>No Hay informaci&oacute;n</h4></td>
                    </tr>
                </table>
            </div>
            <div class="box-footer"></div>
        </div>

    <?php endif; ?>

</div>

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
            let aCarrera = <?php echo json_encode($aName)?>;
            let aPrograma = { 
                nombre : aCarrera[nElement]
            };
            let aEstudiante = {
                id         : "<?php echo $estudiante['Estudiante']['id'];?>",
                cedula     : "<?php echo $estudiante['Estudiante']['cedula'];?>",
                nombres    : "<?php echo $estudiante['Estudiante']['nombres'];?>",
                apellidos  : "<?php echo $estudiante['Estudiante']['apellidos'];?>",
                expediente : "<?php echo $estudiante['Estudiante']['expediente'];?>",
                name       : "<?php echo $estudiante['Estudiante']['name'];?>",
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
            // Creo el Archivo PDF
            $.ajax({
                cache: false,
                type: "POST",
                url: basePath + "reportes/situacion",
                data: {
                    'Programa'   : aPrograma,
                    'Estudiante' : aEstudiante,
                    'Situacion'  : aSituacion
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