<section class="sidebar">
    <div class="user-panel">
    	<div class="pull-left image">
			<?php echo $this->Html->image('Site/logo48.png',
				array('class' => 'img-circle', 'alt' => 'User Image'));
			?>
        </div>
        <div class="pull-left info">
        	<p> <?php echo isset($userActivo) ? $userActivo['alias'] : '' ?></p>
			<?php if( isset($userActivo) && $userActivo['activo'] == 1 ) :?>
          		<a href="#"><i class="fa fa-circle text-success"></i> Online</a>
			<?php else : ?>
				<a href="#"><i class="fa fa-circle text-danger"></i> Suspendido</a>
			<?php endif; ?>
        </div>
    </div>
    <form action="#" method="get" class="sidebar-form">
    	<div class="input-group">
        	<input type="text" name="q" class="form-control" placeholder="Search...">
          	<span class="input-group-btn">
            	<button type="submit" name="search" id="search-btn" class="btn btn-flat">
					<i class="fa fa-search"></i>
              	</button>
            </span>
        </div>
    </form>
    <ul class="sidebar-menu" data-widget="tree">
    	<li class="header text-center">OPCIONES</li>
		<?php if( $userActivo['activo'] ) : ?>			
			<?php if( (int) $userActivo['rol_id'] <= 4 ) : ?>
				<!-- Arcivos -->
				<li class="treeview">
					<a href="#"><i class="fa fa-archive"></i><span>Archivos</span>
						<span class="pull-right-container">
							<i class="fa fa-angle-left pull-right"></i>
						</span>
					</a>
					<ul class="treeview-menu">
						<li>
							<a href="/docentes"><i class="fa fa-circle-o"></i>&nbsp;Docentes</a>
						</li>
						<li>
							<a href="/estudiantes"><i class="fa fa-circle-o"></i>&nbsp;Estudiantes</a>
						</li>
					</ul>
				</li>
				<!-- Datos -->
				<li class="active treeview">
					<a href="#"><i class="fa fa-database"></i><span>Datos</span>
						<span class="pull-right-container">
							<i class="fa fa-angle-left pull-right"></i>
						</span>
					</a>
					<ul class="treeview-menu">
						<li>
							<a href="<?php echo $this->Html->url('/facilitadores');?>">
								<i class="fa fa-circle-o"></i>&nbsp;Docentes
							</a>
						</li>
						<li>
							<a href="<?php echo $this->Html->url('/buscarestudiante');?>">
								<i class="fa fa-circle-o"></i>&nbsp;Estudiantes
							</a>
						</li>
					</ul>
				</li>
				<!-- Definiciones -->
				<li class="treeview">
					<a href="#"><i class="fa  fa-wrench"></i><span>Definiciones</span>
						<span class="pull-right-container">
							<i class="fa fa-angle-left pull-right"></i>
						</span>
					</a>
					<ul class="treeview-menu">
						<li>
							<a href="<?php echo $this->Html->url('/aulas')?>">
								<i class="fa fa-circle-o"></i>&nbsp;Aulas
							</a>
						</li>
						<li>
							<a href="<?php echo $this->Html->url('/asignaturas')?>">
								<i class="fa fa-circle-o"></i>&nbsp;Asignaturas
							</a>
						</li>
						<li>
							<a href="<?php echo $this->Html->url('/carreras')?>">
								<i class="fa fa-circle-o"></i>&nbsp;Carreras
							</a>
						</li>
						<li>
							<a href="<?php echo $this->Html->url('/cursos')?>">
								<i class="fa fa-circle-o"></i>&nbsp;Cursos
							</a>
						</li>
						<li>
							<a href="<?php echo $this->Html->url('/firmas')?>">
								<i class="fa fa-circle-o"></i>&nbsp;Firmas
							</a>
						</li>
						<li>
							<a href="<?php echo $this->Html->url('/horarios')?>">
								<i class="fa fa-circle-o"></i>&nbsp;Horarios
							</a>
						</li>
						<li>
							<a href="<?php echo $this->Html->url('/grupo_asignaturas')?>">
								<i class="fa fa-circle-o"></i>&nbsp;Grupo de Asignaturas
							</a>
						</li>
						<li>
							<a href="<?php echo $this->Html->url('/asignatura_programas')?>">
								<i class="fa fa-circle-o"></i>&nbsp;Malla Curricular
							</a>
						</li>
						<li>
							<a href="<?php echo $this->Html->url('/ofertas')?>">
								<i class="fa fa-circle-o"></i>&nbsp;Oferta Acad&eacute;mica
							</a>
						</li>
						<li>
							<a href="<?php echo $this->Html->url('/periodos')?>">
								<i class="fa fa-circle-o"></i>&nbsp;Periodos
							</a>
						</li>
						<li>
							<a href="<?php echo $this->Html->url('/programas')?>">
								<i class="fa fa-circle-o"></i>&nbsp;Programas (P.N.F)
							</a>
						</li>
						<li>
							<a href="<?php echo $this->Html->url('/sedes')?>">
								<i class="fa fa-circle-o"></i>&nbsp;Sedes
							</a>
						</li>
						<li>
							<a href="<?php echo $this->Html->url('/subsistemas')?>">
								<i class="fa fa-circle-o"></i>&nbsp;Sistemas de Estudio
							</a>
						</li>
						<li>
							<a href="<?php echo $this->Html->url('/trayectos')?>">
								<i class="fa fa-circle-o"></i>&nbsp;Trayectos
							</a>
						</li>
						<li class="treeview">
        					<a href="#"><i class="fa fa-circle-o"></i> <span>Zonas Geogr&aacute;ficas</span>
            					<span class="pull-right-container">
                					<i class="fa fa-angle-left pull-right"></i>
              					</span>
          					</a>
          					<ul class="treeview-menu">
            					<li>
									<a href="<?php echo $this->Html->url('/estados')?>">
										<i class="fa fa-circle-o"></i>&nbsp;Estados
									</a>
								</li>
            					<li>
									<a href="<?php echo $this->Html->url('/municipios')?>">
										<i class="fa fa-circle-o"></i>&nbsp;Municipios
									</a>
								</li>
								<li>
									<a href="<?php echo $this->Html->url('/parroquias')?>">
										<i class="fa fa-circle-o"></i>&nbsp;Parroquias
									</a>
								</li>
          					</ul>
        				</li>
					</ul>
				</li>
				<li class="treeview">
					<a href="#"><i class="fa fa-sitemap"></i><span>Gestión Docente</span>
						<span class="pull-right-container">
							<i class="fa fa-angle-left pull-right"></i>
						</span>
					</a>
					<ul class="treeview-menu">
						<li>
							<a href="/gestionacademica"><i class="fa fa-circle-o"></i>&nbsp;Avance de Gestión</a>
						</li>
					</ul>
				</li>
				<!-- Procesos -->
				<?php if( (int) $userActivo['rol_id'] <= 2 ) : ?>
					<li class="treeview">
						<a href="#"><i class="fa  fa-cogs"></i><span>Procesos</span>
							<span class="pull-right-container">
								<i class="fa fa-angle-left pull-right"></i>
							</span>
						</a>
						<ul class="treeview-menu">
							<li class="treeview">
								<a href="#"><i class="fa fa-circle-o"></i><span>Activar Carga de Notas</span>
									<span class="pull-right-container">
										<i class="fa fa-angle-left pull-right"></i>
									</span>
								</a>
								<ul class="treeview-menu">
									<li>
										<a href="<?php echo $this->Html->url('/carga_notas')?>">
											<i class="fa fa-circle-o"></i>&nbsp;Per&iacute;odo
										</a>
									</li>
									<li>
										<a href="<?php echo $this->Html->url('/programas/calificar')?>">
											<i class="fa fa-circle-o"></i>&nbsp;Programa
										</a>
									</li>
								</ul>
							</li>
							<li>
								<?php echo $this->Html->link('<i class="fa fa-circle-o"></i>&nbsp;Crear Histórico',
									array('controller' => 'procesos','action' => 'index'),
									array('escape' => false));
								?>
							</li>
							<li>
								<?php echo $this->Html->link('<i class="fa fa-circle-o"></i>&nbsp;Calcular Indices',
									array('controller' => 'procesos','action' => 'calcularindice'),
									array('escape' => false));
								?>
							</li>
						</ul>
					</li>
				<?php endif; ?>
				<!-- Promociones -->
				<li class="treeview">
					<a href="#"><i class="fa fa-graduation-cap"></i><span>Promociones</span>
						<span class="pull-right-container">
							<i class="fa fa-angle-left pull-right"></i>
						</span>
					</a>
					<ul class="treeview-menu">
						<li>
							<a href="/actos/index"><i class="fa fa-circle-o"></i>&nbsp;Acto de Grado</a>
						</li>
						<li>
							<a href="/actos/actas"><i class="fa fa-circle-o"></i>&nbsp;Libro de Actas</a>
						</li>
					</ul>
				</li>
				<!-- P.N.F. Avanzado -->
				<?php if( (int) $userActivo['rol_id'] <= 3 ) : ?>
					<?php echo $this->Element('Sace/menupnfa');?>
				<?php endif; ?>
				<!-- Reportes -->
				<li class="treeview">
					<a href="#"><i class="fa fa-print"></i><span>Reportes</span>
						<span class="pull-right-container">
							<i class="fa fa-angle-left pull-right"></i>
						</span>
					</a>
					<ul class="treeview-menu">
						<li>
							<a href="/reportes/actadenotas"><i class="fa fa-circle-o"></i>&nbsp;Acta de Notas</a>
						</li>
						<li>
							<a href="/reportes/listamaterias"><i class="fa fa-circle-o"></i>&nbsp;Asignaturas</a>
						</li>
						<li>
							<a href="/reportes/listarmallas"><i class="fa fa-circle-o"></i>&nbsp;Asignaturas X Programa</a>
						</li>
						<li>
							<a href="/reportes/listacarreras"><i class="fa fa-circle-o"></i>&nbsp;Carreras</a>
						</li>
						<li>
							<a href="/reportes/cursos"><i class="fa fa-circle-o"></i>&nbsp;Cursos</a>
						</li>
						<li class="treeview">							
        					<a href="#"><i class="fa fa-circle-o"></i><span>Estad&iacute;sticas</span>
            					<span class="pull-right-container">
                					<i class="fa fa-angle-left pull-right"></i>
              					</span>
          					</a>
          					<ul class="treeview-menu">
							  	<li>
									<a href="<?php echo $this->Html->url('/reportes/nuevoingreso')?>">
										<i class="fa fa-circle-o"></i>&nbsp;Nuevo Ingreso
									</a>
								</li>
            					<li>
									<a href="<?php echo $this->Html->url('/reportes/inscripcion')?>">
										<i class="fa fa-circle-o"></i>&nbsp;Inscripci&oacute;n
									</a>
								</li>
            					<li>
									<a href="<?php echo $this->Html->url('/reportes/estudiantes')?>">
										<i class="fa fa-circle-o"></i>&nbsp;Estudiantes x Programa
									</a>
								</li>
          					</ul>
        				</li>
						<li>
							<a href="/reportes/actodegrado"><i class="fa fa-circle-o"></i>&nbsp;Graduandos</a>
						</li>
						<li>
							<a href="/reportes/actasdegrado"><i class="fa fa-circle-o"></i>&nbsp;Libro de Actas</a>
						</li>
						<li>
							<a href="/reportes/ofertas">
								<i class="fa fa-circle-o"></i>&nbsp;Ofertas
							</a>
						</li>
						<li>
							<a href="/reportes/listaperiodos">
								<i class="fa fa-circle-o"></i>&nbsp;Per&iacute;odos
							</a>
						</li>
						<li>
							<a href="/reportes/listaprogramas">
								<i class="fa fa-circle-o"></i>&nbsp;Programas
							</a>
						</li>
					</ul>
				</li>
				<!-- Seguridad -->
				<?php if( (int) $userActivo['rol_id'] <= 2 ) : ?>
					<li class="treeview">
						<a href="#"><i class="fa fa-lock"></i> <span>Seguridad</span>
							<span class="pull-right-container">
								<i class="fa fa-angle-left pull-right"></i>
							</span>
						</a>
						<ul class="treeview-menu">
							<?php if( (int) $userActivo['rol_id'] == 1 ) : ?>								
								<li>
									<a href="/rols"><i class="fa fa-circle-o"></i>&nbsp;Tipo de Usuarios</a>
								</li>
							<?php endif; ?>
							<li><a href="/usuarios"><i class="fa fa-circle-o"></i>&nbsp;Usuarios del Sistema</a></li>
						</ul>
					</li>
				<?php endif; ?>
			<?php endif; ?>
			<?php if( (int) $userActivo['rol_id'] == 5 ) : ?>
				<?php $nId = $this->Session->read('UsuarioActivo.Docente.0.id') ?>
				<!-- Lista -->
				<li class="treeview">
					<a href="#"><i class="fa fa-archive"></i><span>Cursos</span>
						<span class="pull-right-container">
							<i class="fa fa-angle-left pull-right"></i>
						</span>
					</a>
					<ul class="treeview-menu">
						<li>
							<?php echo $this->Html->link('<i class="fa fa-circle-o"></i>&nbsp;Cursos Asignados',
								array('controller' => 'Docentes', 'action' => 'cursosasignados','?' => array(
									'DocenteId' => $this->Session->read('UsuarioActivo.Docente.0.id')
								)),
								array('escape' => false)
							)?>
						</li>
					</ul>
				</li>
			<?php endif; ?>
			<?php if( (int) $userActivo['rol_id'] == 6 || (int) $userActivo['rol_id'] == 7) : ?>
				<?php echo $this->Element('Sace/menupnfa');?>
			<?php endif; ?>
			<?php if( (int) $userActivo['rol_id'] == 8 ) : ?>
				<li class="treeview">
					<a href="#"><i class="fa fa-archive"></i><span>Archivos</span>
						<span class="pull-right-container">
							<i class="fa fa-angle-left pull-right"></i>
						</span>
					</a>
					<ul class="treeview-menu">
						<li>
							<a href="/docentes"><i class="fa fa-circle-o"></i>&nbsp;Docentes</a>
						</li>
					</ul>
				</li>
				<li class="treeview">
					<a href="#"><i class="fa fa-archive"></i><span>Reportes</span>
						<span class="pull-right-container">
							<i class="fa fa-angle-left pull-right"></i>
						</span>
					</a>
					<ul class="treeview-menu">
						<li>
							<a href="/reportes/inscripcion"><i class="fa fa-circle-o"></i>&nbsp;Inscripción</a>
						</li>
					</ul>
				</li>											
			<?php endif; ?>
			<?php if( (int) $userActivo['rol_id'] == 10 ) : ?>
				<li class="treeview">
					<a href="#"><i class="fa fa-archive"></i><span>Datos</span>
						<span class="pull-right-container">
							<i class="fa fa-angle-left pull-right"></i>
						</span>
					</a>
					<ul class="treeview-menu">
						<li>
							<a href="/consultaestudiante"><i class="fa fa-circle-o"></i>&nbsp;Estudiantes</a>
						</li>
					</ul>
				</li>
			<?php endif; ?>			
            <li class="treeview">
                <a href="#"><i class="fa fa-user"></i>&nbsp;<span>Mis Datos</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
					<li>
                        <?php echo $this->Html->link('<i class="fa fa-circle-o"></i>&nbsp;Cambiar Contraseña',
							array('controller'=>'Usuarios','action'=>'cambiaclave'),array('escape'=>false));
						?>
                    </li>
                    <li>
                        <?php echo $this->Html->link('<i class="fa fa-circle-o"></i>&nbsp;Perfil de Usuario',
							array('controller'=>'usuarios','action'=>'perfil'),array('escape'=>false));
						?>
                    </li>
                </ul>
            </li>
		<?php endif; ?>
		<li class="active">
			<?php echo $this->Html->link('<i class="fa fa-power-off text-danger"></i>&nbsp;Cerrar Sesión',
				array('controller' => 'usuarios','action' => 'logout'),array('escape'=>false));
			?>
		</li>
    </ul>
</section>
