<div class="box box-default box-solid">
    <div class="box-header">
        <h3 class="box-title"><i class="fa fa-graduation-cap"></i>&nbsp;Lista de Graduandos</h3>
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
            echo $this->Form->input('reporte',array(
                'label' => 'Tipo de Reporte',
                'type' => 'select', 'options' => $aReportes, 'empty' => '',
                'class' => 'form-control select2', 'required' => 'required')
            );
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
            echo $this->Form->input('rango',array(
                'label' => 'Grado a Listar',
                'type' => 'select', 'options' => $aRangos, 'empty' => '',
                'class' => 'form-control select2', 'required' => 'required')
            );
            echo $this->Form->input('carrera',array(
                'label' => 'Carrera a Reportar',
                'type' => 'select', 'options' => array(), 'empty' => '',
                'class' => 'form-control select2')
            );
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
    });
</script>