<div class="box box-primary">
	<div class="box-header with-border">
		<h3 class="box-title"><i class="fa fa-child"></i>&nbsp;Lista de Clase</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>
			<?php echo $this->Html->link('<i class="fa fa-close"></i>',
				array('controller' => 'Docentes','action' => 'view',$nCurso),
				array('class'=>'btn btn-box-tool','title'=>'cerrar','escape'=>false));
			?>
		</div>
	</div>
	<div class="box-body table-responsive no-padding">
		<table class="table table-bordered table-condensed text-center">
			<thead>
                <tr>
                    <th>No.</th>
                    <th>Expediente</th>
                    <th>C&eacute;dula</th>
                    <th>Nombres Y Apelidos</th>
                </tr>
            </thead>
            <tbody>
				<?php $nIdx = 1;?>
				<?php foreach ($aEstudiantes as $key) : ?>
					<tr>
						<td><?php echo $nIdx;?></td>
        				<td><?php echo $this->Decorate->FNE($key['Estudiante']['expediente']);?></td>
        				<td><?php echo $this->Decorate->FNC($key['Estudiante']['cedula']);?></td>
        				<td><?php echo $key['Estudiante']['name'];?></td>
					</tr>
					<?php $nIdx++; ?>
				<?php endforeach; ?>
            </tbody>
		</table>
	</div>
</div>
<pre>
	<?php print_r($aEstudiantes); ?>
</pre>	