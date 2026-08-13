<div class="box box-default box-solid">
    <div class="box-header">
        <h3 class="box-title"><i class="fa fa-graduation-cap"></i>&nbsp;Crear Libro de Actas</h3>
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
                'label' => 'Institución','type' => 'select', 
                'options' => Configure::read('aInstituciones'), 'empty' => '',
                'class' => 'form-control select2', 'required' => 'required'
            ));
            echo $this->Form->input('promocion',array(
                'label' => 'Seleccione la Promoci&oacute;n',
                'type' => 'select', 'options' => $aPromociones, 'empty' => '',
                'class' => 'form-control select2', 'required' => 'required'
            ));
            echo $this->Form->input('carrera',array(
                'label' => 'Seleccione la Carrera',
                'type' => 'select', 'options' => array(), 'empty' => '',
                'class' => 'form-control select2'));
        ?>
        <div id="progress-container" style="display:none; padding: 15px;">
            <h4>Generando Libro de Actas...</h4>
            <div class="progress progress-sm active">
                <div id="progress-bar" class="progress-bar progress-bar-success progress-bar-striped" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%">
                    <span class="sr-only">0% Complete</span>
                </div>
            </div>
            <p><span id="progress-status">0 de 0</span> registros procesados.</p>
        </div>        
    </div>
    <div class="box-footer">
        <?php echo $this->Form->button('<i class="fa fa-cog"></i>&nbsp;Generar Listado',
			array('type' => 'submit','class'=>'btn btn-success btn-flat pull-left','escape'=>false));
		?>
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cerrar Ventana',
			Router::url('/'),
			array('class' => 'btn bg-maroon btn-flat pull-right','escape' => false)); 
		?>
        <?php echo $this->Form->end();?>
    </div>
</div>

<script type="text/javascript">
    var progressInterval;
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
            }
        });

        $('form').on('submit', function(e) {
            e.preventDefault(); 
            var form = $(this);
            if ($('#promocion').val() === "") {
                Swal.fire({
                    title: "Error",
                    text: "Debe seleccionar una promoción.",
                    icon: "error"
                });
                return;
            }

            $('#progress-container').show();
            $('#progress-bar').css('width', '0%').attr('aria-valuenow', 0);
            $('#progress-bar .sr-only').text('0% Complete');
            $('#progress-status').text('Inicializando...');
            form.find('button[type="submit"]').prop('disabled', true).text('Procesando...');

            $.ajax({
                type: form.attr('method'),
                url: form.attr('action'),
                data: form.serialize(),
                success: function(response) {
                    // La función buildActas terminó
                },
                error: function() {
                    clearInterval(progressInterval);
                    $('#progress-container').hide();
                    form.find('button[type="submit"]').prop('disabled', false).html('<i class="fa fa-print"></i>&nbsp;Generar Listado');
                    Swal.fire({
                        title: "Error",
                        text: "Ocurrió un error al procesar el libro de actas.",
                        icon: "error"
                    });
                }
            });

            // 3. Iniciar la consulta de progreso periódica (cada 500ms)
            progressInterval = setInterval(checkProgress, 500);

        });
    });
    function checkProgress() {
        $.ajax({
            url: basePath + "actos/getProgress", 
            dataType: "json",
            success: function (data) {
                var percentage = data.progress;
                var current = data.current;
                var total = data.total;

                $('#progress-bar').css('width', percentage + '%').attr('aria-valuenow', percentage);
                $('#progress-bar .sr-only').text(percentage + '% Complete');
                $('#progress-status').text(current + ' de ' + total + ' registros procesados.');

                if (percentage >= 100) {
                    clearInterval(progressInterval); 
                    $('#progress-container').hide();                    
                    Swal.fire({
                        title: "¡Éxito!",
                        text: "Libro de actas generado correctamente.",
                        icon: "success"
                    }).then((result) => {
                        window.location.reload(); 
                    });
                }
            }
        });
    }    
</script>
