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
                        'data-eval-index' => $i,
                        // Mantenemos data-ponderacion y data-escala para la lógica del cálculo en el futuro (si aplica)
                        'data-ponderacion' => $aContenidos[$i]['ContenidoCurso']['ponderacion'],
                        'data-escala' => $aContenidos[$i]['ContenidoCurso']['escala'],
                        'data-tipo-nota' => $nTipoNota, // Usamos nTipoNota para la validación general
                        'title' => $aContenidos[$i]['ContenidoCurso']['detalle']
                    )
                )
                ?>
            <?php endfor;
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
                        <?php $nIdx++;
                        ?>
                        <?php if( $i == $nCols-1) : ?>
                            <th class="text-center">Total</th>
                            <th class="text-center">Nota</th>
                            <th class="text-center">Responsable</th>
                        <?php endif;
                        ?>
                    <?php endfor;
                    ?> 
                </tr>
            </thead>
            <tbody>
                <?php $nRow = 1;
                $nValor = 0; $nAcumulado = 0;?>
                <?php foreach($aParticipantes as $key) : ?>
                    <?php $nValor = 0;
                    $nAcumulado = 0; $nTotal = 0;?>
                    <tr>
                        <td><?php echo $nRow ?></td>
                        <td><?php echo $this->Decorate->FNC($key['Estudiante']['cedula']) ?></td>
                        <td><?php echo $key[0]['name'] ?></td>
                        <?php for($i = 0; $i < $nCols; $i++) : ?>
                            <?php 
                                // Obtener el valor de la nota sin formato (RAW)
                                $sRawValue = isset($key['Nota'][$i]['EstudianteNota']['calificacion']) ? $key['Nota'][$i]['EstudianteNota']['calificacion'] : "";
                                $nEscala = $aContenidos[$i]['ContenidoCurso']['escala'];
                                $sValue = $sRawValue; // Valor que se usará para data-current-grade y echo
                                
                                // Aplicar formato con dos decimales solo si es cuantitativa (1 o 2)
                                if (($nEscala == 1 || $nEscala == 2) && $sValue !== "" && is_numeric($sValue)) {
                                    $sValue = number_format(floatval($sValue), 2, '.', '');
                                }
                            ?>
                            <?php if( isset($key['Nota'][$i]) ) : ?>
                                <?php
                                    // Lógica de coloración
                                    if ($nTipoNota == 0) {                                    
                                        if($nEscala == 1) { $nMinima = 10;
                                        }
                                        elseif($nEscala == 2){ $nMinima = $aContenidos[$i]['ContenidoCurso']['ponderacion'] / 2;
                                        }
                                        else{ $nMinima = $sRequisito;
                                        }
                                    } else {
                                        $nMinima = "A";
                                    }

                                    // Lógica de coloración basada en el valor RAW para evitar problemas de comparación
                                    if ( $sRawValue != "" && (is_numeric($sRawValue) ? $sRawValue >= $nMinima : $sRawValue == $nMinima) )
                                    {
                                        $sColorNota = "text-primary";
                                    }elseif($sRawValue != ""){
                                        $sColorNota = "text-danger";
                                    }else{
                                        $sColorNota = "";
                                    }
                                ?>
                                <td class="text-center <?php echo $sColorNota ?> celda-nota-editable"
                                    data-student-id="<?php echo $key['Estudiante']['id'] ?? $key['Estudiante']['cedula'] ?>" 
                                    data-eval-id="<?php echo $aContenidos[$i]['ContenidoCurso']['id'] ?>"
                                    data-col-index="<?php echo $i + 3; ?>" 
                                    data-current-grade="<?php echo $sValue ?>"
                                    data-escala="<?php echo $nEscala ?>" 
                                    data-tipo-nota="<?php echo $nTipoNota ?>" // <-- Usamos nTipoNota aquí
                                    >
                                    <?php
                                        if ($sValue != "")
                                        {
                                            if ($nTipoNota == 0)
                                            {
                                                if ($nEscala == 1) 
                                                {
                                                    // Usamos $sRawValue para los cálculos
                                                    $nValor = ( floatval($sRawValue) * floatval($aContenidos[$i]['ContenidoCurso']['ponderacion'])) / 100;
                                                    $nAcumulado += $nValor;
                                                    // Mostramos el valor formateado $sValue
                                                    echo $sValue;
                                                } elseif($nEscala == 2) {
                                                    $nAcumulado += floatval($sRawValue);
                                                    echo $sValue;
                                                }else{
                                                    // Para otras escalas numéricas futuras que no necesiten formato .00
                                                    $nAcumulado += floatval($sRawValue);
                                                    echo $sValue;
                                                }                                            
                                            } else {
                                                $nAcumulado = $sValue;
                                                echo $sValue;
                                            }                                        
                                        } 
                                        // Si $sValue está vacío, la celda queda vacía.
                                    ?>
                                </td>
                            <?php else : ?>
                                <td class="text-center celda-nota-editable"
                                    data-student-id="<?php echo $key['Estudiante']['id'] ?? $key['Estudiante']['cedula'] ?>" 
                                    data-eval-id="<?php echo $aContenidos[$i]['ContenidoCurso']['id'] ?>"
                                    data-col-index="<?php echo $i + 3; ?>" 
                                    data-current-grade=""
                                    data-escala="<?php echo $nEscala ?>"
                                    data-tipo-nota="<?php echo $nTipoNota ?>" // <-- Usamos nTipoNota aquí
                                    >
                                </td>
                            <?php endif;
                            ?>
                        <?php endfor;
                        ?>
                        <?php 
                            if ($nTipoNota == 0) 
                            {
                                $nTotal = round($nAcumulado, 0, PHP_ROUND_HALF_UP);
                                if (isset($nEscala) && $nEscala == 2) 
                                {
                                    $sColorNotaTotal = $nTotal < 55 ?
                                    'text-danger' : 'text-primary';
                                    $nTotal = $this->Escala->nota($nAcumulado);
                                } else {
                                    $sColorNotaTotal = $nTotal >= $sRequisito ?
                                    'text-primary' : 'text-danger';
                                }
                            } else {
                                $nTotal = $nAcumulado;
                                $sColorNotaTotal = $nTotal == "A" ? 'text-primary' : 'text-danger';
                            }
                            if (empty($nAcumulado) || (is_numeric($nAcumulado) && $nAcumulado == 0 && count($key['Nota']) == 0)) {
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
                                <?php echo $aDocente['Usuario']['username'] ?>
                            <?php endif;
                            ?>
                        </td>
                    </tr>
                    <?php $nRow++;
                    ?>
                <?php endforeach;
                ?>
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
        
        // ----------------------------------------------------
        // FUNCIÓN CLAVE: MUESTRA EL ERROR EN LA CELDA (REEMPLAZA ALERT)
        // ----------------------------------------------------
        function showValidationError($input, message) {
            const $cell = $input.closest('td');
            
            // 1. Mostrar el mensaje de error temporal
            const $errorDiv = $('<div>', {
                class: 'text-danger small',
                text: message
            });
            
            // Eliminar mensajes de error anteriores
            $cell.find('.text-danger.small').remove(); 
            
            // Agregar el nuevo mensaje debajo del input
            $cell.append($errorDiv);
            
            // 2. Mantener el valor incorrecto introducido para que el usuario corrija
            const enteredValue = $input.val();
            $input.val(enteredValue);
            
            // 3. Quitar el mensaje después de 3 segundos
            setTimeout(() => {
                $errorDiv.fadeOut(500, function() {
                    $(this).remove();
                });
            }, 3000);
            
            // Re-enfocar el input para forzar la corrección
            $input.focus().select();
        }

        // ----------------------------------------------------
        // MANEJO DE TECLADO: CUALITATIVO (SOLO LETRAS, A MAYÚSCULA)
        // ----------------------------------------------------
        function handleQualitativeInput(event) {
            // Permitir teclas de control: Backspace, Tab, Enter, Escape, Flechas, Home, End
            if (event.ctrlKey || event.altKey || event.metaKey || 
                [8, 9, 13, 27, 37, 39, 46].indexOf(event.which) !== -1) {
                return true; 
            }

            const charCode = event.which;
            const char = String.fromCharCode(charCode);

            // Permitir solo letras (a-z, A-Z)
            if (!/[a-zA-Z]/.test(char)) {
                event.preventDefault();
                return false;
            }

            // Convertir a mayúscula en tiempo real (requiere un pequeño truco en jQuery)
            const $input = $(this);
            setTimeout(function() {
                const start = $input[0].selectionStart;
                const end = $input[0].selectionEnd;
                $input.val($input.val().toUpperCase());
                // Mantener el cursor en su lugar
                $input[0].setSelectionRange(start, end);
            }, 0);

            return true;
        }


        // ----------------------------------------------------
        // MANEJO DE TECLADO: CUANTITATIVO (SOLO NÚMEROS Y DECIMAL)
        // ----------------------------------------------------
        function handleQuantitativeInput(event) {
            // Permitir teclas de control: Backspace, Tab, Enter, Escape, Flechas, Home, End
            if (event.ctrlKey || event.altKey || event.metaKey || 
                [8, 9, 13, 27, 37, 39, 46].indexOf(event.which) !== -1) {
                return true; 
            }

            const charCode = event.which;
            const char = String.fromCharCode(charCode);
            const $input = $(this);
            const currentValue = $input.val();

            // Permitir solo dígitos
            if (/[0-9]/.test(char)) {
                return true;
            }

            // Permitir punto o coma decimal UNA SOLA VEZ
            if (char === '.' || char === ',') {
                // Verificar si ya existe un separador decimal
                if (currentValue.includes('.') || currentValue.includes(',')) {
                    event.preventDefault(); // Ya hay un separador decimal
                    return false;
                }
                return true;
            }

            event.preventDefault(); // Bloquear cualquier otro carácter
            return false;
        }

        // Función auxiliar para re-crear el input en la celda
        function createInputInCell($cell, evalData, studentId, evalId, gradeValue, colIndex) {
            gradeValue = gradeValue === undefined || gradeValue === null ? '' : String(gradeValue);
            
            const tipoNota = $cell.data('tipo-nota'); // <--- Leer tipo de nota de la celda

            // Aplicar formato al valor inicial del input solo si es cuantitativa
            if (tipoNota == 0 && gradeValue !== '' && !isNaN(parseFloat(gradeValue))) {
                 gradeValue = parseFloat(gradeValue).toFixed(2);
            }
            
            $cell.data('original-html', gradeValue);

            const $input = $('<input>', {
                type: 'text',
                // Si es cualitativa, el valor inicial debe ser en mayúscula para que se vea uniforme
                value: tipoNota == 1 ? gradeValue.toUpperCase() : gradeValue,
                class: 'form-control input-sm edit-nota',
                style: 'width: 60px; text-align: center; padding: 2px 4px; display: inline-block;', 
                'data-student-id': studentId,
                'data-eval-id': evalId,
                'data-escala': $cell.data('escala'), // <-- Leer escala de la celda
                'data-ponderacion': $cell.data('ponderacion'), // <-- Leer ponderacion de la celda
                'data-col-index': colIndex,
                'data-tipo-nota': tipoNota // <-- Pasar el tipo de nota al input
            });

            $cell.html($input);
            
            // ASIGNACIÓN DEL FILTRO DE TECLADO BASADO EN TIPO DE NOTA
            if (tipoNota == 1) { // 1 = Cualitativa
                $input.on('keypress', handleQualitativeInput);
            } else { // 0 = Cuantitativa
                $input.on('keypress', handleQuantitativeInput);
            }

            $input.on('blur keypress', function(event) {
                if (event.type === 'blur' || (event.type === 'keypress' && event.which === 13)) {
                    // Si es una cualitativa, forzamos a mayúscula final antes de guardar/validar.
                    if (tipoNota == 1) {
                        $(this).val($(this).val().toUpperCase());
                    }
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
                escala: $button.data('escala'),
                tipoNota: $button.data('tipo-nota') // <-- Usamos data-tipo-nota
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
                    const evalId = $gradeCell.data('eval-id');
                    const currentValue = $gradeCell.data('current-grade') || $gradeCell.text().trim();
                    
                    // Pasamos evalData (que contiene ponderacion/escala/tipoNota)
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
                let gradeText = $input.val().trim();
                const tipoNota = $input.data('tipo-nota');
                
                // Aplicar formato al texto que se queda en la celda
                if (tipoNota == 0 && gradeText !== '' && !isNaN(parseFloat(gradeText))) {
                    gradeText = parseFloat(gradeText).toFixed(2);
                } else if (tipoNota == 1) {
                    // Aseguramos mayúscula para el display final
                    gradeText = gradeText.toUpperCase();
                }
                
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
            const escala = $input.data('escala'); // <-- Crucial para límites cuantitativos
            const tipoNota = $input.data('tipo-nota'); // <-- Crucial para diferenciar cualitativa/cuantitativa
            const ponderacion = $input.data('ponderacion');
            const colIndex = $input.data('col-index');
            let newGrade = $input.val().trim();
            const $cell = $input.closest('td');
            const currentGrade = String($cell.data('current-grade')).trim(); 
            const maxPonderacion = parseFloat(ponderacion);
            const changed = (newGrade !== currentGrade);
            let validationMessage = '';
            let finalGrade = newGrade;


            // 1. Manejo de borrado ("" es un valor especial)
            if (newGrade === "") {
                if (currentGrade !== "") { 
                    performSave(studentId, evalId, "", escala, $cell, currentGrade, colIndex, isEnter); // Se envía escala
                } else if (isEnter) {
                    moveToNextInput(colIndex, $cell);
                }
                return;
            }


            // 2. LÓGICA DE VALIDACIÓN 
            
            if (tipoNota == 1) { // 1 = ESCALA CUALITATIVA A/R
                finalGrade = newGrade.toUpperCase();
                
                // Única validación: debe ser 'A' o 'R'
                if (finalGrade !== 'A' && finalGrade !== 'R') {
                    validationMessage = 'Solo se permiten "A" (Aprobado) o "R" (Reprobado) para esta evaluación.';
                    showValidationError($input, validationMessage);
                    return; 
                }
            } else if (tipoNota == 0) { // 0 = ESCALAS CUANTITATIVAS (LA ESCALA ENTRA EN JUEGO AQUÍ)
                
                // Normalizar decimal (punto) para el parseo de JavaScript
                newGrade = newGrade.replace(',', '.');
                
                // 2.1. Validación de Decimales
                const decimalCheck = newGrade.split('.');
                if (decimalCheck.length > 1 && decimalCheck[1].length > 2) {
                    validationMessage = 'Solo se permiten un máximo de dos decimales.';
                }
                
                finalGrade = parseFloat(newGrade);
                
                if (!validationMessage && isNaN(finalGrade)) {
                    validationMessage = 'Debe ingresar un valor numérico.';
                } else if (!validationMessage) {
                    
                    // 2.2. Check Negativos
                    if (finalGrade < 0) {
                        validationMessage = 'La nota no puede ser negativa.';
                    }
                    
                    // 2.3. Check Escala 1 (0-20)
                    if (!validationMessage && escala == 1) { 
                        if (finalGrade > 20) {
                            validationMessage = 'La nota máxima para esta escala es 20.';
                        } 
                    }
                    
                    // 2.4. Check Escala 2 (0-Ponderación)
                    if (!validationMessage && escala == 2) { 
                        if (finalGrade > maxPonderacion) {
                            validationMessage = `La nota no puede superar la ponderación asignada (${maxPonderacion}).`;
                        }
                    }

                    // 2.5. Formateo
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
            
            // 4. LÓGICA DE GUARDADO/MOVIMIENTO POST-VALIDACIÓN
            
            if (!changed) {
                // Si la validación pasa y no hay cambios:
                
                // Aplicar el formato .00 solo si es cuantitativa
                if (tipoNota == 0) {
                    $input.val(finalGrade); 
                    $cell.data('current-grade', finalGrade); 
                }

                if (isEnter) {
                    moveToNextInput(colIndex, $cell);
                }
                return; 
            }
            
            // Si la calificación cambió Y pasó la validación, guardamos.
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
                escala: $activeButton.data('escala'),
                tipoNota: $activeButton.data('tipo-nota')
            };

            // Se envía la escala, ya que es el dato que probablemente el backend espera.
            $.ajax({
                url: basePath + 'docentes/saveNotasAjax',
                type: 'POST',
                dataType: 'json',
                data: {
                    student_id: studentId,
                    eval_id: evalId,
                    grade: gradeToSend,
                    escala: escala, 
                },
                success: function(response) {
                    
                    const savedGrade = response.new_grade; 
                    
                    if (response.success) {
                        
                        $cell.removeClass('text-danger text-primary text-info').addClass('text-success'); 
                        $cell.data('current-grade', savedGrade); 
                        
                        // Aseguramos que la celda mantenga el tipo de nota
                        $cell.data('tipo-nota', evalData.tipoNota);
                        $cell.data('escala', evalData.escala); // Aseguramos escala
                        
                        const $newInput = createInputInCell($cell, evalData, studentId, evalId, savedGrade, colIndex);

                        if (isEnter) {
                            moveToNextInput(colIndex, $cell);
                        } 

                    } else {
                        // Error del servidor (no de validación frontend)
                        alert('Error del servidor: ' + response.message);
                        $cell.removeClass('text-success').addClass('text-danger'); 
                        createInputInCell($cell, evalData, studentId, evalId, currentGrade, colIndex).focus().select();
                    }
                },
                error: function(xhr, status, error) {
                    // Error de conexión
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
            
            $(':focus').trigger('blur');
            
            disableEditing();
            
            window.location.reload(); 
        });
    });
</script>