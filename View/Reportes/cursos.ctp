<?php $nPeriodo = 0; $nSede = 0; $nPrograma = 0; $nTrayecto = 0; ?>
<div class="box box-default box-solid">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-print"></i>&nbsp;Reporte de Cursos</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<button type="button" class="btn btn-box-tool" id="goBack" title="Cerrar">
				<i class="fa fa-sign-out"></i>
			</button>
        </div>
    </div>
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
    <div class="box-body">
        <fieldset>
            <?php 
                echo $this->Form->input('periodo_id',array(
                    'label' => 'Per&iacute;odo a Reportar',
                    'type' => 'select', 'options' => $aPeriodos, 'empty' => '',
                    'class' => 'form-control select2'
                ));
                echo $this->Form->input('sede_id',array(
                    'label' => 'Sede a Consultar',
                    'type' => 'select', 'options' => $aSedes, 'empty' => '',
                    'class' => 'form-control select2'
                ));
                echo $this->Form->input('programa_id',array(
                    'label' => 'P.N.F. a Consultar',
                    'type' => 'select', 'options' => $aProgramas, 'empty' => '',
                    'class' => 'form-control select2'
                ));
                echo $this->Form->input('trayecto_id',array(
                    'label' => 'Trayecto. a Consultar',
                    'type' => 'select', 'options' => $aTrayectos, 'empty' => '',
                    'class' => 'form-control select2'
                ));
                echo $this->Form->hidden('nPeriodo');
                echo $this->Form->hidden('nSede');
                echo $this->Form->hidden('nPrograma');
                echo $this->Form->hidden('nTrayecto');
            ?>
        </fieldset>
        <div id="procesando" class="oculto text-center">
            <?php echo $this->Html->image('Site/load.gif'); ?>
        </div>
    </div>
    <div class="box-footer">
        <?php echo $this->Form->button('<i class="fa fa-print"></i>&nbsp;Generar',
			array('type' => 'submit','class'=>'btn btn-success btn-flat pull-left','escape'=>false));
		?>&nbsp;
		<?php echo $this->Html->link('<i class="fa fa-file-excel-o"></i>&nbsp;Exportar a Excel',
            array('controller' => 'reportes','action' => 'cursos_excel'),
			array('id'=>'exportExcel','class' => 'btn bg-purple btn-flat','escape' => false)); 
		?>
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cerrar',
			array('controller' => 'pages','action' => 'index'),
			array('class' => 'btn bg-maroon btn-flat pull-right','escape' => false)); 
		?>
    </div>
	<?php echo $this->Form->end() ?>    
</div>
<script>
$(document).ready(function () 
{
    $('#exportExcel').click(function(e){
        e.preventDefault();
        
        // Obtener valores actuales de los selectores
        var periodo = $('#periodo_id').val();
        var sede = $('#sede_id').val();
        var programa = $('#programa_id').val();
        var trayecto = $('#trayecto_id').val();
        
        // Validar que todos los campos tengan selección
        if(periodo && sede && programa && trayecto){
            $('#procesando').removeClass('oculto');
            // Obtener el href base generado por CakePHP (/reportes/cursos_excel)
            var baseUrl = $(this).attr('href');
            
            // Construir la URL final con los parámetros dinámicos recopilados en el cliente
            var finalUrl = baseUrl + '?nPeriodo=' + periodo + 
                                     '&nSede=' + sede + 
                                     '&nPrograma=' + programa + 
                                     '&nTrayecto=' + trayecto;
            
            // Redirigir al usuario al archivo Excel generado
            $('#procesando').addClass('oculto');
            window.location.href = finalUrl;
        } else {
            // Reemplazo del alert clásico por SweetAlert2 para mantener consistencia visual limpia
            Swal.fire({
                title: 'Atención',
                text: 'Por favor, seleccione todos los filtros antes de exportar a Excel.',
                icon: 'warning',
                confirmButtonText: 'Entendido',
                confirmButtonColor: '#3085d6'
            });
        }
    });
});
</script>