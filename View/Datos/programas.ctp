<?php echo $this->element('Datos/ficha',array('estudiante' => $estudiante, 'showOptions' => true)); ?>

<div class="box box-warning" id="ProgramasRegistrados">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-cogs"></i>&nbsp;Programas</h3>
		<div class="box-tools pull-right">
            <!--
			<?php echo $this->Html->link('<i class="fa fa-plus"></i>&nbsp;Asignar Programa', 
				array(
					'controller' => 'estudiante_programas', 
					'action' => 'registro',$estudiante['Estudiante']['id']
				), 
				array('class' => 'btn btn-primary', 'escape' => false)); 
			?>
            -->
		</div>
    </div>
    <div class="box-body table-responsive no-padding">
        <table class="table table-bordered table-hover table-condensed" id="TablePro">
            <thead>
                <tr>
					<th>Control</th>
                    <th>C&oacute;digo</th>
                    <th>Nombre del Programa</th>
                    <th>Ingreso</th>
                    <th>Egreso</th>
                    <th class="text-center">Estatus</th>
                    <th class="text-center">Condici&oacute;n</th>
                    <th class="text-center">Opciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if( count($programas) > 0 ) : ?>
                    <?php foreach ($programas as $programa): ?>
                        <tr>
							<td>
								<?php echo $this->Html->link($programa['Programa']['id'],'#',
									array('class' => 'btn btn-default btn-xs btn-huella')
								);?>
							</td>
							<?php if( $programa['EstudiantePrograma']['activo'] && ! $programa['EstudiantePrograma']['culminado'] && $programa['Programa']['califica']) : ?>
                            	<td>
									<?php echo $this->Html->link($programa['Programa']['codigo'],
										array(
											'controller' => 'datos',
											'action' => 'historial',$estudiante['Estudiante']['id'],$programa['Programa']['id']),
										array(
											'class' => 'btn bg-orange btn-xs historial',
											'id' => $programa['Programa']['id']
										));
									?>
								</td>
							<?php else: ?>
								<td><?php echo $programa['Programa']['codigo'];?></td>
							<?php endif; ?>
                            <td><?php echo $programa['Programa']['nombre'];?></td>
                            <td><?php echo $this->Time->format('d-m-Y',$programa['EstudiantePrograma']['created']);?></td>
                            <td><?php echo $this->Time->format('d-m-Y',$programa['EstudiantePrograma']['fecha_egreso']);?></td>
                            <td class="text-center">
								<?php echo $programa['EstudiantePrograma']['culminado'] ? 'CULMINADO' : 'EN CURSO';?>
							</td>
                            <td class="text-center <?php echo $programa['EstudiantePrograma']['activo'] ? "text-success" : "text-danger"?>">
								<?php echo $programa['EstudiantePrograma']['activo'] ? 'ACTIVO' : 'INACTIVO';?>
							</td>
                            <td class="actions text-center">
                                <?php
                                    if ( $programa['EstudiantePrograma']['activo'] == 1 && $programa['EstudiantePrograma']['culminado'] == 0) {
										echo $this->Html->link('<i class="fa fa-shield"></i>','#',
                                            array(
												'id' => $programa['EstudiantePrograma']['id'],
												'class' => 'btn btn-warning btn-xs inacPro',
												'title' => 'Suspender P.N.F','escape' => false
											)
										);?>&nbsp;<?php
                                        echo $this->Html->link('<i class="fa fa-pencil"></i>',array(
                                            'controller' => 'estudiante_programas', 
                                            'action' => 'edit',$programa['EstudiantePrograma']['id']),
                                            array('class' => 'btn btn-info btn-xs','title' => 'Modificar Datos','escape' => false)
                                        );?>&nbsp;<?php
										echo $this->Html->link('<i class="fa fa-print"></i>',
										array(
											'controller' => 'reportes',
											'action' => 'constancia',$programa['EstudiantePrograma']['estudiante_id'],
											$programa['EstudiantePrograma']['programa_id']
										),
										array('class' => 'btn btn-xs bg-navy', 'title' => 'Costancia de Estudio', 'escape' => false));?>&nbsp;<?php
										echo $this->Html->link('<i class="fa fa-bank"></i>',
										array(
											'controller' => 'reportes',
											'action' => 'asistencia',$programa['EstudiantePrograma']['estudiante_id'],
											$programa['EstudiantePrograma']['programa_id']
										),
										array('class' => 'btn btn-primary btn-xs', 'title' => 'Costancia de Estudio', 'escape' => false));
                                    } elseif( $programa['EstudiantePrograma']['culminado'] == 1 ) {
                                        echo $this->Html->link('<i class="fa fa-lock"></i>',array(
                                            'controller' => 'datos', 
                                            'action' => 'programas',$estudiante['Estudiante']['id']),
                                            array('class' => 'btn btn-danger btn-xs','title' => 'Programa Completo','escape' => false)
                                        );?>&nbsp;<?php
                                        echo $this->Html->link('<i class="fa fa-print"></i>','#',
                                            array('class' => 'btn bg-olive btn-xs print','title' => 'Programa Completo','escape' => false)
                                        );?>&nbsp;<?php
										if ( $userActivo['rol_id'] <= 3) {
											echo $this->Html->link('<i class="fa fa-check"></i>','#',
                                            array('id' => $programa['EstudiantePrograma']['id'],
												'class' => 'btn btn-primary btn-xs actiPro',
												'title' => 'Ativar P.N.F','escape' => false
											));
										}
                                    } else { 
										echo $this->Html->link('<i class="fa fa-check"></i>','#',
                                            array('id' => $programa['EstudiantePrograma']['id'],
												'class' => 'btn bg-olive btn-xs actiPro',
												'title' => 'Ativar P.N.F','escape' => false
											)
										);
                                    }                                     
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="text-center"><h4>No hay informaci&oacute;n</h4></td></tr>
                <?php endif; ?>
            </tbody>
        </table>        
    </div>
	<div class="box-footer">
        <?php echo $this->Html->link('<i class="fa fa-plus"></i>&nbsp;Asignar Programa', 
			array(
				'controller' => 'estudiante_programas', 
				'action' => 'registro',$estudiante['Estudiante']['id']
			), 
			array('class' => 'btn btn-primary', 'escape' => false)); 
		?>
	</div>
</div>

<!-- Modal HTML -->
<div id="myModal" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id ="Responsable"></h3>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <p id="Contenido"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>


<script type="text/javascript">

	$(document).ready(function () {
		$('.actiPro').click(function (e) { 
			let nId = $(this).attr('id');
			activarPrograma(nId);
			e.preventDefault();			
		});
		$('.inacPro').click(function (e) { 
			let nId = $(this).attr('id');
			suspenderPrograma(nId);
			e.preventDefault();			
		});
		$('.print').click(function (e) { 
			Swal.fire({
				title: "Pensum Académico",
				text: "Usuario " + "<?php echo $userActivo['name'];?>",
				icon: "success"
			})
			e.preventDefault();			
		});
		$('.btn-huella').click(function (e) {
			$.ajax({
				type: "POST",
				url: basePath + "datos/getInscripcion",
				data: {'cedula':"<?php echo $estudiante['Estudiante']['cedula']?>"},
				dataType: "json",
				success: function (response) {
					$('#Responsable').html(response.Responsable);
					$('#Contenido').html(response.Detalle);
				}
			});
            $("#myModal").modal('show');
			e.preventDefault();			
		});
	});

	function activarPrograma(nId){
		Swal.fire({
			title: "Seguro de Activar el P.N.F.? ",
			text: "Usuario Activo: " + "<?php echo $userActivo['name'];?>",
			icon: "question",
			showCancelButton: true,
			confirmButtonColor: "#3085d6",
			cancelButtonColor: "#d33",
			confirmButtonText: "Sí, Activalo!",
			cancelButtonText: "Cancelar"
		}).then((result) => {
			if (result.isConfirmed) {
				let hRef = basePath + "datos/programas/"+"<?php echo $estudiante['Estudiante']['id'];?>";
				$.ajax({
					type: "POST",
					cache: false,
					url: basePath + "estudiante_programas/activar/",
					data: {'nId':nId},
					dataType: "json",
					beforeSend: function(){
						$("#resultado").show();
					},
					success: function (response) {
						$("#resultado").hide();
						window.location.href = hRef;
					}
				});
			}
		});
	}

	function suspenderPrograma(nId){
		Swal.fire({
			title: "Seguro de Inactivar el P.N.F.? ",
			text: "Usuario Activo: " + "<?php echo $userActivo['name'];?>",
			icon: "question",
			showCancelButton: true,
			confirmButtonColor: "#3085d6",
			cancelButtonColor: "#d33",
			confirmButtonText: "Sí, Suspendelo!",
			cancelButtonText: "Cancelar"
		}).then((result) => {
			if (result.isConfirmed) {
				let hRef = basePath + "datos/programas/"+"<?php echo $estudiante['Estudiante']['id'];?>";
				$.ajax({
					type: "POST",
					cache: false,
					url: basePath + "estudiante_programas/suspender/"+nId,
					data: {'nId':nId},
					//dataType: "json",
					beforeSend: function(){
						$("#resultado").show();
					},
					success: function (response) {
						$("#resultado").hide();
						window.location.href = hRef;
					}
				});
			}
		});
	}

	function getMalla(nProgramaId){
		$.ajax({
			type: "POST",
			cache: false,
			url: basePath + "datos/getMalla/",
			data: {
				'nProgramaId' : nProgramaId,
			},
			dataType: "json",
			beforeSend: function(){
			},
			success: function ( response ) {
				if(response){
					let nLen = response.length;
					for (let i = 0; i < nLen; i++) {
						let nId = response[i]['Asignatura']['id'];
						let sName = response[i][0]['name'];
						$("#Asignaturas").append("<option value='"+nId+"'>"+sName+"</option>");
					}
					getPrograma(nProgramaId);
				}else{
					Swal.fire({
						title: "No existen Asignaturas asocidas a este programa",
						text: "<?php echo Configure::read('Sistema.Siglas');?>",
						icon: "warning"
					});
					$('#Calificador').hide();
				}				
			}
		});
	}

	function getPrograma(nProgramaId){
		$.ajax({
			type: "POST",
			cache: false,
			url: basePath + "datos/getPrograma/",
			data: {
				'nProgramaId' : nProgramaId,
			},
			dataType: "text",
			success: function ( response ) {
				if(response != 0){
					$('#programa').val(response);
					$('#programa_id').val(nProgramaId);
				}else{
					Swal.fire({
						title: "No existen Programas activos",
						text: "<?php echo Configure::read('Sistema.Siglas');?>",
						icon: "warning"
					});
				}
			}
		});		
	}
</script>
