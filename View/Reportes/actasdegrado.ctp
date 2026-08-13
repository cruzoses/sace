<div class="box box-default box-solid" id="form-container">
    <div class="box-header">
        <h3 class="box-title"><i class="fa fa-graduation-cap"></i>&nbsp;Libro de Actas de Grado</h3>
    </div>
    <div class="box-body">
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
            'class' => 'form-horizontal'));
        ?>
        <?php
            echo $this->Form->input('institucion',array(
                'label' => 'Institución',
                'type' => 'select', 'options' => $aInstituciones, 'empty' => '',
                'class' => 'form-control select2', 'required' => 'required')
            );
            echo $this->Form->input('promocion',array(
                'label' => 'Promoción a Listar',
                'type' => 'select', 'options' => $aPromociones, 'empty' => '',
                'class' => 'form-control select2', 'required' => 'required')
            );
            echo $this->Form->input('carrera',array(
                'label' => 'Carrera a Reportar',
                'type' => 'select', 'options' => array(), 'empty' => '',
                'class' => 'form-control select2')
            );
            echo $this->Form->input('fecha',array(
                'label' => 'Fecha de Firma',
                'type' => 'text', 'value' => $dFechadeFirma,
                'class' => 'form-control calendario', 'required' => 'required')
            );
            echo $this->Form->input('credencial',array(
                'label' => 'Usar Credencial del P.N.F', 'type' => 'checkbox', 
                'value' => $lUseName, 'checked' => false, 'class' => false
            ));
        ?>
    </div>
    <div class="box-footer">
        <?php echo $this->Form->button('<i class="fa fa-print"></i>&nbsp;Generar Listado',
			array('type' => 'submit','class'=>'btn btn-success btn-flat pull-left','escape'=>false));
		?>
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cerrar Ventana',
			Router::url('/'),
			array('class' => 'btn bg-maroon btn-flat pull-right','escape' => false)); 
		?>
        <?php echo $this->Form->end();?>
    </div>
</div>

<div class="box box-warning oculto" id="pdf-container">
    <div class="box-header with-border">
		<h3 class="box-title">Libro de Actas</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
				<i class="fa fa-minus"></i>
            </button>
			<?php 
				echo $this->Html->link('<i class="fa fa-close"></i>',
					array('controller' => 'reportes','action' => 'actasdegrado'),
					array('class'=>'btn btn-box-tool','title'=>'Cerrar','escape'=>false)
				);
			?>			
        </div>
	</div>
    <div class="box-body">
		<div class="embed-responsive embed-responsive-16by9">
            <iframe id="pdf-frame" style="width: 100%; height: 100%; border: none;" src=""></iframe>
            <!--iframe class="embed-responsive-item" src="<?php print($sFileName);?>"></iframe-->
        </div>
	</div>
    <div class="box-footer text-center">
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Volver',
			array('controller' => 'reportes','action' => 'actasdegrado'),
			array('type' => 'submit', 'class' => 'btn bg-maroon btn-flat', 'escape' => false)); 
		?>
    </div>
</div>

<div id="pdfcontainer" style="margin-top: 20px; border-top: 1px solid #ddd; display: none;">
    <div style="padding: 10px 0;">
        <button id="btn-nuevo-reporte" class="btn bg-maroon btn-flat pull-right">
            <i class="fa fa-power-off"></i>&nbsp;Nuevo Reporte
        </button>
        <div style="clear: both;"></div> </div>
    <iframe id="pdf-frame" style="width: 100%; height: 600px; border: none;" src=""></iframe>
</div>

<script type="text/javascript">
    $(document).ready(function () {

        $('.select2').val(null).trigger("change");

        $('#promocion').change(function (e) { 
            e.preventDefault();
            $('#carrera').empty();
            if ($(this).val() != "") {                
                $.ajax({
                    type: "POST",
                    url: basePath + "reportes/carrerasenacto",
                    data: {
                        'nSede' : $('#institucion').val(),
                        'nActo' : $('#promocion').val()
                    },
                    dataType: "json",
                    success: function (response) {
                        if (response) {
                            let nLen = response.length;
                            $("#carrera").append('<option value = "">'+ "" + '</option>');
                            $.each(response, function(nId,sValue) {
                                $("#carrera").append('<option value = "'+ nId +'">'+ sValue + '</option>');
                            });
                        } else {
                            Swal.fire({
							title: "No se encontraron coincidencias",
							text: "<?php echo Configure::read('Sistema.Siglas');?>",
							icon: "warning"
						});                            
                        }
                    }
                });
            }else{
                //$('#carrera').hide();
            }
        });

        $('form').submit(function(e) {
            e.preventDefault(); // Detiene el envío normal del formulario

            // Si la validación de HTML5 pasa (required='required')
            if (this.checkValidity()) {
                let form = $(this);

                // Muestra una animación de carga (opcional)
                Swal.fire({
                    title: 'Generando Reporte...',
                    text: 'Por favor, espere.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Envía los datos por AJAX
                $.ajax({
                    type: form.attr('method'), // POST
                    url: form.attr('action'),  // URL de la acción del controlador
                    data: form.serialize(),    // Serializa los datos del formulario
                    success: function (response) {
                        Swal.close(); // Cierra el modal de carga
                        if (response.success && response.fileUrl) {
                            $('#form-container').hide();
                            $('#pdf-frame').attr('src', response.fileUrl);
                            $('#pdf-container').show(); // Muestra el contenedor del PDF
                        } else {
                            Swal.fire({
                                title: "Error de Reporte",
                                text: response.message || "No se pudo generar el archivo PDF.",
                                icon: "error"
                            });
                        }
                    },
                    error: function () {
                        Swal.close();
                        Swal.fire({
                            title: "Error de Conexión",
                            text: "Hubo un problema al contactar al servidor.",
                            icon: "error"
                        });
                    }
                });
            }
        });

        $('#btn-nuevo-reporte').click(function(e) {
            e.preventDefault();            
            $('#pdf-container').hide();
            $('#form-container').show();
            $('#pdf-frame').attr('src', '');
        });        

    });
</script>