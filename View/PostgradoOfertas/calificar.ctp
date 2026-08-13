<?php echo $this->Element('PostgradoOfertas/facilitador',array(
    'aOferta' => $aOferta, 'aInfoCurso' => $aInfoCurso
))?>
<div class="box">
    <div class="box-header">
        <h3 class="box-title">
            <i class="fa fa-book"></i>&nbsp;
            <strong><?php echo $aInfoCurso['PostgradoAsignatura']['nombre']?></strong>
        </h3>
		<div class="box-tools pull-right">
            <?php echo $this->Html->link(__('<i class="fa fa-sign-out"></i>'),
				array('controller' => 'postgrado_ofertas','action' => 'view',$nOferta),
				array('class' => 'btn btn-box-tool', 'title'=>'Cerrar', 'escape' => false)); 
			?>
		</div>
    </div>
    <?php echo $this->Form->Create(null,array(
        'url' => array('controller' => 'postgrado_ofertas','action' => 'registranotas'),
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
        <table class="table table-striped table-condensed">
            <thead>
                <th>No.</th>
                <th>Cédula</th>
                <th>Nombres Y Apellidos</th>
                <th>Expediente</th>
                <th>Calificaci&oacute;n</th>
            </thead>
            <tbody>
                <?php 
                    $nIdx = 1; 
                    if ( $aInfoCurso['PostgradoAsignatura']['tipo_nota'] == 0 ){
                        $sFormat = "notacero numerico input-xs";
                        $maxlength = 2;
                    } else {
                        $sFormat = "isCualitativa input-xs" ;
                        $maxlength = 1;
                    }
                ?>
                <?php echo $this->Form->hidden('oferta',array('value'=>$aOferta['PostgradoOferta']['id']));  ?>
                <?php foreach ($aCurso as $key) : ?>
                    <tr>
                        <td><?php echo $nIdx;?></td>
                        <td><?php echo $this->Decorate->FNC($key['Participante']['cedula']);?></td>
                        <td><?php echo $key['Participante']['full'];?></td>
                        <td><?php echo $this->Decorate->FNE($key['Participante']['expediente']);?></td>                        
                        <td>
                            <input type="hidden" name="data[Nota][id][<?php echo $nIdx?>]" value="<?php echo $key['PostgradoCursoParticipante']['id'];?>"/>
                            <input type="hidden" name="data[Nota][curso][<?php echo $nIdx?>]" value="<?php echo $key['PostgradoCursoParticipante']['postgrado_curso_id'];?>"/>
                            <input type="hidden" name="data[Nota][participante][<?php echo $nIdx?>]" value="<?php echo $key['PostgradoCursoParticipante']['participante_id'];?>"/>
                            <input type="text" class="<?php echo $sFormat ?>" name="data[Nota][calificacion][<?php echo $nIdx?>]" maxlength="<?php echo $maxlength?>" value="<?php echo $key['PostgradoCursoParticipante']['calificacion'];?>"/>
                            <input type="hidden" name="data[Nota][calificador][<?php echo $nIdx?>]" value="<?php echo $userActivo['username'];?>"/>
                        </td>
                    </tr>
                    <?php  $nIdx++; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="box-footer">
        <?php echo $this->Form->button('<i class="fa fa-save"></i>&nbsp;Guardar',
			array('type' => 'submit','class'=>'btn btn-success btn-flat pull-left','escape'=>false));
		?>
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cancelar',
			array('controller' => 'postgrado_ofertas','action' => 'view',$nOferta),
			array('class' => 'btn bg-maroon btn-flat pull-right','escape' => false)); 
		?>
    </div>
    <?php echo $this->Form->end() ?>
</div>

<pre>
    <?php print_r($aInfoCurso); ?>
</pre>