<?php echo $this->Element('Participantes/ficha'); ?>
<?php
    for ($i=0; $i < $nPostgrados ; $i++) { 
        echo $this->Element('Participantes/notas',array(
            'aSituacion' => $aSituacion[$i], 'participante' => $participante, 'nPostgrado' => $i)
        );
    }
?>
