<div class="box box-warning box-solid">
    <div class="box-header with-border">
        <h3 class="box-title"><i class='fa fa-search'></i>&nbsp;Buscar Estudiante</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<button type="button" class="btn btn-box-tool" id="goBack" title="Cerrar">
				<i class="fa fa-sign-out"></i>
			</button>
        </div>
    </div>
    <?php echo $this->Form->create('Estudiante',array(
        'url' => array_merge(array('action' => 'listado'),$this->params['pass']),
        'inputDefaults' => array(
            'div' => array('class' => 'form-group'),
            'label' => array('class' => 'col col-md-2 control-label'),
            'wrapInput' => 'col col-md-10',
            'class' => 'form-control',
            'required' => false,
            'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa-hand-o-right"></i></span>','afterInput'=>'</div>'
        ),
        'class' => 'form-horizontal',
        'role'  => 'form',
        'id'    => 'buscador'));
    ?>
    <div class="box-body">
        <fieldset>
            <?php
                echo $this->Form->input('expediente',array(
                    'label' => 'No. de Expediente', 'type' => 'text', 
                    'class' => 'form-control numerico', 'autocomplete' => 'true')
                );
                echo $this->Form->input('cedula',array(
                    'label' => 'No. de Cédula', 'type' => 'text', 
                    'class' => 'form-control numerico', 'autocomplete' => 'true')
                );
                echo $this->Form->input('nombres',array(
                    'class' => 'form-control isUpper','autocomplete' => 'true')
                );
                echo $this->Form->input('apellidos',array(
                    'class' => 'form-control isUpper','autocomplete' => 'true')
                );
                echo $this->Form->input('control',array(
                    'label' => 'No. de Id', 'type' => 'text', 
                    'class' => 'form-control numerico', 'autocomplete' => 'true')
                );
            ?>
        </fieldset>
    </div>
    <div class="box-footer text-center">
        <?php echo $this->Form->button('<i class="fa fa-search"></i>&nbsp;Buscar',array(
            'type' => 'submit',
            'class' => 'btn btn-success btn-sm','escape' => false)); 
        ?>
        <?php echo $this->Form->button('<i class="fa fa-eraser"></i>&nbsp;Limpiar',array(
            'type' => 'reset',
            'class' => 'btn btn-danger btn-sm','escape' => false)); 
        ?>
    </div>        
    <?php echo  $this->Form->end(); ?>
</div>
<script type="text/javascript">
	$(document).ready(function () {
		$('#goSearch').click(function (e) {
			e.preventDefault();
			if ( $('#buscar').is(':visible') ) {
				$('#load').hide();
				$('#buscar').hide();
			} else {
				$('#buscar').show();
			}
		});
		$('#btnReset').click(function (e) {
			$('#buscador').reset();			
		});
	});
</script>
