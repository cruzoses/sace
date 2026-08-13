<div class="modal-header bg-orange" style="border-top-left-radius: 4px; border-top-right-radius: 4px;">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true" style="color: #fff;">&times;</span>
    </button>
    <h4 class="modal-title"><i class="fa fa-cogs"></i>&nbsp;Registrar / Modificar Plan de Evaluación</h4>
</div>

<?php echo $this->Form->create('ContenidoCurso', array(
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
            if (!empty($this->request->data['ContenidoCurso']['id'])) {
                echo $this->Form->hidden('id');
            }

            echo $this->Form->hidden('curso_id', array('value' => $aCurso['Curso']['id']));
            
				echo $this->Form->hidden('curso_id',array('value' => $aCurso['Curso']['id']));
				echo $this->Form->hidden('docente_id',array('value' => $aCurso['Docente']['id']));
				echo $this->Form->input('fecha',array(
					'label' => 'Fecha de Evaluaci&oacute;n',
					'type' => 'text', 'class' => 'form-control pull-left calendario',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-calendar"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('detalle',array(
					'label' => 'Nombre de la Evaluaci&oacute;n',
					'rows' => 2,
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>'
				));
				echo $this->Form->input('descripcion',array(
					'label' => 'Detalle de la Evaluaci&oacute;n',
					'rows' => 2,
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>'
				));
				if ( intval($nValores) == 0 && $aCurso['Asignatura']['tipo_nota'] == 0 ) {
					echo $this->Form->input('escala',array(
						'label' => 'Escala de Nota', 'type' => 'select', 'empty' => '', 
						'options' => array(1 => '1 - 20', 2 => '1 - 100'), 'class' => 'form-control select2', 'data-width' => '100%',
						'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
						'afterInput' => '</div>'					
					));
					echo $this->Form->input('ponderacion',array(
						'label' => 'Porcentaje a Evaluar', 'type' => 'select', 'empty' => '',
						'options' => array(5 => '5 %', 10 => '10 %', 15 => '15 %', 20 => '20 %', 25 => '25 %'),
						'class' => 'form-control select2', 'data-width' => '100%',
						'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
						'afterInput' => '</div>'					
					));
				} elseif( count($aValores) == 1 ) {
					echo $this->Form->hidden('escala',array('value' => '3'));
					echo $this->Form->hidden('ponderacion',array('value' => '100'));
				} else {
					echo $this->Form->hidden('escala',array('value' => '3'));
					echo $this->Form->hidden('ponderacion',array('value' => '100'));
				}
				echo $this->Form->input('observacion',array(
					'label' => 'Observaciones',
					'rows' => 2,
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>'
				));
				echo $this->Form->input('contenido_id',array(
					'label' => 'Vincular con', 'type' => 'select', 'options' => $aValores,
					'empty' => '', 'class' => 'form-control select2', 'data-width' => '100%', 'required' => true,
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>'
				));
				echo $this->Form->hidden('decimales',array('value' => '0'));
				echo $this->Form->hidden('responsable');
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

<script>
$(document).ready(function() {
    
    // 1. Forzar la inicialización de Select2 exclusivamente dentro del contexto del Modal
    if ($.fn.select2) {
        $('.select2').select2({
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
        $('.calendario').datepicker({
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
});
</script>
