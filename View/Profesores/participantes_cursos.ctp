<?php echo $this->Element('Docentes/ficha') ?>
<div class="box box-default box-solid">
    <div class="box-header with-border">
        <h3 class="box-title">
            <i class="fa fa-info"></i>&nbsp;
            <?php echo $aCurso['Asignatura']['nombre'] .' TRAYECTO '.$aCurso['Trayecto']['codigo'] ?>
        </h3>
    </div>
    <div class="box-body table-responsive no-padding">
        <table class="table table-bordered table-hover table-condensed">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>C&eacute;dula</th>
                    <th>Apellidos</th>
                    <th>Nombres</th>					
                    <th>Correo Electronico</th>
                    <th>Tel&eacute;fonos</th>
                    <th>Expediente</th>
                    <th>No Id</th>                    
                </tr>
            </thead>
            <tbody>
                <?php $nRow = 1; ?>
                <?php foreach ($aParticipantes as $key): ?>
                    <tr>
                        <td><?php echo $nRow ?></td>
                        <td>
                            <?php echo $this->Decorate->FNC(h($key['Estudiante']['cedula']));?>
                        </td>
                        <td><?php echo h($key['Estudiante']['apellidos']); ?></td>
                        <td><?php echo h($key['Estudiante']['nombres']); ?></td>							
                        <td><?php echo h($key['Estudiante']['email']); ?></td>
                        <td><?php echo h($key['Estudiante']['telefonos']); ?></td>
                        <td><?php echo $this->Decorate->FNE(h($key['Estudiante']['expediente']));?></td>
                        <td><?php echo h($key['Estudiante']['id']); ?></td>
                    </tr>
                    <?php $nRow ++; ?>
                <?php endforeach; ?>
            </tbody>
            <tfoot class="no-padding">
                <tr>
                    <td colspan="7" class="text-center">
                        <?php echo $this->Paginator->counter(array('format' => 'Página {:page} de {:pages}, Mostrando {:current} Registros de {:count} en total, Desde el registro {:start}, Hasta el {:end}'));?>
                    </td>
                </tr>
                <tr>
                    <td colspan="7" class="text-center">
                        <?php echo $this->Paginator->pagination(array('ul' => 'pagination pagination-sm')); ?>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
	<div class="box-footer">
	    <?php echo $this->Html->link('<i class="fa fa-print"></i>&nbsp;Imprimir Lista', 
				array('controller' => 'reportes','action' => 'participantes',$nCurso),
				array('class' => 'btn bg-olive btn-flat pull-left', 'escape' => false)); 
		?>
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Volver',
			array('action' => 'asignaciones', '?' => array('DocenteId' => $nDocenteId)),
			array('class' => 'btn bg-maroon btn-flat pull-right', 'escape' => false)); 
		?>
	</div>
</div>
