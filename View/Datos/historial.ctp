<?php echo $this->element('Datos/ficha',array('estudiante' => $estudiante, 'showOptions' => true)); ?>
<div class="box box-primary" id="Calificador">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-edit"></i>&nbsp;Cargar Notas</h3>
		<div class="box-tools pull-right">
			<?php echo $this->Html->link("<i class=\"fa fa-file\"></i>","#",
				//array("action" => "add"),
				array("class" => "btn btn-box-tool btn-Califica","title" => "Nuevo",
				"escape" => false));
			?>			
			<button type="button" class="btn btn-box-tool" data-widget="collapse">
                <i class="fa fa-minus"></i>
            </button>
		</div>
	</div>
	<div class="box-body table-responsive no-padding">
		<table class="table table-bordered table-hover table-condensed" id="TableNotas">
			<thead>
				<tr>
					<th>No.</th>
					<th>Trayecto</th>
					<th>Per&iacute;odo</th>
					<th>Asignatura</th>
					<th>Nombre de la Asignatura</th>
					<th class="text-center">Calificaci&oacute;n</th>				
					<th class="text-center">Secci&oacute;n</th>
					<th class="text-center">Responsable</th>
					<th class="text-center">Opci&oacute;n</th>
				</tr>
			</thead>
			<tbody id="Historial"></tbody>
		</table>
	</div>
	<div class="box-footer">
		<?php echo $this->Html->link('<i class="fa fa-database"></i>&nbsp;Cargar Nota','#',
			array('id' => 'RegistraNota', 'class' => 'btn bg-olive', 'escape' => false));
		?>
	</div>
</div>
<!-- Carga de Nota -->
<?php echo $this->element('Datos/carganotas');?>
<!-- Carga de Nota -->
<script>
	$(document).ready(function () {
		let lAppend = false;
		let nPrograma = "<?php echo $aPrograma['Programa']['id']?>";
		showHistorico();
		cargaMalla(nPrograma);
		$('#programa_id').val("<?php echo $aPrograma['Programa']['id']?>");
		$('.btn-Califica, #RegistraNota').click(function (e) {
			lAppend = true;
			$('#Operacion').text("Registrar Nota");
			$('#cargaNotas').modal('show');
			e.preventDefault();
		});
		$('#CloseModal').click(function (e) {
			resetForm();
			$('#cargaNotas').modal('hide');
			e.preventDefault();
		});
		$("#NotaHistorico").submit(function (e) {
			e.preventDefault();
			let cUrl = lAppend === false ? "historicos/cambianota" : "historicos/calificar" ;
			let lRetVal = confirmaGrabar();
			if (lRetVal instanceof Promise) { 
				lRetVal.then( response => {
					if(response){
						$.ajax({
							cache:false,
							type: "POST",
							url: basePath + cUrl,
							data: $('#NotaHistorico').serialize(),
							dataType: "json",
							beforeSend: function() {
								$('#resultado').show();
							},
							success: function (response) {
								if(response){
									showMessage('Datos registrados correctamente');
									showHistorico();
									resetForm();
									if (lAppend === false) {
										$('#cargaNotas').modal('hide');
									}
								}
							},
							error: function (jqXHR, textStatus) {
								showMessage("Error al grabar la nota","error");
							}						
						});
						$('#resultado').hide();
					}else{
						showMessage('No se registraron cambios')
					}
				});
			}
		});
		function resetForm(){
			lAppend = false;			
			$('#Operacion').text("");
			$('#NotaHistorico').trigger('reset');
			$('.select2').val(null).trigger("change");
		}
		function cargaMalla(nPrograma){
			$.ajax({
				type: "POST",
				url: basePath + "datos/getMalla/",
				data: {'nPrograma' : nPrograma},
				dataType: "json",
				beforeSend: function(){				
					$("#resultado").show();
				},
				success: function (response) {
					if(response){
						let nLen = response.length;
						for (let i = 0; i < nLen; i++) {						
							let nId = response[i]['Asignatura']['id'];
							let sName = response[i][0]['name'];
							$("#AsignaturaId").append("<option value='"+nId+"'>"+sName+"</option>");
						}
					} else {
						Swal.fire({
							title: "No existen Asignaturas asocidas a este programa",
							text: "<?php echo Configure::read('Sistema.Siglas');?>",
							icon: "warning"
						});
					}
				}
			});
		}
	});
	function showHistorico(){
		$.ajax({
			type: "POST",
			url: basePath + "datos/cargahistorial",
			data: {
				'nEstudiante' : "<?php echo $estudiante['Estudiante']['id']?>",
				'nProgramaId' : "<?php echo $aPrograma['Programa']['id']?>",
			},
			dataType: "json",
			beforeSend: function(){
				let nFilas = $('#TableNotas').find('tbody tr').length;
				$("#resultado").show();
				if (nFilas > 0) {
					$("#Historial").empty();
				}				
			},
			success: function (response) {
				let nRow = 1;
				let aFilas = '';
				if ( response.length > 0 ) {
					response.forEach(aRow => {
						aFilas += `
							<tr id="${nRow}">
								<td>${nRow}</td>
								<td>${aRow.Trayecto.codigo}</td>
								<td>${aRow.Periodo.codigo}</td>
								<td>${aRow.Asignatura.codigo}</td>
								<td>${aRow.Asignatura.nombre}</td>
								<td class="text-center">${aRow.Historico.calificacion}</td>
								<td class="text-center">${aRow.Historico.seccion}</td>
								<td class="text-center">${aRow.Historico.responsable}</td>
								<td class="text-center">
									<?php echo $this->Html->link('<li class="fa fa-edit"></li>','#',
										array(
											'class' => 'btn btn-info btn-xs btnEdit',
											'onclick' => 'editRow.call(this)','id' => '${aRow.Historico.id}',
											'escape' => false)
										);
									?>&nbsp;
									<!-- "javascript:removeRow(\${aRow.Historico.id})",-->
									<?php echo $this->Html->link('<li class="fa fa-trash"></li>','#',									
										array(
											'class'=>'btn btn-danger btn-xs btnRemov',
											'onclick' => 'removeRow.call(this)', 'id' => '${aRow.Historico.id}',
											'escape'=>false)
										);
									?>
								</td>
							</tr>`
							nRow++;
						});
				} else {
					aFilas = `
						<tr>
							<td colspan="8" class="text-center"><h4>No hay Informaci&oacute;n...</h4></td>
						</tr>`
				}
				$("#Historial").html(aFilas);
				$('#resultado').hide();
			}
		});
	}
	function editRow() {
		lAppend = false;
		let nId = $(this).attr('id');
		let aCols = $(this)[0].parentElement.parentElement;		
		$.ajax({
			type: "POST",
			cache: false,
			url: basePath + "historicos/getNotaHistorica",
			data: {'nId' : nId},
			dataType: "json",
			success: function (response) {
				$('#id').val(nId);
				$("#periodo_id").select2().val(response.Historico.periodo_id).trigger("change");
				$("#AsignaturaId").select2().val(response.Historico.asignatura_id).trigger("change");
				$('#seccion').val(response.Historico.seccion);
				$('#calificacion').val(response.Historico.calificacion);
				$('#Operacion').text("Modificar Nota");
				$('#cargaNotas').modal('show');
			},
			error: function(){}
		});
	}
	function removeRow() {
		let nId = $(this).attr('id');
		let lRetVal = confirmaBorrar();
		if (lRetVal instanceof Promise) { 
			lRetVal.then( response => {
				if(response){
					$.ajax({
						cache:false,
						type: "POST",
						url: basePath + "historicos/eliminarnota",
						data: {'nId' : nId},
						dataType: "json",
						beforeSend: function() {
							$('#resultado').show();
						},
						success: function (response) {
							showMessage('Registro Eliminado');
							$(this).closest('tr').remove();
							showHistorico()
							$('#resultado').hide();
						}
					});					
				}else{
					showMessage('No se registraron cambios');
				}
			});
		}
	}
</script>
