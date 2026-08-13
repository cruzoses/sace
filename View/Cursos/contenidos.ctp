<div class="box box-warning">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-calendar"></i>&nbsp;Evaluaciones</h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
			<?php echo $this->Html->link('<i class="fa fa-sign-out"></i>',
				array('action' => 'rendimiento', '?' => array(
                    'sede_id'    => $this->request->query('SedeId'),
                    'periodo_id' => $this->request->query('PeriodoId'),
                    'docente_id' => $this->request->query('Docente'),
                )),
				array('class' => 'btn btn-box-tool','title' => 'Nuevo','escape' => false));
			?>
        </div>
    </div>
    <div class="box-body table-responsive no-padding">
        <table class="table table-bordered table-hover table-condensed">
            <thead>
                <tr>
                    <th class="text-center"><?php echo h('No'); ?></th>
                    <th class="text-center"><?php echo h('Fecha'); ?></th>
                    <th><?php echo h('Descripción'); ?></th>                    
                    <th class="text-center"><?php echo h('Escala'); ?></th>
                    <th class="text-center"><?php echo h('Ponderación'); ?></th>
                    <th class="actions text-center">Opciones</th>
                </tr>
            </thead>
            <tbody>
                <?php $nFila = 1; ?>
                <?php foreach ($aContenidos as $contenido): ?>
                    <tr>
                        <td class="text-center"><?php echo $nFila ?></td>                   
                        <td class="text-center">
                            <?php echo h($contenido['ContenidoCurso']['fecha']); ?>
                        </td>
                        <td><?php echo h($contenido['ContenidoCurso']['detalle']); ?></td>                        
                        <td class="text-center">
                            <?php echo Configure::read('aEscala')[ $contenido['ContenidoCurso']['escala'] ]; ?>
                        </td>
                        <td class="text-center">
                            <?php echo h($contenido['ContenidoCurso']['ponderacion']); ?>
                        </td>
                        <td class="text-center">
							<?php echo $this->Html->link('<i class="fa fa-book"></i>', 
								array('action' => 'notas', $contenido['ContenidoCurso']['id']),
								array('class'=>'btn btn-primary btn-xs notas','title' => 'Calificaciones','escape'=>false)); 
							?>
                        </td>
                    </tr>
                    <?php $nFila++; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="desarrollo"></div>

<script>
$(document).ready(function () {
    // Variable para almacenar la URL actual de las notas y poder refrescarla
    var urlNotasActual = '';

    // Función para cargar notas (Modificada para guardar la URL)
    $('.notas').click(function (e) {
        e.preventDefault();
        urlNotasActual = $(this).attr('href'); // Guardamos la URL [cite: 22]
        cargarTablaNotas(urlNotasActual);
    });

    function cargarTablaNotas(url) {
        $('#desarrollo').html('<div class="text-center"><i class="fa fa-spinner fa-pulse fa-3x fa-fw"></i></div>');
        $('#desarrollo').load(url); // [cite: 26]
    }

    // Evento para eliminar con SweetAlert
    $(document).on('click', '.borranota', function (e) {
        e.preventDefault();
        var id = $(this).data('id');

        Swal.fire({
            title: '¿Está seguro?',
            text: "La tabla se actualizará tras eliminar el registro",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: 'POST',
                    url: '<?php echo $this->Html->url(array("controller" => "EstudianteNotas", "action" => "borranota")); ?>/' + id,
                    dataType: 'json',
                    success: function (res) {
                        if (res.result === 'success') {
                            Swal.fire({
                                title: '¡Eliminado!',
                                text: 'El registro ha sido borrado.',
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false
                            });
                            
                            // ACTUALIZACIÓN: Recargamos toda la tabla
                            if (urlNotasActual !== '') {
                                cargarTablaNotas(urlNotasActual);
                            }
                        } else {
                            Swal.fire('Error', res.message, 'error');
                        }
                    },
                    error: function () {
                        Swal.fire('Error', 'No se pudo procesar la eliminación', 'error');
                    }
                });
            }
        });
    });
});
</script>