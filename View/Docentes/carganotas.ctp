<div class="box box-warning">
    <div class="box-header with-border">
        <h3 class="box-title">
            <i class="fa fa-book"></i>&nbsp;CARGA DE NOTAS <?php echo $aCurso['Periodo']['name'];?>
        </h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<?php echo $this->Html->link('<i class="fa fa-sign-out"></i>',
				array('action' => 'actadenotas',$aCurso['Curso']['id'],$aDocente['Docente']['id']),
				array('class' => 'btn btn-box-tool', 'title' => 'cerrar', 'escape' => false));
			?>
        </div>
    </div>
    <div class="box-body table-responsive">
        <table class="table table-bordered table-condensed">
            <tr>
                <th class="bg-gray text-center">C&oacute;digo</th>
                <th class="bg-gray text-center">Cr&eacute;ditos</th>
                <th class="bg-gray text-center">Asignatura</th>
                <th class="bg-gray text-center">Secci&oacute;n</th>
            </tr>
            <tr>
                <td class="text-center"><?php echo $aCurso['Asignatura']['codigo'];?></td>
                <td class="text-center"><?php echo $aCurso['Asignatura']['creditos'];?></td>
                <td class="text-center"><?php echo $aCurso['Asignatura']['nombre'];?></td>
                <td class="text-center"><?php echo $aCurso['Curso']['seccion'];?></td>
            </tr>
            <tr>
                <th class="bg-gray text-left" colspan="3">Profesor</th>
                <th class="bg-gray text-center" colspan="1">Curso</th>
            </tr>
            <tr>
                <td class="text-left" colspan="3">
                    <?php echo $this->Decorate->FNC($aDocente['Docente']['cedula']).": ".
                        $aDocente['Docente']['nombres'].' '.$aDocente['Docente']['apellidos'];
                    ?>
                </td>
                <td class="text-center" colspan="1">
                    <?php echo $aCurso['Curso']['id'] ?>
                </td>
            </tr>
        </table>
    </div>
</div>

<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title">Evaluaci&oacute;n No.&nbsp;<?php echo $nValue;?>&nbsp;</h3>
        <small><?php echo trim($aDetalle['ContenidoCurso']['detalle'])?></small>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
        </div>        
    </div>

    <?php echo $this->Form->Create('EstudianteNota',array(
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

    <div class="box-body table-responsive">
        <?php $nDecimal = 0; ?>
        <?php $sTipo = $nCalifica == 1 ? "isCualitativa input-md" : "notacero numerico input-md";?>
        <?php 
            if ($nCalifica == 1) {
                $nMax = 1;
                $sTipo = "isCualitativa input-md";
            } else{
                $nMax = 2;
                $sTipo = "notacero numerico input-md";
            }
        ?>
        <table class="table table-condensed table-hover">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Expediente</th>
                    <th>C&eacute;dula</th>
                    <th>Datos del Estudiante</th>
                    <th>Eva.&nbsp;<?php echo $nValue.' ('.$aDetalle['ContenidoCurso']['ponderacion'].')%'?>&nbsp;</th>
                </tr>
            </thead>
            <tbody>
                <?php $nIdx = 1; ?>
                <?php foreach ($aNotas as $key) : ?>
                    <tr>
                        <td><?php echo $nIdx;?></td>
                        <td><?php echo $this->Decorate->FNE($key['Estudiante']['expediente']);?></td>
                        <td><?php echo $this->Decorate->FNC($key['Estudiante']['cedula']);?></td>
                        <td><?php echo $key['Estudiante']['name'];?></td>
                        <td>
                            <input type="hidden" name="data[EstudianteNota][id][<?php echo $nIdx?>]" value="<?php echo $key['EstudianteNota']['id'];?>"/>
                            <input type="hidden" name="data[EstudianteNota][curso_id][<?php echo $nIdx?>]" value="<?php echo $key['EstudianteNota']['curso_id'];?>"/>
                            <input type="hidden" name="data[EstudianteNota][contenido_curso_id][<?php echo $nIdx?>]" value="<?php echo $key['EstudianteNota']['contenido_curso_id'];?>"/>
                            <input type="hidden" name="data[EstudianteNota][estudiante_id][<?php echo $nIdx?>]" value="<?php echo $key['EstudianteNota']['estudiante_id'];?>"/>                            
                            <input type="text" class="<?php echo $sTipo?>" name="data[EstudianteNota][calificacion][<?php echo $nIdx?>]" value="<?php echo $key['EstudianteNota']['calificacion'];?>" require="required" maxlength="<?php echo $nMax?>" autocomplete="off"/>
                            <input type="hidden" name="data[EstudianteNota][responsable][<?php echo $nIdx?>]" value="<?php echo $key['EstudianteNota']['responsable'];?>"/>
                        </td>
                    </tr>
                    <?php $nIdx++; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="box-footer">
        <?php echo $this->Form->button('<i class="fa fa-save"></i>&nbsp;Guardar',
			array('type' => 'submit','class'=>'btn btn-success btn-flat pull-left','escape'=>false)); 
		?>
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cerrar',
			array('controller' => 'docentes','action' => 'actadenotas',$aCurso['Curso']['id'],$aDocente['Docente']['id']),
			array('class' => 'btn bg-maroon btn-flat pull-right','escape' => false)); 
		?>
    </div>
    <?php echo $this->Form->end();?>
</div>

<script type="text/javascript">
	$(document).ready(function () {
		$('#modulo').text("Docente > Carga de Notas");
	});
</script>
