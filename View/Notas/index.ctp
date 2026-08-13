<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title">
            <i class="fa fa-book"></i>&nbsp;LISTA DE CLASE&nbsp;<b><?php echo $aCurso['Periodo']['name'];?></b>
        </h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<?php echo $this->Html->link('<i class="fa fa-sign-out"></i>',
				array('controller' => 'cursos', 'action' => 'view', $aCurso['Curso']['id']),
				array('class' => 'btn btn-box-tool', 'title' => 'cerrar', 'escape' => false));
			?>
        </div>
    </div>
    <div class="box-body table-responsive">
        <table class="table table-bordered table-condensed">
            <tr>
                <th class="bg-gray text-center">Asignatura Id</th>
                <th class="bg-gray text-center">C&oacute;digo</th>
                <th class="bg-gray text-center">Cr&eacute;ditos</th>
                <th class="bg-gray text-center">Asignatura</th>
                <th class="bg-gray text-center">Secci&oacute;n</th>
            </tr>
            <tr>
                <td class="text-center"><?php echo $aCurso['Asignatura']['id'];?></td>
                <td class="text-center"><?php echo $aCurso['Asignatura']['codigo'];?></td>
                <td class="text-center"><?php echo $aCurso['Asignatura']['creditos'];?></td>
                <td class="text-center"><?php echo $aCurso['Asignatura']['nombre'];?></td>
                <td class="text-center"><?php echo $aCurso['Curso']['seccion'];?></td>
            </tr>
            <tr>
                <th class="bg-gray text-left" colspan="4">Profesor</th>
                <th class="bg-gray text-center" colspan="1">Asignaci&oacute;n</th>
            </tr>
            <tr>
                <td class="text-left" colspan="4">
                    <?php echo $this->Decorate->FNC($aCurso['Docente']['cedula']).": ".
                        $aCurso['Docente']['nombres'].' '.$aCurso['Docente']['apellidos'];
                    ?>
                </td>
                <td class="text-center"><?php echo $aCurso['Curso']['id'];?></td>
            </tr>
        </table>
    </div>
</div>

<?php if( count($aEstudiantes) > 0 ): ?>

    <div class="box no-shadow no-border no-bg">

        <?php echo $this->Html->link('<i class="fa fa-calculator"></i>&nbsp;Indicadores',
            array('action' => 'indicadores',$aCurso['Curso']['id']),
            array('class' => 'btn btn-sm bg-maroon btn-cargar-ajax','escape' => false));
        ?>&nbsp;

        <?php if( $nIndicadores > 0 ): ?>
        
            <?php echo $this->Html->link('<i class="fa fa-cog"></i>&nbsp;Plan de Evaluación',
                array('action' => 'contenidos',$aCurso['Curso']['id']),
                array('class' => 'btn btn-sm bg-olive btn-cargar-ajax','escape' => false)); 
            ?>&nbsp;

        <?php endif; ?>

        <?php if( $nContenidos > 0 ): ?>

            <?php echo $this->Html->link('<i class="fa fa-newspaper-o"></i>&nbsp;Acta de Notas',
                array('action' => 'evaluaciones',$aCurso['Curso']['id']),
                array('id' => 'cargaNotas', 'class' => 'btn btn-sm bg-orange btn-cargar-ajax','escape' => false));
            ?>&nbsp;

        <?php endif; ?>

        <?php echo $this->Html->link('<i class="fa fa-list"></i>&nbsp;Lista de Cursos',
            array('controller' => 'cursos', 'action' => 'index'),
            array('class' => 'btn btn-sm btn-primary','escape' => false));
        ?>&nbsp;

    </div>
    <div class="oculto" id="ajaxContent">        
    </div>
    <div class="box box-primary">
        <div class="box-body table-responsive no-padding">
            <table class="table table-hover table-bordered table-condensed table-striped">
                <thead>
                    <tr>
                        <td class="table-sub-title" colspan="7"><i class="fa fa-user"></i>&nbsp;Participantes</td>
                    </tr>
                    <tr>
                        <th class="bg-gray text-center" style colspan="1">No.</th>                        
                        <th class="bg-gray text-center" style colspan="1">C&eacute;dula</th>
                        <th class="bg-gray text-center" style colspan="1">Datos del Estudiante </th>
                        <th class="bg-gray text-center" style colspan="1">Expediente</th>
                        <th class="bg-gray text-center" style colspan="1">Inscrito Por</th>
                        <th class="bg-gray text-center" style colspan="1">Fecha</th>
                        <th class="bg-gray text-center" style colspan="1">Activo</th>
                    </tr>
                </thead>
                <?php $nIdx = 1 ?>
                <tbody>
                    <?php foreach ($aEstudiantes as $key) : ?>
                        <tr>
                            <td class="text-center" style colspan="1">
                                <?php echo $nIdx;?>
                            </td>
                            <td class=" text-center" style colspan="1">
                                <?php echo $this->Decorate->FNC($key['Estudiante']['cedula']);?>
                            </td>
                            <td style colspan="1">
                                <?php echo h($key['Estudiante']['name']) ?>
                                <?php if( !empty($key['Estudiante']['email']) ) : ?>
                                    <br><b>Correo:</b>
                                    <a href="mailto:<?php echo $key['Estudiante']['email']?>"><?php echo $key['Estudiante']['email']?></a>
                                    &nbsp;<b>Tel:</b>&nbsp;<?php echo $key['Estudiante']['telefonos'] ?>
                                <?php endif; ?>
                            </td>
                            <td class="text-center" style colspan="1">
                                <?php echo $this->Decorate->FNE($key['Estudiante']['expediente']);?>
                            </td>
                            <td class="text-center" style colspan="1">
                                <?php echo h($key['EstudianteCurso']['responsable'])?>
                            </td>
                            <td class="text-center" style colspan="1">
                                <?php echo $this->Time->format('d-m-Y',h($key['EstudianteCurso']['created']))?>
                            </td>
                            <td class="text-center" style colspan="1">
                                <?php echo h($key['EstudianteCurso']['activo']) ? 'SI' : 'NO' ?>
                            </td>
                        </tr>
                        <?php $nIdx++; ?>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="no-padding">
                    <tr>
                        <td colspan="7" class="text-center">
                            <?php echo $this->Paginator->counter(array('format' => 'Página {:page} de {:pages}, Mostrando {:current} Registros de {:count} en total, Desde el registro {:start}, Hasta el {:end}'));?>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="7" class="text-center">
                            <?php echo $this->Paginator->pagination(array('ul' => 'pagination pagination-sm')); ?>
                        </td>
                    </tr>
                </tfoot>
            </table>
            
        </div>
    </div>

<?php else: ?>
	<div class="alert alert-info">
		No hay estudiantes inscritos en este curso.
	</div>	
<?php endif; ?>

<div class="modal fade" id="modalFormulario" tabindex="-1" role="dialog" aria-labelledby="modalFormularioLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div id="modalFormContent">
                <div class="modal-body text-center">
                    <i class="fa fa-refresh fa-spin fa-2x"></i>
                    <p>Cargando formulario...</p>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
$(document).ready(function() {
    
    // 1. CODIGO QUE YA TENÍAS: Cargar las vistas al pulsar los botones principales
    $('.btn-cargar-ajax').click(function(evento) {
        evento.preventDefault();
        var urlDestino = $(this).attr('href'); 
        
        $('#ajaxContent').removeClass('oculto').html('<div class="alert alert-warning"><i class="fa fa-refresh fa-spin"></i> Cargando información...</div>');
        $('#ajaxContent').load(urlDestino);
    });

    // 2. NUEVO CÓDIGO: Escuchar cuando pulsen un botón de cerrar o volver DENTRO del contenido AJAX
    // Buscaremos cualquier enlace o botón que tenga la clase 'btn-cerrar-ajax'
    $('#ajaxContent').on('click', '.btn-cerrar-ajax', function(evento) {
        evento.preventDefault(); // Evitamos que intente navegar o recargar la página
        
        $('#ajaxContent').addClass('oculto').html(''); // Ocultamos el div y borramos su contenido
    });

});
</script>