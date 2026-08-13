<div class="box">
    <div class="box-header with-border">
        <h3 class="box-subtitle">Cursos sin calificación</h3>
    </div>
    <div class="box-body">
        <pre>
            <?php print_r($aOptions); ?>
        </pre>
    </div>
    <div class="box-footer">
        <?php echo $this->Html->link('Regresar',
            array('action' => 'view',$nIdEst),
            array('class' => 'btn bg-maroon'));
        ?>
    </div>
</div>
