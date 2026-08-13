<?php $nIdx = 0; ?>
<div class="box box-info">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-cogs"></i>&nbsp;Generar Histórico</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<?php echo $this->Html->link('<i class="fa fa-sign-out"></i>',
				array('controller' => 'historicos','action' => 'index'),
				array('class'=>'btn btn-box-tool','title'=>'cerrar','escape'=>false));
			?>
        </div>
    </div>
    <div class="box-body table-responsive no-padding">
        <table class="table table-bordered table-condensed text-center">
			<tr>
				<th class="bg-gray">Período</th>
                <th class="bg-gray">Sede</th>
                <th class="bg-gray">Programa</th>
                <th class="bg-gray">Trayecto</th>
				<th class="bg-gray">Cursos A Procesar</th>
				<th class="bg-gray">Procesados</th>
			</tr>
			<tr>
				<td><?php echo h($sPeriodo);?></td>
                <td><?php echo h($sSede);?></td>
                <td><?php echo h($sPrograma);?></td>
                <td><?php echo h($sTrayecto);?></td>
				<td><?php echo count($aEstudiantes);?></td>
				<td><span id="done">0</span></td>
			</tr>
            <tr>
                <td colspan="6">
                    <div id="progreso" class="col-sm-12 oculto">
                        <h3>Generando Históricos Estudiantes...</h3>
                        <div class="progress">
                            <div class="progress-bar progress-bar-primary progress-bar-striped active" role="progressbar" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" data-progress="0" style="width: 0%;">0%</div>
                        </div>
                    </div>
                </td>
            </tr>
		</table>
    </div>
    <div class="box-footer" id="ToolBar">
        <?php echo $this->Html->link('<i class="fa fa-cogs"></i>&nbsp;Procesar','#',
            array('onclick' => 'ProcesarDatos(1);return false;',
                'class' => 'btn btn-success btn-sm pull-left','escape' => false)
            ); 
        ?>
        <?php echo $this->Html->link('<i class="fa fa-close"></i>&nbsp;Cerrar',
            array('controller' => 'historicos','action' => 'index'),
            array('class' => 'btn btn-danger btn-sm pull-right','escape' => false)); 
        ?>
    </div>
</div>

<script type="text/javascript">

    const nRecord = <?php echo count($aEstudiantes)?>;
    const aResult = <?php echo json_encode($aEstudiantes)?>;

    function ProcesarDatos(nStart){        

        if( confirm('Ejecutar el Proceso') == true ){

            Ejecutar(nStart);

        }else{

            $('#progreso').hide();
        }
    }

    function Ejecutar( nStart ){
        var nIdx = nStart - 1;
        var nPeriodo  = aResult[nIdx]['EstudianteCurso']['periodo_id'];
        var nPrograma = aResult[nIdx]['EstudianteCurso']['programa_id'];
        var nEstudiante = aResult[nIdx]['EstudianteCurso']['estudiante_id'];
        console.log(nStart);
        if ( nStart == 1) {
            $('#progreso').show();
            $('#ToolBar').hide();
            $('#total').text(nRecord);
            $('#done').text(nStart);

            $('.progress-bar').css('width', '0%');
            $('.progress-bar').text('0%');
            $('.progress-bar').attr('data-progress', '0');
        }        
        $.ajax({
            method: 'GET',            
            url: basePath + 'alumnos/contardatos',
            dataType : 'json',
            data: { id:nStart, nTotal:nRecord, nPeriodoId:nPeriodo, nProgramaId:nPrograma, nEstudianteId:nEstudiante }
        })
        .done(function( msg ) {
            $('#done').text(msg.ejecutado);
            $('.progress-bar').css('width', msg.porcentaje + '%');
            $('.progress-bar').text( msg.porcentaje + '%' );
            $('.progress-bar').attr('data-progress', msg.porcentaje);

            if ( msg.porcentaje == 100) {

                showMessage('Proceso Competo');
                //$('#progreso').hide();
                $('#ToolBar').show();
                //let urlBase = basePath + "resultados/index";
                //window.location.href = urlBase;

            }else{

                var nCont = nStart + 1;
                Ejecutar(nCont);
            }
        });
    }    

</script>