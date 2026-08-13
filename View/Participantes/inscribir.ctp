<div class="box box-warning">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-book"></i>&nbsp;Registrar Inscripción de Postgrado</h3>
		<div class="box-tools pull-right">

			<?php echo $this->Html->link('<i class="fa fa-sign-out"></i>',
				array('action' => 'datos',$participante['Participante']['id']),
				array('class'=>'btn btn-box-tool','title'=>'cerrar','escape'=>false));
			?>

		</div>        
    </div>
	<?php echo $this->Form->create(false,array(
        'url' => array('controller' => 'participantes','action' => 'grabarinscripcion'),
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
		'class' => 'form-horizontal', 'role' =>'form'));
	?>    
    <div class="box-body">
        <fieldset>
            <?php
                echo $this->Form->input('participante',array(
                    'value' => $participante['Participante']['name'], 'readonly' => true,
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-child"></i></span>',
					'afterInput' => '</div>')
                );
				echo $this->Form->input('postgrado',array(
					'type' => 'select', 'options' => $aPostgrados, 'empty' => '',
                    'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
				echo $this->Form->input('oferta',array(
					'type' => 'select', 'options' => $aOfertas, 'empty' => '',
                    'class' => 'form-control select2',
					'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class = "fa fa-asterisk"></i></span>',
					'afterInput' => '</div>')
				);
                echo $this->Form->hidden('participante_id',array('value' => $participante['Participante']['id']));
            ?>
        </fieldset>
    </div>
    <div id="ofertaPostgrado" class="table-responsive">
        <h4 class="box-sub-title-info">Oferta Disponible</h4>
        <table id="tableOfertas" class="table table-hover table-condensed">
            <thead>
                <tr>
					<th class="text-center">
						<input type="button" value="Todas" id="SelectAll" class="btn bg-orange btn-xs">
					</th>
                    <th>Trayecto</th>
					<th>Sección</th>					
					<th>Asignatura</th>
					<th>Nombre de la Unidad Curricular</th>
					<th>Cr&eacute;ditos</th>
				</tr>
            </thead>
            <tbody id="Asignaturas"></tbody>
        </table>
    </div>    
    <div class="box-footer oculto" id="Opciones">
        <?php echo $this->Form->button('<i class="fa fa-save"></i>&nbsp;Guardar',
			array('type' => 'submit', 'id' => 'btnSave','class'=>'btn btn-success btn-flat pull-left','escape'=>false)); 
		?>
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cancelar',
			array('action' => 'datos',$participante['Participante']['id']),
			array('class' => 'btn bg-maroon btn-flat pull-right','escape' => false)); 
		?>
    </div>
    <?php echo $this->Form->end() ?>
</div>

<script type="text/javascript">
	$('#modulo').text('Inscripción > Postgrado');
	$(document).ready(function(){
        $('#postgrado').val(null).trigger('change');
        $('#oferta').empty();
        $('#postgrado').change(function(e) { 
            let nValue = $(this).val();
            if (nValue != '') {
                $.ajax({
                    type: "POST",
                    url: basePath + "postgrado_ofertas/ofertas",
                    data: {'nPostgrado' : nValue},
                    dataType: "json",
                    success: function (response) {
                        $('#oferta').empty();
                        $("#oferta").append('<option></option>');
                        $.each(response, function(key, value) {
                            $("#oferta").append('<option value="' + key + '">' + value +'</option>');
                        });
                    }
                });
            }else{
                $('#oferta').empty();
            }
            e.preventDefault();
        });
        $('#oferta').change(function(e) {
            let nOferta = $(this).val();
            let nPostgrado = $('#postgrado').val();
            if (nOferta != "") {
                $.ajax({
                    type: "POST",
                    cache: false,
                    url: basePath + "postgrado_ofertas/disponibles",
                    data: {
                        'nPostgrado' : nPostgrado,
                        'nOferta' : nOferta                   
                    },
                    dataType: "html",
                    success: function (response) {
                        $("#Asignaturas").empty();
                        $("#Asignaturas").html(response);
                        $('#Opciones').show();
                    }
                });
            }
            e.preventDefault();
            
        });
        $('#SelectAll').click(function (e) { 
            $("input[type=checkbox]").prop("checked",true);
            e.preventDefault();
        });
		$(".chkbox").click(function(){
			$('.chk-box').attr('checked', this.checked)
			contarSeleccion();
 		});
        $('#btnSave').click(function (e) { 
            if (contarSeleccion() == 0) {
                showMessage('Revise la selección');
                return false;
            }
            $('#grabarinscripcionForm').submit();
             e.preventDefault();
            
        });        
    });

    function contarSeleccion(){
		let nCont = $('input:checkbox:checked').length;
		if( null != nCont){
			nSelect = nCont;
		}
        return nCont;
    }
    function checkAll() {
        let checkboxes = document.querySelectorAll('input[type="checkbox"]');
        document.querySelectorAll('#formElement input[type=checkbox]').forEach(function(checkElement) {
            checkElement.checked = true;
        });
    }

    function uncheckAll() {
        document.querySelectorAll('#formElement input[type=checkbox]').forEach(function(checkElement) {
            checkElement.checked = false;
        });
    }

</script>
