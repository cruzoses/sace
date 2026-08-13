<div class="box box-warning">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-cogs"></i>&nbsp;Generar Histórico</h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>            
			<?php echo $this->Html->link('<i class="fa fa-sign-out"></i>',
				array('controller' => 'datos','action' => 'view',$aEstudiante['Estudiante']['id']),
				array('class' => 'btn btn-box-tool', 'title' => 'cerrar', 'escape' => false));
			?>
        </div>
    </div>
    <div class="box-body no-padding">
        <table class="table table-bordered table-condensed text-center">
            <tr>                
                <th class="bg-gray">Datos del Estudiante</th>
                <th class="bg-gray">Documento Identidad</th>
                <th class="bg-gray">Expediente</th>
            </tr>
            <tr>
                <td><?php echo $aEstudiante['Estudiante']['name'];?></td>
                <td><?php echo $this->Decorate->FNC($aEstudiante['Estudiante']['cedula']);?></td>
                <td>
                    <?php echo $this->Html->link($this->Decorate->FNE($aEstudiante['Estudiante']['expediente']),
                        array('controller' => 'datos', 'action' => 'view',$aEstudiante['Estudiante']['id']),
                        array('class' => 'btn btn-default btn-xs'));
                    ?>
                </td>                
            </tr>
        </table>
        <h3 class="box-sub-title-info"><i class="fa fa-calendar"></i>&nbsp;Lapso Académico</h3>
        <?php echo $this->Form->create(false,array(
            'url' => array('controller' => 'datos','action' => 'procesanotas'),
            'inputDefaults' => array(
                'wrapInput' => false,
                'format' => array('before', 'label', 'between', 'input', 'error', 'after'),
                'div' => array('class' => 'form-group'),
                'class' => 'form-control',
                'label' => array('class' => 'col-md-2 control-label'),
                'between' => '<div class="col-md-10">',
                'after' => '</div>',
                'error' => array('attributes' => array('wrap' => 'span', 'class' => 'help-inline')),
            ),
		    'class' => 'form-horizontal'));
	    ?>
        <fieldset>
            <?php 
                echo $this->Form->input('programa_id',array('label' => 'Programa / Carrera','type' => 'select', 
                    'options' => $aProgramas, 'required' => 'required',
                    'empty' => '', 'class' => 'form-control select2', 'style' => 'width:95%' )
                );
                echo $this->Form->input('periodo_id',array('label' => 'Lapso Académio','type' => 'select', 
                    'options' => $aPeriodos, 'required' => 'required',
                    'empty' => '', 'class' => 'form-control select2','style' => 'width:95%' )
                );
                echo $this->Form->input('asignatura_id',array('label' => 'Unidad Curricular','type' => 'select', 
                    'options' => array(), 'empty' => '', 
                    'class' => 'form-control select2','style' => 'width:95%' )
                );
                echo $this->Form->hidden('estudiante_id',array('value' => $aEstudiante['Estudiante']['id']));
            ?>
        </fieldset>
        <div id="procesando" class="text-center oculto">
            <?php echo $this->Html->image('Site/load.gif') ?>
        </div>
    </div>
    <div class="box-footer">
        <?php echo $this->Form->button('<i class="fa fa-cog"></i>&nbsp;Procesar',array('type' => 'button',
            'class'=>'btn btn-success btn-flat pull-left','id' => 'btnProcesa','escape'=>false));
		?>
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cancelar',
			array('action' => 'view',$aEstudiante['Estudiante']['id']),
			array('class' => 'btn bg-maroon btn-flat pull-right','escape' => false)); 
		?>			
    </div>
    <?php echo $this->Form->end()?>
</div>
<div id="procesohistorico"></div>
<script type="text/javascript">
    $(document).ready(function () {
        $('.select2').val(null).trigger("change");
        $('#periodo_id').change(function (e) { 
            e.preventDefault();
            let nEstudiante = $('#estudiante_id').val();
            let nPrograma = $('#programa_id').val();
            let nPeriodo = $('#periodo_id').val();
            let nAsignatura = $('#asignatura_id').val();
            $('#asignatura_id').empty();
            $.ajax({
                type: "POST",
                url: basePath + "datos/getInscripciones",
                data: {'nEstudiante' : nEstudiante, 'nPrograma' : nPrograma, 'nPeriodo' : nPeriodo},
                dataType: "json",
                success: function (response) {
                    $("#asignatura_id").append('<option></option>');
                    $.each(response, function(key, value) {
                        $("#asignatura_id").append('<option value="' + key + '">' + value +'</option>');
                    });
                }
            });
        });
        $('#btnProcesa').click(function (e) { 
            nId = "<?php echo $aEstudiante['Estudiante']['id']?>";
            nPeriodo = $('#periodo_id').val();
            nPrograma = $('#programa_id').val();
            nAsignatura = $('#asignatura_id').val();
            if (nPeriodo == '' || nPrograma == '') {
                showMessage('Completa la selección');
                return false;
            }
            $("#procesando").show();
            $('#procesanotasForm').submit();
            /*
            $.ajax({
                type: "POST",
                url: basePath + "datos/procesanotas",
                data: {'nId' : nId, 'nPeriodo' : nPeriodo, 'nPrograma' : nPrograma},
                dataType: "text",
                beforeSend: function () {
                    $("#procesando").show();
                },
                success: function (response){
                    $("#procesando").hide();
                    window.location.href = basePath + "datos/rendimiento?EstudianteId=" + response;
                }
            });
            */
            e.preventDefault();            
        });
    });
</script>