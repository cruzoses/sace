<?php $nIdx = 0; ?>
<?php foreach ($aCursos as $key) :?>
    <tr>
        <td class="text-center">
            <?php echo $this->Form->checkbox("Asignatura][$nIdx]",array(
                'label' => false, 'class' => 'chk-box',
                'id' => $key['PostgradoCurso']['postgrado_asignatura_id'],
                'onclick' => 'contarSeleccion()',
                'value' => $key['PostgradoCurso']['postgrado_asignatura_id']));
            ?>
        </td>        
        <td><?php echo $key['PostgradoTrayecto']['nombre']?></td>
        <td><?php echo $key['PostgradoCurso']['seccion']?></td>
        <td><?php echo $key['PostgradoAsignatura']['codigo']?></td>
        <td><?php echo $key['PostgradoAsignatura']['nombre']?></td>
        <td><?php echo $key['PostgradoAsignatura']['creditos']?></td>
        <td class="oculto">
            <?php echo $this->Form->hidden("PostgradoCurso][$nIdx]",
                array('label' => false,'value' => $key['PostgradoCurso']['id']));
            ?>
            <?php echo $this->Form->hidden('periodo',array('value' => $key['PostgradoCurso']['postgrado_periodo_id']));?>
            <?php echo $this->Form->hidden('seccion',array('value' => $key['PostgradoCurso']['seccion']));?>
            <?php echo $this->Form->hidden('responsable',array('value' => $userActivo['username']));?>
        </td>        
    </tr>
    <?php $nIdx++; ?>
<?php endforeach; ?>
<pre>
    <?php print_r($aCursos); ?>
</pre>