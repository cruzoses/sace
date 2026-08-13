<div class="modal fade" id="cargaNotas" role="dialog">
	<div class="modal-dialog modal-lg modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>				
				<h3 class="modal-title">
					<i class="fa fa-graduation-cap"></i>&nbsp;<?php echo Configure::read('Sistema.Siglas');?>
				</h3>
				<h3 class="text-center" id="Operacion"></h3>
			</div>
			<div class="modal-body">
				<?php echo $this->Form->create(false,array(
					'inputDefaults' => array(
						'div' => 'form-group',
						'label' => array('class' => 'col col-md-2 control-label'),
						'wrapInput' => 'col col-md-10',
						'class' => 'form-control'
					),
					'class' => 'form-horizontal', 'id' => 'NotaHistorico')); 
				?>
				<fieldset>
					<?php
						echo $this->Form->hidden('id');
						echo $this->Form->hidden('estudiante_id',array(
							'value' => $estudiante['Estudiante']['id'] )
						); 
						echo $this->Form->input('estudiante_nombre',array(
							'label' => 'Estudiante','type' => 'text','class' => 'form-control',
							'value' => $estudiante['Estudiante']['name'], 'readonly' => true)
						);
						echo $this->Form->hidden('programa_id');
						echo $this->Form->input('nombreprograma',array(
							'label' => 'Programa','type' => 'text','class' => 'form-control',
							'value' => $aPrograma['Programa']['name'], 'readonly' => true)
						);
						echo $this->Form->input('periodo_id',array(
							'label' => 'Período', 'type' => 'select',
							'options' => $aPeriodos, 'empty' => '',
							'class' => 'form-control select2', 'style' => 'width:100%;',
							'required' => true)
						);
						echo $this->Form->input('asignatura_id',array(
							'label' => 'Asignatura', 'id' => 'AsignaturaId',
							'type' => 'select', 'options' => $aMaterias, 'empty' => '',
							'class' => 'form-control select2', 'style' => 'width:100%;',
							'required' => true)
						);						
						echo $this->Form->input('seccion',array(
							'label' => 'Sección','type' => 'text','class' => 'form-control',
							'autocomplete' => 'off', 'required' => true, 'value' => '')
						);
						echo $this->Form->input('calificacion',array(
							'label' => 'Calificación','type' => 'text','class' => 'form-control',
							'autocomplete' => 'off', 'required' => true, 'value' => '')
						);
						echo $this->Form->input('usuario',array(
							'label' => 'Usuario','type' => 'text','class' => 'form-control',
							'value' => $userActivo['name'], 'readonly' => true)
						);
					?>
				</fieldset>
			</div>
			<div class="modal-footer">
				<?php echo $this->Form->button('<i class="fa fa-save"></i>&nbsp;Guardar',
					array('type' => 'submit','class'=>'btn bg-olive btn-flat pull-left','escape '=> false));
				?>
				<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cancelar','#',
					array('class'=>'btn bg-maroon btn-flat pull-right','escape'=>false,'id'=>'CloseModal'));
				?>
				<?php echo $this->Form->end(); ?>
			</div>
		</div>
	</div>
</div>
