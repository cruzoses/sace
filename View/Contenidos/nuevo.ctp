<div class="modal-header bg-orange" style="border-top-left-radius: 4px; border-top-right-radius: 4px;">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true" style="color: #fff;">&times;</span>
    </button>
    <h4 class="modal-title"><i class="fa fa-cogs"></i>&nbsp;Registrar / Modificar Indicador de Proceso</h4>
</div>

<?php echo $this->Form->create('Contenido', array(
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
    'class' => 'form-horizontal'
));
?>

<div class="modal-body">
    
    <fieldset>          
        <?php
            // Si es la vista de editar, CakePHP requiere el campo ID de forma oculta
            if (!empty($this->request->data['Contenido']['id'])) {
                echo $this->Form->hidden('id');
            }

            echo $this->Form->hidden('curso_id', array('value' => $aCurso['Curso']['id']));
            
            echo $this->Form->input('nombre', array(
                'label' => 'Tipo de Proceso', 'type' => 'select', 'options' => $aProcesos, 'empty' => ' ',
                'class' => 'form-control select2', 'data-width' => '100%',
                'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa-asterisk"></i></span>',
                'afterInput' => '</div>'
            ));
            echo $this->Form->input('desde', array(
                'label' => 'Fecha de Inicio', 'type' => 'text', 'class' => 'form-control datepicker',
                'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa-calendar"></i></span>',
                'afterInput' => '</div>'
            ));
            echo $this->Form->input('hasta', array(
                'label' => 'Fecha de Cierre', 'type' => 'text', 'class' => 'form-control datepicker',
                'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa-calendar"></i></span>',
                'afterInput' => '</div>'
            ));
            echo $this->Form->input('escala', array(
                'label' => 'Escala', 'type' => 'select', 'empty' => '',
                'options' => array(1 => '1-20', 2 => '1-100', 3 => 'Acreditable'),
                'class' => 'form-control select2','data-width' => '100%',
                'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa-asterisk"></i></span>',
                'afterInput' => '</div>'
            ));
            echo $this->Form->input('ponderacion', array(
                'label' => 'Porcentaje', 'type' => 'select', 'empty' => '',
                'options' => array(30 => '30 %', 40 => '40 %', 50 => '50 %', 100 => '100%'),
                'class' => 'form-control select2','data-width' => '100%',
                'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa-asterisk"></i></span>',
                'afterInput' => '</div>'
            ));
            echo $this->Form->hidden('docente_id', array('value' => $aCurso['Docente']['id']));
            echo $this->Form->hidden('tipo', array('value' => 'T'));
        ?>
    </fieldset>
</div>

<div class="modal-footer">
    <?php echo $this->Form->button('<i class="fa fa-save"></i>&nbsp;Guardar',
        array('id' => 'btnSave', 'type' => 'submit', 'class' => 'btn btn-success btn-flat pull-left', 'escape' => false)); 
    ?>
    <button type="button" class="btn btn-danger btn-flat pull-right" data-dismiss="modal">
        <i class="fa fa-power-off"></i>&nbsp;Cerrar
    </button>
</div>

<?php echo $this->Form->end(); ?>

<?php echo $this->Html->script('site/indicadores'); ?>

<script>
$(document).ready(function() {
    
    // 1. Forzar la inicialización de Select2 exclusivamente dentro del contexto del Modal
    if ($.fn.select2) {
        $('.select2').select2({
            //width: '100%',
            width: 'resolve',
            language: 'es',
            placeholder: 'Seleccione una Opción',
            allowClear: true,
            dropdownParent: $('#modalFormulario') // Esto evita que el select2 se abra detrás del modal o no responda
        });
    }

    // 2. Forzar la inicialización del Datepicker al aparecer el contenido AJAX
    if ($.fn.datepicker) {
        /*
        $('.datepicker').datepicker({
            autoclose: true,
            format: 'yyyy-mm-dd', // Ajusta al formato que use tu base de datos
            orientation: 'bottom auto' // Asegura que el calendario se dibuje en la posición correcta flotando
        });*/
        $('.datepicker').datepicker({
            language: "es",
            format: "dd-mm-yyyy",
            icons: {
                date: "fa fa-calendar",
                up:   "fa fa-arrow-up",
                down: "fa fa-arrow-down"
            },
            orientation: "bottom",
            immediateUpdates: true,
            changeMonth: true,
            changeYear: true,
            todayHighlight: true,
            showButtonPanel: true,
            todayHighlight: true,
            autoclose: true,
            onSelect: function( dateText, inst){
                $('.calendario').val(dateText);
                $(".calendario").datepicker("destroy");
            }
        });

    }


    // 3. Capturar el envío del formulario por AJAX
    // Asegúrate de cambiar '#ContenidoNuevoForm' o usar el ID automático de CakePHP (suele ser #ContenidoNuevoForm o #ContenidoEditarForm)
    // Para asegurar, capturamos cualquier formulario dentro del modal body
    $('.modal-body').closest('form').on('submit', function(e) {
        e.preventDefault(); // Evita que la página se recargue
        
        var $form = $(this);
        var urlAction = $form.attr('action');
        var formData = $form.serialize();
        
        // Deshabilitar botón para evitar doble clic
        $('#btnSave').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>&nbsp;Guardando...');

        $.ajax({
            url: urlAction,
            type: 'POST',
            data: formData,
            success: function(response) {
                // Evaluamos si la respuesta es una redirección o texto (HTML)
                // Si el controlador guardó con éxito, nos devolverá un redireccionamiento JSON o texto vacío.
                try {
                    var json = JSON.parse(response);
                    if (json.success) {
                        // Si todo salió bien, cerramos modal y recargamos la página principal
                        $('#modalFormulario').modal('hide');
                        window.location.href = json.redirect;
                        return;
                    }
                } catch (e) {
                    // Si no es JSON, significa que el controlador nos devolvió el HTML de la vista con los errores de validación.
                    // Reemplazamos el contenido del contenedor del modal (por ejemplo, #modalContent)
                    // NOTA: Ajusta '#modalFormulario .modal-content' al ID real de tu contenedor modal externo
                    $('#modalFormulario .modal-content').html(response);
                }
            },
            error: function() {
                alert('Ocurrió un error inesperado en el servidor.');
                $('#btnSave').prop('disabled', false).html('<i class="fa fa-save"></i>&nbsp;Guardar');
            }
        });
    });


});
</script>