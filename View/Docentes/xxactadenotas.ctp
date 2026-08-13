<div class="box box-default">
    <div class="box-header with-border">
        <h3 class="box-title">
            <i class="fa fa-book"></i>&nbsp;ACTA DE NOTAS&nbsp;<strong><?php echo $aCurso['Periodo']['name'];?></strong>
        </h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse">
                <i class="fa fa-minus"></i>
            </button>
            <?php echo $this->Html->link('<i class="fa fa-sign-out"></i>',
                array('action' => 'listadeclase',$nDocente,$nCurso),
                array('class' => 'btn btn-box-tool', 'title' => 'cerrar', 'escape' => false));
            ?>
        </div>
    </div>
    <div class="box-body table-responsive">
        <table class="table table-bordered table-condensed">
            <tr>
                <th class="bg-gray text-center">No.Curso</th>
                <th class="bg-gray text-center">C&oacute;digo</th>
                <th class="bg-gray text-center">Asignatura</th>
                <th class="bg-gray text-center">Trayecto</th>
                <th class="bg-gray text-center">Secci&oacute;n</th>
            </tr>
            <tr>
                <td class="text-center"><?php echo $nCurso ?></td>
                <td class="text-center"><?php echo $aCurso['Asignatura']['codigo'] ?></td>
                <td class="text-center"><?php echo $aCurso['Asignatura']['nombre'] ?></td>
                <td class="text-center"><?php echo $aCurso['Trayecto']['codigo'] ?></td>
                <td class="text-center"><?php echo $aCurso['Curso']['seccion'] ?></td>
            </tr>
            <tr>
                <th class="bg-gray text-left" colspan="4">Profesor</th>
                <th class="bg-gray text-center" colspan="1">Asignaci&oacute;n</th>
            </tr>
            <tr>
                <td class="text-left" colspan="4">
                    <?php echo $this->Decorate->FNC($aDocente['Docente']['cedula']).": ".
                        $aDocente['Docente']['nombres'].' '.$aDocente['Docente']['apellidos'];
                    ?>
                </td>
                <td class="text-center" colspan="1"><?php echo $aCurso['Curso']['id'] ?></td>
            </tr>
        </table>
    </div>
</div>

<div class="box box-default box-solid">
    <div class="box-header with-border">
        <h3 class="box-title">
            <i class="fa fa-info"></i>&nbsp;Lista de Participantes
        </h3>
    </div>
    <div class="box-body table-responsive no-padding">
        <div class="box-header">
            <h3 class="box-title">Evaluaciones&nbsp;</h3>
            <?php for ($i=0; $i < $nCols ; $i++) : ?> 
                <?php echo $this->Html->link(str_pad(strval($i+1),2,"0",STR_PAD_LEFT),
                    '#',
                    array(
                        'class'=>'btn btn-default btn-xs btn-evaluacion',
                        'data-eval-index' => $i, // Índice de la evaluación (0, 1, 2...)
                        'data-ponderacion' => $aContenidos[$i]['ContenidoCurso']['ponderacion'], // Ponderación para validación
                        'data-escala' => $aContenidos[$i]['ContenidoCurso']['escala'], // Escala: 1(1-20), 2(1-100), 3(A/R)
                        'title' => $aContenidos[$i]['ContenidoCurso']['detalle']
                    )
                )
                ?>
            <?php endfor; ?>
            </div>
        <?php $nIdx = 1 ?>
        <table class="table table-bordered table-hover table-condensed">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>C&eacute;dula</th>
                    <th>Nombres Y Apelidos</th>
                    <?php for ($i=0; $i < $nCols ; $i++) : ?>
                        <th class="text-center">
                            <?php echo $nIdx.' ('.$aContenidos[$i]['ContenidoCurso']['ponderacion'].'%)'?>
                        </th>
                        <?php $nIdx++; ?>
                        <?php if( $i == $nCols-1) : ?>
                            <th class="text-center">Total</th>
                            <th class="text-center">Nota</th>
                            <th class="text-center">Responsable</th>
                        <?php endif; ?>
                    <?php endfor; ?> 
                </tr>
            </thead>
            <tbody>
                <?php $nRow = 1; $nValor = 0; $nAcumulado = 0;?>
                <?php foreach($aParticipantes as $key) : ?>
                    <?php $nValor = 0; $nAcumulado = 0; $nTotal = 0;?>
                    <tr>
                        <td><?php echo $nRow ?></td>
                        <td><?php echo $this->Decorate->FNC($key['Estudiante']['cedula']) ?></td>
                        <td><?php echo $key[0]['name'] ?></td>
                        <?php for($i = 0; $i < $nCols; $i++) : ?>
                            <?php 
                                $sValue = ""; // Inicializar $sValue por si no hay nota
                            ?>
                            <?php if( isset($key['Nota'][$i]) ) : ?>
                                <?php
                                    $nEscala = $aContenidos[$i]['ContenidoCurso']['escala'];
                                    $sValue = $key['Nota'][$i]['EstudianteNota']['calificacion'];
                                    
                                    // Lógica para determinar el color (se mantiene como estaba)
                                    if ($nTipoNota == 0) {                                    
                                        if($nEscala == 1) { $nMinima = 10; }
                                        elseif($nEscala == 2){ $nMinima = $aContenidos[$i]['ContenidoCurso']['ponderacion'] / 2; }
                                        else{ $nMinima = $sRequisito; }
                                    } else {
                                        $nMinima = "A";
                                    }

                                    if ( $sValue != "" && $key['Nota'][$i]['EstudianteNota']['calificacion'] >= $nMinima )
                                    {
                                        $sColorNota = "text-primary";
                                    }elseif($sValue != ""){
                                        $sColorNota = "text-danger";
                                    }else{
                                        $sColorNota = ""; // Sin color si está vacía
                                    }
                                ?>
                                <td class="text-center <?php echo $sColorNota ?> celda-nota-editable"
                                    data-student-id="<?php echo $key['Estudiante']['id'] ?? $key['Estudiante']['cedula'] ?>" 
                                    data-eval-id="<?php echo $aContenidos[$i]['ContenidoCurso']['id'] ?>"
                                    data-col-index="<?php echo $i + 3; ?>" 
                                    data-current-grade="<?php echo $sValue ?>"
                                    >
                                    <?php
                                        if ($sValue != "")
                                        {
                                            if ($nTipoNota == 0)
                                            {
                                                if ($nEscala == 1) 
                                                {
                                                    $nValor = ( floatval($sValue) * floatval($aContenidos[$i]['ContenidoCurso']['ponderacion'])) / 100;
                                                    $nAcumulado += $nValor;
                                                    echo str_pad($sValue,2,'0',STR_PAD_LEFT);
                                                } elseif($nEscala == 2) {
                                                    $nAcumulado += floatval($sValue);
                                                    echo $sValue;
                                                }else{
                                                    $nAcumulado += floatval($sValue);
                                                    echo $sValue;
                                                }                                            
                                            } else {
                                                $nAcumulado = $sValue;
                                                echo $sValue;
                                            }                                        
                                        }
                                        // Si $sValue es "", la celda queda vacía.
                                    ?>
                                </td>
                                <?php else : ?>
                                <td class="text-center celda-nota-editable"
                                    data-student-id="<?php echo $key['Estudiante']['id'] ?? $key['Estudiante']['cedula'] ?>" 
                                    data-eval-id="<?php echo $aContenidos[$i]['ContenidoCurso']['id'] ?>"
                                    data-col-index="<?php echo $i + 3; ?>" 
                                    data-current-grade=""
                                    >
                                    </td>
                            <?php endif; ?>
                        <?php endfor; ?>
                        <?php 
                            // ... (Lógica de cálculo de $nTotal y $sColorNota para Total/Nota Final) ...
                            if ($nTipoNota == 0) 
                            {
                                $nTotal = round($nAcumulado, 0, PHP_ROUND_HALF_UP);
                                if (isset($nEscala) && $nEscala == 2) 
                                {
                                    $sColorNotaTotal = $nTotal < 55 ? 'text-danger' : 'text-primary';
                                    $nTotal = $this->Escala->nota($nAcumulado);
                                } else {
                                    $sColorNotaTotal = $nTotal >= $sRequisito ? 'text-primary' : 'text-danger';
                                }
                            } else {
                                $nTotal = $nAcumulado;
                                $sColorNotaTotal = $nTotal == "A" ? 'text-primary' : 'text-danger';
                            }
                            // Si $nAcumulado o $nTotal están vacíos/cero, quitamos el color
                            if (empty($nAcumulado) || (is_numeric($nAcumulado) && $nAcumulado == 0 && count($key['Nota']) == 0)) {
                                $sColorNotaTotal = ""; 
                            }
                        ?>
                        <td class="text-center <?php echo $sColorNotaTotal ?>">
                            <?php 
                                // Mostrar solo si no está vacío/cero o es una nota cualitativa válida
                                if (!empty($nAcumulado) && (is_numeric($nAcumulado) || in_array($nAcumulado, ['A', 'R']))) 
                                {
                                    // Usamos number_format para asegurar los decimales si aplica
                                    echo $nTipoNota == 0 ? number_format($nAcumulado, 2) : $nAcumulado;
                                }
                            ?>
                        </td>
                        <td class="text-center <?php echo $sColorNotaTotal ?>">
                            <?php 
                                // Mostrar solo si no está vacío/cero o es una nota cualitativa válida
                                if (!empty($nTotal) && (is_numeric($nTotal) || in_array($nTotal, ['A', 'R']))) 
                                {
                                    echo $nTipoNota == 0 ? str_pad($nTotal,2,"0",STR_PAD_LEFT) : $nTotal;
                                }
                            ?>
                        </td>
                        <td class="text-center">
                            <?php if( !empty($nTotal) && (is_numeric($nTotal) || in_array($nTotal, ['A', 'R']))) : ?>
                                <?php echo $aDocente['Usuario']['username'] ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php $nRow++; ?>
                <?php endforeach; ?>
            </tbody>
            <tfoot class="no-padding">
                <tr>
                    <td colspan="7" class="text-center">
                        <?php //echo $this->Paginator->counter(array('format' => 'Página {:page} de {:pages}, Mostrando {:current} Registros de {:count} en total, Desde el registro {:start}, Hasta el {:end}'));?>
                    </td>
                </tr>
                <tr>
                    <td colspan="7" class="text-center">
                        <?php //echo $this->Paginator->pagination(array('ul' => 'pagination pagination-sm')); ?>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
    <div class="box-footer">
        <?php echo $this->Html->link('<i class="fa fa-print"></i>&nbsp;Imprimir Lista', 
            array('controller' => 'reportes','action' => 'notasdecurso',$nCurso,$nDocente),
            array('class' => 'btn bg-orange btn-flat pull-left btn-imprimir-lista', 'escape' => false)); 
        ?>
        
        <a href="#" class="btn bg-green btn-flat pull-left btn-guardar-salir" style="display: none;">
            <i class="fa fa-save"></i>&nbsp;Guardar y Volver a Vista
        </a>

        <?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Volver',
            array('action' => 'cursosasignados',$nDocente),
            array('class' => 'btn bg-maroon btn-flat pull-right', 'escape' => false)); 
        ?>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function () {
        $('#modulo').text("Docente > Acta de Notas");

        let currentEditingIndex = null;
        const $tableBody = $('.table tbody');
        
        const OFFSET_COLUMNS = 3; 

        // Seleccionar los botones del footer
        const $btnImprimir = $('.btn-imprimir-lista');
        const $btnGuardarSalir = $('.btn-guardar-salir');
        
        // Función auxiliar para re-crear el input en la celda
        function createInputInCell($cell, evalData, studentId, evalId, gradeValue, colIndex) {
            // Si el valor es nulo o indefinido, usar cadena vacía
            gradeValue = gradeValue === undefined || gradeValue === null ? '' : String(gradeValue);
            
             // Almacenar el contenido original (el texto de la nota)
            $cell.data('original-html', gradeValue);

            const $input = $('<input>', {
                type: 'text',
                value: gradeValue,
                class: 'form-control input-sm edit-nota',
                // AJUSTE DE ESTILO: Limitar ancho a 60px y centrar
                style: 'width: 60px; text-align: center; padding: 2px 4px; display: inline-block;', 
                'data-student-id': studentId,
                'data-eval-id': evalId,
                'data-escala': evalData.escala,
                'data-ponderacion': evalData.ponderacion,
                'data-col-index': colIndex 
            });

            // Reemplazar el contenido de la celda con el input
            $cell.html($input);
            
            // Re-asignar los eventos de guardado.
            $input.on('blur keypress', function(event) {
                if (event.type === 'blur' || (event.type === 'keypress' && event.which === 13)) {
                    event.preventDefault(); 
                    saveGrade($(this), event.which === 13);
                }
            });
            
            return $input;
        }

        // ----------------------------------------------------
        // FUNCIÓN PRINCIPAL: HABILITAR LA EDICIÓN DE COLUMNA
        // ----------------------------------------------------
        $('.btn-evaluacion').on('click', function(e) {
            e.preventDefault();
            const $button = $(this);
            const evalIndex = $button.data('eval-index');
            const colIndex = evalIndex + OFFSET_COLUMNS;
            
            const evalData = {
                ponderacion: $button.data('ponderacion'),
                escala: $button.data('escala')
            };

            if (currentEditingIndex === evalIndex) {
                disableEditing();
                currentEditingIndex = null;
                $button.removeClass('btn-success').addClass('btn-default');
                
                $btnImprimir.show();
                $btnGuardarSalir.hide();
                return;
            }

            disableEditing();
            currentEditingIndex = evalIndex;
            
            $('.btn-evaluacion').removeClass('btn-success').addClass('btn-default');
            $button.removeClass('btn-default').addClass('btn-success');
            
            // Ocultar Imprimir, Mostrar Guardar
            $btnImprimir.hide();
            $btnGuardarSalir.show();


            $tableBody.find('tr').each(function() {
                const $row = $(this);
                const $gradeCell = $row.children('td').eq(colIndex);
                
                if ($gradeCell.length && $gradeCell.hasClass('celda-nota-editable')) {
                    
                    const studentId = $gradeCell.data('student-id');
                    const evalId = $gradeCell.data('eval-id');
                    // Usamos el valor almacenado en data-current-grade
                    const currentValue = $gradeCell.data('current-grade') || $gradeCell.text().trim();
                    
                    createInputInCell($gradeCell, evalData, studentId, evalId, currentValue, colIndex);
                }
            });

            $tableBody.find('tr:first-child .edit-nota').focus().select();
        });

        // ----------------------------------------------------
        // FUNCIÓN AUXILIAR: DESHABILITAR LA EDICIÓN
        // ----------------------------------------------------
        function disableEditing() {
            $tableBody.find('input.edit-nota').each(function() {
                const $input = $(this);
                const $cell = $input.closest('td');
                const gradeText = $input.val().trim();
                
                // Si la nota es una cadena vacía, la celda queda vacía
                $cell.text(gradeText); 
                $cell.data('current-grade', gradeText);
                $cell.data('original-html', gradeText); 
            });
            $('.btn-evaluacion').removeClass('btn-success');
            
            $btnImprimir.show();
            $btnGuardarSalir.hide();
        }

        // ----------------------------------------------------
        // FUNCIÓN DE GUARDADO (VALIDACIÓN Y AJAX)
        // ----------------------------------------------------
        function saveGrade($input, isEnter) {
            const studentId = $input.data('student-id');
            const evalId = $input.data('eval-id');
            const escala = $input.data('escala');
            const ponderacion = $input.data('ponderacion');
            const colIndex = $input.data('col-index');
            let newGrade = $input.val().trim();
            const $cell = $input.closest('td');
            const currentGrade = $cell.data('current-grade'); 

            if (newGrade === currentGrade) {
                 if (isEnter) {
                     moveToNextInput(colIndex, $cell);
                 }
                 return;
            }
            
            // Si el campo se deja vacío, se asume que se quiere borrar/dejar sin nota (válido)
            if (newGrade === "") {
                performSave(studentId, evalId, "", escala, $cell, currentGrade, colIndex, isEnter);
                return;
            }


            // 1. VALIDACIÓN
            let isValid = true;
            let finalGrade = newGrade;
            
            if (escala == 3) { // A/R
                finalGrade = newGrade.toUpperCase();
                if (finalGrade !== 'A' && finalGrade !== 'R') {
                    isValid = false;
                    alert('Validación: Solo se permiten "A" (Aprobado) o "R" (Reprobado) para esta evaluación.');
                }
            } else if (escala == 1 || escala == 2) { // Cuantitativas
                newGrade = newGrade.replace(',', '.');
                
                // Validar si el formato incluye más de dos decimales
                const decimalCheck = newGrade.split('.');
                if (decimalCheck.length > 1 && decimalCheck[1].length > 2) {
                    isValid = false;
                    alert('Validación: Solo se permiten un máximo de dos decimales.');
                }
                
                finalGrade = parseFloat(newGrade);
                
                if (isNaN(finalGrade)) {
                    isValid = false;
                    alert('Validación: Debe ingresar un valor numérico.');
                } else {
                    if (finalGrade < 0) {
                        isValid = false;
                        alert('Validación: La nota no puede ser negativa.');
                    } else if (escala == 1 && finalGrade > 20) { // 1-20
                        isValid = false;
                        alert('Validación: La nota máxima para esta escala es 20.');
                    } else if (escala == 2) { // 1-100 / Ponderación
                        if (finalGrade > ponderacion) {
                            isValid = false;
                            alert(`Validación: La nota no puede superar la ponderación asignada (${ponderacion}).`);
                        } else {
                            finalGrade = parseFloat(newGrade).toFixed(2); // Formatear para envío
                        }
                    } else if (escala == 1) {
                         finalGrade = parseFloat(newGrade).toFixed(2); // Formatear para envío
                    }
                }
            }

            if (!isValid) {
                $input.focus().select(); 
                return;
            }
            
            performSave(studentId, evalId, finalGrade, escala, $cell, currentGrade, colIndex, isEnter);
        }
        
        // ----------------------------------------------------
        // FUNCIÓN AUXILIAR: REALIZAR EL GUARDADO (AJAX)
        // ----------------------------------------------------
        function performSave(studentId, evalId, gradeToSend, escala, $cell, currentGrade, colIndex, isEnter) {
            
            $cell.html('<i class="fa fa-spinner fa-spin"></i>'); 
            
            const $activeButton = $('.btn-evaluacion.btn-success');
            const evalData = {
                ponderacion: $activeButton.data('ponderacion'),
                escala: $activeButton.data('escala')
            };

            $.ajax({
                url: '<?php echo $this->Html->url(array('controller' => 'docentes', 'action' => 'save_grade_action')); ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    student_id: studentId,
                    eval_id: evalId,
                    grade: gradeToSend, // Puede ser cadena vacía si se borró
                    escala: escala,
                },
                success: function(response) {
                    
                    // La nota a mostrar es la que se envió (o la que regresa el servidor)
                    const savedGrade = response.new_grade || gradeToSend; 
                    
                    if (response.success) {
                        
                        $cell.removeClass('text-danger text-primary text-info').addClass('text-success'); 
                        $cell.data('current-grade', savedGrade); 
                        
                        // Re-creamos el input para mantener la edición activa
                        const $newInput = createInputInCell($cell, evalData, studentId, evalId, savedGrade, colIndex);

                        if (isEnter) {
                            moveToNextInput(colIndex, $cell);
                        } else {
                            $newInput.focus().select();
                        }
                        // **TO-DO:** Implementar la actualización de las columnas 'Total' y 'Nota' aquí.

                    } else {
                        alert('Error del servidor: ' + response.message);
                        $cell.removeClass('text-success').addClass('text-danger'); 
                        // Restauramos el valor ANTERIOR si falla el guardado
                        createInputInCell($cell, evalData, studentId, evalId, currentGrade, colIndex).focus().select();
                    }
                },
                error: function(xhr, status, error) {
                    alert('Error de conexión AJAX: No se pudo contactar al servidor. Reintente.');
                    $cell.removeClass('text-success').addClass('text-danger');
                    createInputInCell($cell, evalData, studentId, evalId, currentGrade, colIndex).focus().select();
                }
            });
        }
        
        // Función para mover el foco al siguiente input (solo si existe)
        function moveToNextInput(colIndex, $currentCell) {
            const $nextRow = $currentCell.closest('tr').next('tr');
            if ($nextRow.length) {
                $nextRow.children('td').eq(colIndex).find('input.edit-nota').focus().select();
            } else {
                $currentCell.find('input.edit-nota').focus().select();
            }
        }
        
        // ----------------------------------------------------
        // Manejar el botón Guardar y Volver a Vista
        // ----------------------------------------------------
        $btnGuardarSalir.on('click', function(e) {
            e.preventDefault();
            
            // Forzar el guardado del input que tenga el foco (si hay alguno)
            $(':focus').trigger('blur');
            
            // Deshabilitar formalmente la edición (limpia los inputs)
            disableEditing();
            
            // Recargar la página para mostrar los totales actualizados por el servidor
            window.location.reload(); 
        });
    });
</script>