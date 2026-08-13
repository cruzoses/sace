<?php if( !empty($aOferta) ) : ?>
    <?php $nIdx = 0; ?>
    <?php foreach($aOferta as $oferta) : ?>
        <tr>
            <td class="text-center">
                <?php echo $this->Form->checkbox("Asignatura][$nIdx]",array(
                    'label' => false, 'class' => 'chk-box',
                    'id' => $oferta['Asignatura']['id'],
                    'onclick' => 'contarSeleccion()',
                    'value' => $oferta['Asignatura']['id']));
                ?>
                <!--input class="case" type="checkbox" name="Asignatura[]" value="<?php echo $oferta['Asignatura']['id'] ?>"/-->
            </td>
            <td class="text-center"><?php echo trim($oferta['Curso']['seccion']);?></td>
            <td><?php echo $oferta['Asignatura']['id'];?></td>
            <td><?php echo $oferta['Asignatura']['codigo'];?></td>
            <td><?php echo $oferta['Asignatura']['nombre'];?></td>
            <td class="text-center"><?php echo $oferta['Asignatura']['creditos'];?></td>
            <td class="text-center"><?php echo $oferta['Trayecto']['codigo'];?></td>
            <td><?php echo $oferta['Curso']['id'];?></td>
            <td>
                <?php echo $this->Form->hidden("Curso][$nIdx]",array('label' => false,'value' => $oferta['Curso']['id']));?>
            </td>
        </tr>
        <?php $nIdx++; ?>
    <?php endforeach; ?>

<?php else : ?>

    <tr>
        <td colspan="7" class="text-center"><h4>No Hay Oferta</h4></td>
    </tr>

<?php endif ?>