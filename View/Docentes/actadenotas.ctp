<div class="box box-default">
    <div class="box-header with-border">
        <h3 class="box-title">
            <i class="fa fa-book"></i>&nbsp;ACTA DE NOTAS&nbsp;<strong><?php echo $aCurso['Periodo']['name'];?></strong>
        </h3>
        <div class="box-tools pull-right">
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
                    <?php 
                    // Acceso a los datos del Docente correctamente cargados
                    echo $this->Decorate->FNC($aDocente['Docente']['cedula']).": ".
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
                        'data-eval-index' => $i,
                        'data-eval-id' => $aContenidos[$i]['ContenidoCurso']['id'],
                        'data-ponderacion' => $aContenidos[$i]['ContenidoCurso']['ponderacion'],
                        'data-escala' => $aContenidos[$i]['ContenidoCurso']['escala'],
                        'data-tipo-nota' => $nTipoNota,
                        'title' => $aContenidos[$i]['ContenidoCurso']['detalle']
                    )
                )
                ?>
            <?php endfor;?>&nbsp;
            <?php echo $this->Html->link('Cerrar Acta','#', array(
                'class' => 'btn bg-orange btn-xs pull-right', 'title' => 'Cerrar Acta',
                'escape' => false))
            ?>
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
                <?php $nRow = 1; ?>
                <?php $nValor = 0; $nAcumulado = 0;?>
                <?php foreach($aParticipantes as $key) : ?>
                    <?php
                        $nValor = 0; $nAcumulado = 0; $nTotal = 0;
                    ?>
                    <tr>
                        <td><?php echo $nRow ?></td>
                        <td><?php echo $this->Decorate->FNC($key['Estudiante']['cedula']) ?></td>
                        <td><?php echo $key['Estudiante']['name'] ?></td>
                        <?php for($i = 0; $i < $nCols; $i++) : ?>
                            <?php 
                                //  Acceso directo al mapa de notas
                                $contenidoCursoId = $aContenidos[$i]['ContenidoCurso']['id'];
                                $notaData = $key['NotasMap'][$contenidoCursoId] ?? null; 
                                
                                $sRawValue = $notaData['calificacion'] ?? "";
                                $nEscala = $aContenidos[$i]['ContenidoCurso']['escala'];
                                $sValue = $sRawValue; 

                                //if (($nEscala == 1 || $nEscala == 2) && $sValue !== "" && is_numeric($sValue)) {
                                if (($nTipoNota == 0) && $sValue !== "" && is_numeric($sValue)) {
                                    $sValue = number_format(floatval($sValue), 2, '.', '');
                                }
                            ?>                            
                            <?php if( !empty($notaData) ) : ?>
                                <?php                                    
                                    if ($nTipoNota == 0) { // Cuantitativa
                                        if($nEscala == 1) { 
                                            $nMinima = 10;
                                        } elseif($nEscala == 2){ 
                                            $nMinima = $aContenidos[$i]['ContenidoCurso']['ponderacion'] / 2;
                                        } elseif($nEscala == 3){ 
                                            $nMinima = 55;
                                        } else { 
                                            $nMinima = $sRequisito; // Nota mínima del programa
                                        }
                                    } else { // Cualitativa
                                        $nMinima = "A"; 
                                    }

                                    // AZUL para Aprobado, ROJO para Reprobado
                                    $esAprobada = ($sRawValue != "" && (is_numeric($sRawValue) ? $sRawValue >= $nMinima : $sRawValue == $nMinima));
                                    
                                    if ($esAprobada)
                                    {
                                        $sColorNota = "text-primary"; // AZUL: Aprobado
                                    }elseif($sRawValue != ""){
                                        $sColorNota = "text-danger"; // ROJO: Reprobado
                                    }else{
                                        $sColorNota = "";
                                    }
                                    
                                    // --- CÁLCULO DEL ACUMULADO ---
                                    if ($sRawValue != "")
                                    {
                                        if ($nTipoNota == 0)
                                        {
                                            if ($nEscala == 1) 
                                            {
                                                $nValor = ( floatval($sRawValue) * floatval($aContenidos[$i]['ContenidoCurso']['ponderacion'])) / 100;
                                                $nAcumulado += $nValor;
                                            } elseif($nEscala == 2 ) {
                                                $nAcumulado += floatval($sRawValue);
                                            } elseif($nEscala == 3 ) {
                                                $nAcumulado += floatval($sRawValue);
                                            }else{
                                                $nAcumulado += floatval($sRawValue);
                                            }                                           
                                        } else {
                                            $nAcumulado = $sValue; 
                                        }                                        
                                    } 
                                ?>
                                <td class="text-center <?php echo $sColorNota ?> celda-nota-editable"
                                    data-student-id="<?php echo $key['Estudiante']['id'] ?>" 
                                    data-eval-id="<?php echo $contenidoCursoId ?>"
                                    data-col-index="<?php echo $i + 3; ?>" 
                                    data-current-grade="<?php echo $sValue ?>"
                                    data-escala="<?php echo $nEscala ?>" 
                                    data-tipo-nota="<?php echo $nTipoNota ?>"
                                    >
                                    <?php echo $sValue; ?>
                                </td>
                            <?php else : ?>
                                <td class="text-center celda-nota-editable"
                                    data-student-id="<?php echo $key['Estudiante']['id'] ?>" 
                                    data-eval-id="<?php echo $contenidoCursoId ?>"
                                    data-col-index="<?php echo $i + 3; ?>" 
                                    data-current-grade=""
                                    data-escala="<?php echo $nEscala ?>"
                                    data-tipo-nota="<?php echo $nTipoNota ?>"
                                    >
                                </td>
                            <?php endif; ?>
                        <?php endfor; ?>

                        
                        <?php 
                            // --- CÁLCULO DE TOTAL Y NOTA FINAL ---
                            if ($nAcumulado > 100) {
                                $nAcumulado = $nAcumulado / $nIndicadores;
                            }
                            if ($nTipoNota == 0) 
                            {
                                $nTotal = round($nAcumulado, 0, PHP_ROUND_HALF_UP);
                                if (isset($nEscala) &&$nEscala > 1) {
                                    $nTotal = floatval($this->Notas->escala($nTotal));
                                }
                                if (isset($nEscala) && $nEscala == 2) 
                                {
                                    //$sColorNotaTotal = $nTotal < 55 ?
                                    $sColorNotaTotal = $nTotal < $sRequisito ?
                                    'text-danger' : 'text-primary';
                                } else {
                                    $sColorNotaTotal = $nTotal >= $sRequisito ?
                                    'text-primary' : 'text-danger';
                                }
                            } else {
                                $nTotal = $nAcumulado;
                                $sColorNotaTotal = $nTotal == "A" ? 'text-primary' : 'text-danger';
                            }
                            if (empty($nAcumulado) || (is_numeric($nAcumulado) && $nAcumulado == 0 && count($key['NotasMap']) == 0)) {
                                $sColorNotaTotal = "";
                            }
                        ?>
                        <td class="text-center <?php echo $sColorNotaTotal ?>">
                            <?php 
                                if (!empty($nAcumulado) && (is_numeric($nAcumulado) || in_array($nAcumulado, ['A', 'R']))) 
                                {
                                    echo $nTipoNota == 0 ?
                                    number_format($nAcumulado, 2) : $nAcumulado;
                                }
                            ?>
                        </td>
                        <td class="text-center <?php echo $sColorNotaTotal ?>">
                            <?php 
                                if (!empty($nTotal) && (is_numeric($nTotal) || in_array($nTotal, ['A', 'R']))) 
                                {
                                    echo $nTipoNota == 0 ?
                                    str_pad($nTotal,2,"0",STR_PAD_LEFT) : $nTotal;
                                }
                            ?>
                        </td>
                        <td class="text-center">
                            <?php if( !empty($nTotal) && (is_numeric($nTotal) || in_array($nTotal, ['A', 'R']))) : ?>
                                <?php echo $aDocente['Usuario']['username'] ?? 'N/A'; // Acceso al username ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php $nRow++; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="box-footer">
        <?php echo $this->Html->link('<i class="fa fa-print"></i>&nbsp;Imprimir Lista', 
            array('controller' => 'reportes','action' => 'notasdecurso',$nCurso,$nDocente),
            array('class' => 'btn bg-orange btn-flat pull-left btn-imprimir-lista', 'escape' => false));
        ?>
        
        <a href="#" class="btn bg-green btn-flat pull-left btn-guardar-salir" style="display: none;">
            <i class="fa fa-save"></i>&nbsp;Guardar Notas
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

        const $btnImprimir = $('.btn-imprimir-lista');
        const $btnGuardarSalir = $('.btn-guardar-salir');
        
        // Función de error de validación
        function showValidationError($input, message) {
            // ... (Función de error) ...
            const $cell = $input.closest('td');
            const $errorDiv = $('<div>', {
                class: 'text-danger small',
                text: message
            });
            $cell.find('.text-danger.small').remove(); 
            $cell.append($errorDiv);
            const enteredValue = $input.val();
            $input.val(enteredValue);
            
            setTimeout(() => {
                $errorDiv.fadeOut(500, function() {
                    $(this).remove();
                });
            }, 3000);
            
            $input.focus().select();
        }

        // Filtro de teclado Cualitativo (Solo Letras)
        function handleQualitativeInput(event) {
            if (event.ctrlKey || event.altKey || event.metaKey || 
                [8, 9, 13, 27, 37, 39, 46].indexOf(event.which) !== -1) {
                return true; 
            }
            const char = String.fromCharCode(event.which);
            if (!/[a-zA-Z]/.test(char)) {
                event.preventDefault();
                return false;
            }
            const $input = $(this);
            setTimeout(function() {
                const start = $input[0].selectionStart;
                const end = $input[0].selectionEnd;
                $input.val($input.val().toUpperCase());
                $input[0].setSelectionRange(start, end);
            }, 0);
            return true;
        }


        // Filtro de teclado Cuantitativo (Solo Números y decimales)
        function handleQuantitativeInput(event) {
            if (event.ctrlKey || event.altKey || event.metaKey || 
                [8, 9, 13, 27, 37, 39, 46].indexOf(event.which) !== -1) {
                return true; 
            }
            const char = String.fromCharCode(event.which);
            const currentValue = $(this).val();

            if (/[0-9]/.test(char)) {
                return true;
            }

            if (char === '.' || char === ',') {
                if (currentValue.includes('.') || currentValue.includes(',')) {
                    event.preventDefault(); 
                    return false;
                }
                return true;
            }

            event.preventDefault();
            return false;
        }

        // Función auxiliar para re-crear el input en la celda
        function createInputInCell($cell, evalData, studentId, evalId, gradeValue, colIndex) {
            gradeValue = gradeValue === undefined || gradeValue === null ? '' : String(gradeValue);
            
            const tipoNota = $cell.data('tipo-nota'); 

            if (tipoNota == 0 && gradeValue !== '' && !isNaN(parseFloat(gradeValue))) {
                 gradeValue = parseFloat(gradeValue).toFixed(2);
            }
            
            $cell.data('original-html', gradeValue);

            const $input = $('<input>', {
                type: 'text',
                value: tipoNota == 1 ? gradeValue.toUpperCase() : gradeValue,
                class: 'form-control input-sm edit-nota',
                style: 'width: 60px; text-align: center; padding: 2px 4px; display: inline-block;', 
                'data-student-id': studentId,
                'data-eval-id': evalId,
                'data-escala': $cell.data('escala'), 
                'data-ponderacion': $cell.data('ponderacion'), 
                'data-col-index': colIndex,
                'data-tipo-nota': tipoNota
            });

            $cell.html($input);
            
            // 🚀 LÓGICA DE ASIGNACIÓN CORREGIDA 🚀
            if (tipoNota == 1) { // 1 = Cualitativa -> Solo Letras
                $input.on('keypress', handleQualitativeInput);
            } else { // 0 = Cuantitativa -> Solo Números
                $input.on('keypress', handleQuantitativeInput);
            }

            $input.on('blur keypress', function(event) {
                if (event.type === 'blur' || (event.type === 'keypress' && event.which === 13)) {
                    if (tipoNota == 1) {
                        $(this).val($(this).val().toUpperCase());
                    }
                    event.preventDefault(); 
                    saveGrade($(this), event.which === 13);
                }
            });
            
            return $input;
        }

        // FUNCIÓN PRINCIPAL: HABILITAR LA EDICIÓN DE COLUMNA
        $('.btn-evaluacion').on('click', function(e) {
            e.preventDefault();
            const $button = $(this);
            const evalIndex = $button.data('eval-index');
            const evalId = $button.data('eval-id'); 
            const colIndex = evalIndex + OFFSET_COLUMNS;
            
            const evalData = {
                ponderacion: $button.data('ponderacion'),
                escala: $button.data('escala'),
                tipoNota: $button.data('tipo-nota')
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
            
            $btnImprimir.hide();
            $btnGuardarSalir.show();


            $tableBody.find('tr').each(function() {
                const $row = $(this);
                const $gradeCell = $row.children('td').eq(colIndex);
                
                if ($gradeCell.length && $gradeCell.hasClass('celda-nota-editable')) {
                    
                    const studentId = $gradeCell.data('student-id');
                    const cellEvalId = $gradeCell.data('eval-id'); 
                    const currentValue = $gradeCell.data('current-grade') || $gradeCell.text().trim();
                    
                    createInputInCell($gradeCell, evalData, studentId, cellEvalId, currentValue, colIndex);
                }
            });

            $tableBody.find('tr:first-child .edit-nota').focus().select();
        });

        // FUNCIÓN AUXILIAR: DESHABILITAR LA EDICIÓN
        function disableEditing() {
            $tableBody.find('input.edit-nota').each(function() {
                const $input = $(this);
                const $cell = $input.closest('td');
                let gradeText = $input.val().trim();
                const tipoNota = $input.data('tipo-nota');
                
                if (tipoNota == 0 && gradeText !== '' && !isNaN(parseFloat(gradeText))) {
                    gradeText = parseFloat(gradeText).toFixed(2);
                } else if (tipoNota == 1) {
                    gradeText = gradeText.toUpperCase();
                }
                
                $cell.text(gradeText); 
                $cell.data('current-grade', gradeText);
                $cell.data('original-html', gradeText); 
                
                $cell.find('.text-danger.small').remove(); 
            });
            $('.btn-evaluacion').removeClass('btn-success');
            
            $btnImprimir.show();
            $btnGuardarSalir.hide();
        }

        // FUNCIÓN DE GUARDADO (VALIDACIÓN Y AJAX)
        function saveGrade($input, isEnter) {
            const studentId = $input.data('student-id');
            const evalId = $input.data('eval-id');
            const escala = $input.data('escala');
            const tipoNota = $input.data('tipo-nota');
            const ponderacion = $input.data('ponderacion');
            const colIndex = $input.data('col-index');
            let newGrade = $input.val().trim();
            const $cell = $input.closest('td');
            const currentGrade = String($cell.data('current-grade')).trim(); 
            const maxPonderacion = parseFloat(ponderacion);
            const changed = (newGrade !== currentGrade);
            let validationMessage = '';
            let finalGrade = newGrade;

            $cell.find('.text-danger.small').remove(); 

            if (newGrade === "") {
                if (currentGrade !== "") { 
                    performSave(studentId, evalId, "", escala, $cell, currentGrade, colIndex, isEnter); 
                } else if (isEnter) {
                    moveToNextInput(colIndex, $cell);
                }
                return;
            }

            // 2. LÓGICA DE VALIDACIÓN 
            
            if (tipoNota == 1) { // 1 = ESCALA CUALITATIVA A/R
                finalGrade = newGrade.toUpperCase();
                
                if (finalGrade !== 'A' && finalGrade !== 'R') {
                    validationMessage = 'Solo se permiten "A" (Aprobado) o "R" (Reprobado) para esta evaluación.';
                }
            } else if (tipoNota == 0) { // 0 = ESCALAS CUANTITATIVAS
                
                newGrade = newGrade.replace(',', '.');
                
                const decimalCheck = newGrade.split('.');
                if (decimalCheck.length > 1 && decimalCheck[1].length > 2) {
                    validationMessage = 'Solo se permiten un máximo de dos decimales.';
                }
                
                finalGrade = parseFloat(newGrade);
                
                if (!validationMessage && isNaN(finalGrade)) {
                    validationMessage = 'Debe ingresar un valor numérico.';
                } else if (!validationMessage) {
                    
                    if (finalGrade < 0) {
                        validationMessage = 'La nota no puede ser negativa.';
                    }
                    
                    if (!validationMessage && escala == 1) { 
                        if (finalGrade > 20) {
                            validationMessage = 'La nota máxima para esta escala es 20.';
                        } 
                    }
                    
                    if (!validationMessage && escala == 2) { 
                        if (finalGrade > maxPonderacion) {
                            validationMessage = `La nota no puede superar la ponderación asignada (${maxPonderacion}).`;
                        }
                    }

                    if (!validationMessage) {
                        finalGrade = finalGrade.toFixed(2); 
                    }
                }
            }

            // 3. Manejo de Error de Validación 
            if (validationMessage) {
                showValidationError($input, validationMessage);
                return; 
            }
            
            if (!changed) {
                if (tipoNota == 0) {
                    $input.val(finalGrade); 
                    $cell.data('current-grade', finalGrade); 
                }

                if (isEnter) {
                    moveToNextInput(colIndex, $cell);
                }
                return; 
            }
            
            performSave(studentId, evalId, finalGrade, escala, $cell, currentGrade, colIndex, isEnter);
        }
        
        // FUNCIÓN AUXILIAR: REALIZAR EL GUARDADO (AJAX)
        function performSave(studentId, evalId, gradeToSend, escala, $cell, currentGrade, colIndex, isEnter) {
            
            $cell.html('<i class="fa fa-spinner fa-spin"></i>'); 
            
            const $activeButton = $('.btn-evaluacion.btn-success');
            const evalData = {
                ponderacion: $activeButton.data('ponderacion'),
                escala: $activeButton.data('escala'),
                tipoNota: $activeButton.data('tipo-nota')
            };

            // ⚠️ IMPORTANTE: Añadir nCurso y nDocente para que el action funcione
            const nCurso = '<?php echo $nCurso; ?>'; 
            const nDocente = '<?php echo $nDocente; ?>'; 

            $.ajax({
                url: basePath + 'docentes/grabaNotasAjax',
                type: 'POST',
                dataType: 'json',
                data: {
                    student_id: studentId,
                    eval_id: evalId,
                    grade: gradeToSend,
                    escala: escala,
                    curso_id: nCurso, // Enviando el curso
                    docente_id: nDocente, // Enviando el docente
                },
                success: function(response) {
                    
                    const savedGrade = response.new_grade; 
                    
                    if (response.success) {
                        
                        $cell.removeClass('text-danger text-primary text-info').addClass('text-success'); 
                        $cell.data('current-grade', savedGrade); 
                        
                        $cell.data('tipo-nota', evalData.tipoNota);
                        $cell.data('escala', evalData.escala); 
                        
                        const $newInput = createInputInCell($cell, evalData, studentId, evalId, savedGrade, colIndex);

                        // TODO: Si el backend devuelve los nuevos totales, actualizarlos aquí.
                        // if (response.totals) {
                        //     // Lógica para actualizar las columnas "Total" y "Nota"
                        // }


                        if (isEnter) {
                            moveToNextInput(colIndex, $cell);
                        } 

                    } else {
                        alert('Error del servidor: ' + response.message);
                        $cell.removeClass('text-success').addClass('text-danger'); 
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
        
        // Función para mover el foco al siguiente input
        function moveToNextInput(colIndex, $currentCell) {
            const $nextRow = $currentCell.closest('tr').next('tr');
            if ($nextRow.length) {
                $nextRow.children('td').eq(colIndex).find('input.edit-nota').focus().select();
            } else {
                $currentCell.find('input.edit-nota').focus().select();
            }
        }
        
        // Manejar el botón Guardar y Volver a Vista
        $btnGuardarSalir.on('click', function(e) {
            e.preventDefault();
            
            $(':focus').trigger('blur');
            
            disableEditing();
            
            window.location.reload(); 
        });
    });
</script>