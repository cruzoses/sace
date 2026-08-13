<div class="box box-primary">

	<div class="box-header with-border">

		<h3 class="box-title"><i class="fa fa-child"></i>&nbsp;Datos del Docente</h3>

		<div class="box-tools pull-right">

			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>

			<?php if( $userActivo['rol_id'] <= 3 ) : ?>

				<?php echo $this->Html->link('<i class="fa fa-close"></i>',
					Router::url('/facilitadores'),
					array('class'=>'btn btn-box-tool','title'=>'cerrar','escape'=>false));
				?>

			<?php else : ?>

				<?php echo $this->Html->link('<i class="fa fa-close"></i>',
					array('action' => 'index'),
					array('class'=>'btn btn-box-tool','title'=>'cerrar','escape'=>false));
				?>
			<?php endif; ?>

		</div>

	</div>

	<div class="box-body table-responsive no-padding">

		<table class="table table-bordered table-condensed text-center">

			<tr>
				<th class="bg-gray">C&eacute;dula</th>
				<th class="bg-gray" colspan="2">Nombres Y Apellidos</th>
				<th rowspan="4" class="avatar no-padding">
					<?php echo $this->Html->image('Site/usuario.jpg',array('class'=>'avatar img-responsive img-lazy', 'alt'=> 'Foto')) ?>
				</th>
			</tr>
			<tr>
				<td><?php echo $this->Decorate->FNC($docente['Docente']['cedula']) ?></td>
				<td colspan="2">
					<?php echo $docente['Docente']['nombres'].' '.$docente['Docente']['apellidos'];?>
				</td>
			</tr>
			<tr>
				<th class="bg-gray">Usuario</th>
				<th class="bg-gray">Correo Electr&oacute;nico</th>
				<th class="bg-gray">Tel&eacute;fono</th>
			</tr>
			<tr>
				<td><?php echo h($docente['Usuario']['username']);?></td>
				<td><?php echo h($docente['Docente']['email']);?></td>
				<td><?php echo h($docente['Docente']['telefonos']);?></td>
			</tr>

		</table>

	</div>

</div>

<div class="box box-primary">

	<div class="box-header with-border">

		<h3 class="box-title"><i class="fa fa-info"></i>&nbsp;Datos del Personales</h3>

		<div class="box-tools pull-right">

			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>

		</div>

	</div>

	<div class="box-body table-responsive no-padding">

		<table class="table table-bordered table-condensed">
			<tr>
				<th class="bg-gray text-center col-lg-3" style colspan="1">Dato</th>
				<th class="bg-gray text-center" style colspan="1">Detalle</th>
			</tr>
			<tr>
				<td class="text-left" style colspan="1">ID N&uacute;mero</td>
				<td class="text-left" style colspan="1"><?php echo $docente['Docente']['id'];?></td>
			</tr>
			<tr>
				<td class="text-left" style colspan="1">N&uacute;mero de C&eacute;dula </td>
				<td class="text-left" style colspan="1"><?php echo $docente['Docente']['cedula'];?></td>
			</tr>
			<tr>
				<td class="text-left" style colspan="1">Apellidos</td>
				<td class="text-left" style colspan="1"><?php echo $docente['Docente']['apellidos'];?></td>
			</tr>
			<tr>
				<td class="text-left" style colspan="1">Nombres</td>
				<td class="text-left" style colspan="1"><?php echo $docente['Docente']['nombres'];?></td>
			</tr>
			<tr>
				<td class=" text-left" style colspan="1">Fecha Nacimiento</td>
				<td class=" text-left" style colspan="1">
					<?php echo $this->Time->format('d-m-Y',$docente['Docente']['fecha_nacimiento']);?>
				</td>
			</tr>
			<tr>
				<td class="text-left" style colspan="1">Correo Electr&oacute;nico</td>
				<td class="text-left" style colspan="1"><?php echo $docente['Docente']['email'];?></td>
			</tr>
			<tr>
				<td class="text-left" style colspan="1">Clave de Registro</td>
				<td class="text-left" style colspan="1"><?php echo $docente['Docente']['token'];?></td>
			</tr>
		</table>

	</div>

	<div class="box-footer">

		<?php if( empty($docente['Docente']['usuario_id']) ) : ?>
		
			<?php echo $this->Html->link('<i class="fa fa-envelope"></i>&nbsp;Token de Registro',
				array('action' => 'nuevotoken',$docente['Docente']['id']),
				array('class' => 'btn bg-olive btn-flat pull-left','escape' => false)); 
			?>

		<?php endif; ?>
	</div>

</div>

<?php if( $userActivo['rol_id'] <= 3 ) : ?>

	<?php if( !empty($docente['Docente']['usuario_id'])) : ?>

		<div class="box box-primary">

			<div class="box-header with-border">

				<h3 class="box-title"><i class="fa fa-info"></i>&nbsp;Cuenta de Usuario</h3>

				<div class="box-tools pull-right">

					<button type="button" class="btn btn-box-tool" data-widget="collapse">
						<i class="fa fa-minus"></i>
					</button>

				</div>

			</div>

			<div class="box-body table-responsive no-padding">

				<table class="table  table-bordered table-condensed table-striped">

					<tr>
						<th class="bg-gray text-center col-lg-3" style colspan="1">Dato</th>
						<th class="bg-gray text-center" style colspan="1">Detalle</th>
					</tr>
					<tr>
						<td class="text-left" style colspan="1">ID de Usuario</td>
						<td class="text-left" style colspan="1"><?php echo $docente['Usuario']['id'];?></td>
					</tr>
					<tr>
						<td class="text-left" style colspan="1">Tipo Registro</td>
						<td class="text-left" style colspan="1">Docente</td>
					</tr>
					<tr>
						<td class="text-left" style colspan="1">N&uacute;mero de C&eacute;dula </td>
						<td class="text-left" style colspan="1"><?php echo $docente['Usuario']['cedula'];?></td>
					</tr>
					<tr>
						<td class="text-left" style colspan="1">Apellidos</td>
						<td class="text-left" style colspan="1"><?php echo $docente['Usuario']['apellidos'];?></td>
					</tr>
					<tr>
						<td class="text-left" style colspan="1">Nombres</td>
						<td class="text-left" style colspan="1"><?php echo $docente['Usuario']['nombres'];?></td>
					</tr>
					<tr>
						<td class="text-left" style colspan="1">Usuario</td>
						<td class="text-left" style colspan="1"><?php echo $docente['Usuario']['username'];?></td>
					</tr>
					<tr>
						<td class="text-left" style colspan="1">Fecha de Nacimiento</td>
						<td class="text-left" style colspan="1">
							<?php echo $this->Time->format('d-m-Y',$docente['Usuario']['fecha_nacimiento']);?>
						</td>
					</tr>
					<tr>
						<td class="text-left" style colspan="1">Correo Electr&oacute;nico</td>
						<td class="text-left" style colspan="1"><?php echo $docente['Usuario']['email'];?></td>
					</tr>
					<tr>
						<td class="text-left" style colspan="1">Tel&eacute;fonos</td>
						<td class="text-left" style colspan="1"><?php echo $docente['Usuario']['telefonos'];?></td>
					</tr>
					<tr>
						<td class="text-left" style colspan="1">Twitter</td>
						<td class="text-left" style colspan="1"><?php echo $docente['Usuario']['twitter'];?></td>
					</tr>
					<tr>
						<td class="text-left" style colspan="1">Instagram</td>
						<td class="text-left" style colspan="1"><?php echo $docente['Usuario']['instagram'];?></td>
					</tr>
					<tr>
						<td class=" text-left" style colspan="1">Direcci&oacute;n</td>
						<td class=" text-left" style colspan="1"><?php echo $docente['Usuario']['direccion'];?></td>
					</tr>

				</table>

			</div>

		</div>

	<?php endif; ?>

	<?php if( empty($aCursos)) : ?>

		<div class="box box-default box-solid">

			<div class="box-header with-border">
				<h3 class="box-title"><i class="fa fa-book"></i>&nbsp;Cursos Asignados</h3>
			</div>

			<div class="box-body table-responsive">

				<table class="table table-hover table-condensed">

					<thead>
						<tr>
							<th><b>Per&iacute;odo</b></th>
							<th><b>Asignaci&oacute;n</b></th>
							<th><b>Programa</b></th>
							<th><b>Asignatura</b></th>
							<th><b>Nombre de la Asignatura</b></th>
							<th class="text-center"><b>Cr&eacute;ditos</b></th>
							<th class="text-center"><b>Secci&oacute;n</b></th>
						</tr>
					</thead>

					<tbody>
						<?php foreach($aCursos as $curso) : ?>
							<tr>
								<td><?php echo $curso['Periodo']['codigo'];?></td>
								<td><?php echo $curso['Curso']['id'];?></td>
								<td><?php echo $curso['Programa']['codigo'];?></td>
								<td><?php echo $curso['Asignatura']['codigo'];?></td>
								<td><?php echo $curso['Asignatura']['nombre'];?></td>
								<td class="text-center"><?php echo $curso['Asignatura']['creditos'];?></td>
								<td class="text-center">
									<?php echo $this->Html->link( $curso['Curso']['seccion'],
										array(
											'controller' => 'Docentes', 
											'action' => 'cursosasignados',$docente['Docente']['id']
										),
										array('class' => 'btn btn-default btn-xs'));
									?>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>

				</table>

			</div>

			<div class="box-footer"></div>
			
		</div>

	<?php endif; ?>

<?php endif; ?>
