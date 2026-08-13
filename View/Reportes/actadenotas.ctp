<div class="box box-default box-solid">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-print"></i>&nbsp;Acta de Notas</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<button type="button" class="btn btn-box-tool" id="goBack" title="Cerrar">
				<i class="fa fa-sign-out"></i>
			</button>
        </div>
    </div>
	<?php echo $this->Form->create(false,array(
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
		'class' => 'form-horizontal', 'id' => 'formActas'));
	?>
    <div class="box-body">
        <fieldset>
            <?php
                echo $this->Form->input('programa_id',array(
                    'label' => 'P.N.F. a Consultar',
                    'type' => 'select', 'options' => $aProgramas, 'empty' => '',
                    'class' => 'form-control select2', 'required' => 'required'
                ));
                echo $this->Form->input('periodo_id',array(
                    'label' => 'Per&iacute;odo a Reportar',
                    'type' => 'select', 'options' => $aPeriodos, 'empty' => '',
                    'class' => 'form-control select2', 'required' => 'required'
                ));
                echo $this->Form->input('asignatura_id',array(
                    'label' => 'Asignatura',
                    'type' => 'select', 'options' => $aMaterias, 'empty' => '',
                    'class' => 'form-control select2', 'required' => 'required'
                ));
                echo $this->Form->input('docente_id',array(
                    'label' => 'Docente / Facilitador',
                    'type' => 'select', 'options' => $aDocentes, 'empty' => '',
                    'class' => 'form-control select2', 'required' => 'required'
                ));
                echo $this->Form->input('seccion',array(
                    'label' => 'Secci&oacute;n',
                    'type' => 'select', 'options' => $aSecciones, 'empty' => '',
                    'class' => 'form-control select2'
                ));                
            ?>
        </fieldset>
    </div>
    <div class="box-footer">
        <?php echo $this->Form->button('<i class="fa fa-print"></i>&nbsp;Generar',
			array('type' => 'submit','class'=>'btn btn-success btn-flat pull-left','escape'=>false));
		?>
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cerrar',
			array('controller' => 'pages','action' => 'index'),
			array('class' => 'btn bg-maroon btn-flat pull-right','escape' => false)); 
		?>
    </div>
	<?php echo $this->Form->end() ?>
</div>
<script>
    $(document).ready(function () {
        $('.select2').val('').trigger("change");
        $('#programa_id').change(function (e) { 
            let nPrograma = $('#programa_id').val();
            $.ajax({
                type: "POST",
                url: basePath + "asignaturas/getAsignaturaInPrograma",
                data: {'nPrograma' : nPrograma},
                dataType: "json",
                beforeSend: function() {
                    $('#resultado').show();
                },
                success: function (response) {
                    $.each(response, function (nKey, sValue) { 
                        $('#asignatura_id').append('<option value=' + nKey + '>' + sValue + '</option>');
                    });
                }
            });
            e.preventDefault();
        });
        $('#docente_id').change(function (e) {
            let nPeriodo = $('#periodo_id').val();
            let nAsignat = $('#asignatura_id').val();
            $.ajax({
                type: "POST",
                url: basePath + "reportes/getSeccionNotaCargada",
                data: {
                    'nPeriodo' : nPeriodo,
                    'nAsignat' : nAsignat
                },
                dataType: "json",
                beforeSend: function() {
                    $('#resultado').show();
                },
                success: function (response) {
                    $.each(response, function (nKey, sValue) { 
                        $('#seccion').append('<option value=' + sValue + '>' + sValue + '</option>');
                    });
                }
            });            
            e.preventDefault();            
        });
    });
</script>