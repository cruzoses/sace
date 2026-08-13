<div class="box box-default box-solid">

	<div class="box-header with-border">

		<h3 class="box-title"><i class="fa fa-book"></i>&nbsp;Regitrar Estudiante en Curso</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<?php echo $this->Html->link('<i class="fa fa-close"></i>',
				array('action' => 'index',$aRegistro[0]['Estudiante']['id']),
				array('class'=>'btn btn-box-tool','title'=>'cerrar','escape'=>false));
            ?>
		</div>

	</div>

	<?php echo $this->Form->create('EstudianteCurso',array(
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

	<div class="box-body">

		<fieldset>			
			<?php
				echo $this->Form->hidden('sede_id',array('value' => $nSedeId));
				echo $this->Form->hidden('estudiante_id',array('value' => $aRegistro[0]['Estudiante']['id']));
				echo $this->Form->hidden('programa_id',array('value' => $aPrograma['Programa']['id']));
				echo $this->Form->input('Estudiante.nombre',array(
					'label' => 'Estudiante', 'readonly' => true,
					'value' => $aRegistro[0]['Estudiante']['name']
				));
				echo $this->Form->input('Programa.nombre',array(
					'label' => 'Programa', 'readonly' => true,'value' => $aPrograma['Programa']['name']
				));
				echo $this->Form->input('periodo_id',array(
                    'label' => 'Período','type' => 'select', 'options' => $aPeriodos,'empty' => '',
                    'class' => 'form-control select2', 'required' => 'required'
                ));
				echo $this->Form->input('trayecto_id',array(
                    'label' => 'Trayecto','type' => 'select', 'options' => $aTrayectos,'empty' => '',
                    'class' => 'form-control select2', 'required' => 'required'
                ));
				echo $this->Form->input('seccion',array(
                    'label' => 'Sección', 'type' => 'select', 'options' => $aSecciones,'empty' => '',
                    'class' => 'form-control select2', 'required' => 'required'
                ));
				echo $this->Form->hidden('responsable');
			?>
		</fieldset>

		<?php echo $this->Form->hidden('contador',array('value' => '0')) ?>

		<div class="oculto" id="ofertas">
			<h4 class="box-sub-title-warning">Oferta Acad&eacute;mica</h4>
			<table class="table table-condensed table-hover table-responsive" id="tableOferta">
				<thead>
					<tr>
						<th class="text-center">
							<input type="button" value="Todos" id="SelectAll" class="btn btn-success btn-xs">
						</th>
						<th class="text-center">Sección</th>
						<th>Control</th>
						<th>C&oacute;digo</th>
						<th>Nombre de la Unidad Curricular</th>
						<th class="text-center">Cr&eacute;ditos</th>
						<th class="text-center">Trayecto</th>
						<th>Oferta</th>
					</tr>
				</thead>
				<tbody id="Asignaturas"></tbody>
				<tfoot>
				</tfoot>
			</table>
		</div>
	</div>
	
	<div class="box-footer">
		<?php echo $this->Form->button('<i class="fa fa-save"></i>&nbsp;Guardar',
			array('type' => 'submit','id' => 'btnSave','class'=>'btn btn-success btn-flat pull-left','escape'=>false)); 
        ?>
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Volver',
			array('action' => 'index',$aRegistro[0]['Estudiante']['id']),
			array('class' => 'btn bg-maroon btn-flat pull-right','escape' => false)); 
        ?>
	</div>
	<?php echo $this->Form->end() ?>

</div>

<script type="text/javascript">
	
	$(document).ready(function () {
		var nSelect = 0;
		$('.select2').val(null).trigger("change");
		$('#EstudianteCursoContador').val(nSelect);

		$('#EstudianteCursoPeriodoId').change(function (e) { 
			let nSede     = $('#EstudianteCursoSedeId').val();
			let nPrograma = $('#EstudianteCursoProgramaId').val();
			let nPeriodo  = $(this).val();
			if( nPeriodo != ''){
				muestraTrayectos(nSede,nPeriodo,nPrograma);
				muestraSecciones(nSede,nPeriodo,nPrograma);
			}
			e.preventDefault();
		});

		$('#EstudianteCursoSeccion').change(function (e) { 
			let sSeccion  = $(this).val();
			let nSede     = $('#EstudianteCursoSedeId').val();
			let nPeriodo  = $('#EstudianteCursoPeriodoId').val();
			let nPrograma = $('#EstudianteCursoProgramaId').val();
			let nTrayecto = $('#EstudianteCursoTrayectoId').val();
			let nEstudiante = $('#EstudianteCursoEstudianteId').val();
			if( sSeccion != ''){
				muestraOferta(nSede,nEstudiante,nPeriodo,nPrograma,nTrayecto,sSeccion);
				$('#ofertas').show();
			} else {
				$('#ofertas').hide();
			}
			e.preventDefault();
		});

		$("#SelectAll").click(function (e) {
			$("input[type=checkbox]").prop("checked",true);
			contarSeleccion();
			e.preventDefault();
		});

		$(".chkbox").click(function(){
			$('.chk-box').attr('checked', this.checked)
			contarSeleccion();
 		});

		$('#btnSave').click(function (e) { 
			e.preventDefault();
			let aSeleccion = new Array();
			$('input[type=checkbox]:checked').each(function() {
				//aSeleccion.push($(this).val());
				let aFila = {
					EstudianteId      : $('#EstudianteCursoEstudianteId').val(),
					ProgramaId        : $('#EstudianteCursoProgramaId').val(),
					PeriodoId         : $('#EstudianteCursoPeriodoId').val(),
					AsignaturaControl : $(this).parents("tr").find("td").eq(2).html(),
					AsignaturaCodigo  : $(this).parents("tr").find("td").eq(3).html(),
					AsignaturaNombre  : $(this).parents("tr").find("td").eq(4).html(),
					AsignaturaCredito : $(this).parents("tr").find("td").eq(5).html(),
					TrayectoId        : $(this).parents("tr").find("td").eq(6).html(),
					CursoId           : $(this).parents("tr").find("td").eq(7).html(),
				};
				aSeleccion.push(aFila);
			});
			if( $('#EstudianteCursoContador').val() == 0){
				showMessage('Verifique la seleccioón');
				return false;
			}
			let lRetVal = confirmaGrabar();
			if(lRetVal instanceof Promise){
				lRetVal.then( response => {					
					if(response){
						$.ajax({
							type: "POST",
							url: basePath + "estudiante_cursos/grabarinscripcion",
							data: {'Oferta' : aSeleccion},
							dataType: "json",
							success: function (response) {
								if(response){
									let nId = $('#EstudianteCursoEstudianteId').val();
									window.location.href = basePath + "inscripcion/" + nId;
									showMessage("Datos Gragados");
								}else{
									showMessage("Error al grabar");
								}
							}
						});
					}
				});
			}
		});
	});

	function muestraTrayectos(nSede,nPeriodo,nPrograma){		
		$.ajax({
			type: "POST",
			cache: false,
			url: basePath + "estudiante_cursos/trayectos",			
			data: { 'nSede' : nSede, 'nPeriodo' : nPeriodo, 'nPrograma' : nPrograma,},
			dataType: "json",
			success: function (response) {
				if( false != response ){
					$("#EstudianteCursoTrayectoId").append('<option></option>');
                	$.each(response, function(key, value) {
                    	$("#EstudianteCursoTrayectoId").append('<option value="' + key + '">' + value +'</option>');
                	});
				} else {
					showMessage("No hay ofertas registradas")
				}
			}			
		});
	}

	function muestraSecciones(nSede,nPeriodo,nPrograma){
		$.ajax({
			type: "POST",
			cache: false,
			url: basePath + "estudiante_cursos/secciones",			
			data: { 'nSede' : nSede, 'nPeriodo' : nPeriodo, 'nPrograma' : nPrograma,},
			dataType: "json",
			success: function (response) {
				$("#EstudianteCursoSeccion").append('<option></option>');
                $.each(response, function(key, value) {
                    $("#EstudianteCursoSeccion").append('<option value="' + value + '">' + value +'</option>');
                });
			}
		});
	}

	function muestraOferta(nSede,nEstudiante,nPeriodo,nPrograma,nTrayecto,sSeccion){
		$.ajax({
			type: "POST",
			url: basePath + "estudiante_cursos/oferta",
			data: {
				'nSede' : nSede, 'nPeriodo' : nPeriodo, 'nPrograma' : nPrograma,
				'nEstudiante' : nEstudiante, 'nTrayecto' : nTrayecto,
				'sSeccion' : sSeccion
			},
			dataType: "html",
			beforeSend: function(){
				let nFilas = $('#tableOferta').find('tbody tr').length;
				if (nFilas > 0) {
					$("#Asignaturas").empty();
				}				
			},
			success: function (response) {
				$("#Asignaturas").html(response);
			}
		});
	}

	function toggle(source) { 
		let contador = $('#EstudianteCursoContador').val();
		let checkboxes = document.querySelectorAll('input[type="checkbox"]');
        for (let i = 0; i < checkboxes.length; i++) { 
            if (checkboxes[i] != source){
				checkboxes[i].checked = source.checked; 
			}
        }
		nSelect = $('input:checkbox:checked').length;
		$('#EstudianteCursoContador').val(nSelect)
    }

	function contarSeleccion(){
		let nCont = $('input:checkbox:checked').length;
		if( null != nCont){
			nSelect = nCont;
			$('#EstudianteCursoContador').val(nSelect)
		}
	}

</script>